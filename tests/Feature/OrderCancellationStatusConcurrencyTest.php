<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderCancellationStatusConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Store::query()->create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'currency' => 'IQD',
            'delivery_fee' => 0,
            'is_active' => true,
            'accept_orders' => true,
        ]);
    }

    public function test_concurrent_cancellation_and_processing_cannot_leave_order_in_processing(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Product
        |--------------------------------------------------------------------------
        |
        | The pending order reserves one physical unit.
        |
        | stock          = 1
        | reserved_stock = 1
        | available      = 0
        */

        $category = Category::query()->create([
            'name' => 'Concurrency Category',
            'slug' => 'status-concurrency-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Status Concurrency Product',
            'slug' => 'status-concurrency-product-' . uniqid(),
            'sku' => 'STATUS-CONCURRENCY-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 1,
            'reserved_stock' => 1,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. User and coupon
        |--------------------------------------------------------------------------
        */

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $coupon = Coupon::query()->create([
            'code' => 'STATUSCANCEL' . strtoupper(uniqid()),
            'type' => 'percentage',
            'value' => 10,
            'minimum_order' => 0,
            'usage_limit' => 10,
            'usage_count' => 1,
            'customer_usage_limit' => 1,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Existing pending order
        |--------------------------------------------------------------------------
        */

        $order = Order::query()->create([
            'order_number' => 'STATUS-CONCURRENCY-ORDER-1',
            'user_id' => $user->id,
            'coupon_id' => $coupon->id,
            'checkout_token' => (string) Str::uuid(),

            'customer_name' => $user->name,
            'customer_phone' => '07701234567',
            'customer_email' => $user->email,

            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Status Concurrency Address',
            'notes' => null,

            'payment_method' => 'cash_on_delivery',

            'subtotal' => 10000,
            'discount_amount' => 1000,
            'coupon_discount' => 1000,
            'shipping_fee' => 0,
            'delivery_fee' => 0,
            'total' => 9000,

            'status' => 'pending',
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,

            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'product_image' => null,

            'unit_price' => 10000,
            'quantity' => 1,
            'line_total' => 10000,
        ]);

        CouponUsage::query()->create([
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'order_id' => $order->id,

            'code_snapshot' => $coupon->code,
            'discount_type' => $coupon->type,
            'discount_value' => $coupon->value,
            'order_subtotal' => 10000,
            'discount_amount' => 1000,

            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,

            'ip_address' => '127.0.0.1',
            'user_agent' => 'Concurrency Test',
            'used_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Worker for status transitions
        |--------------------------------------------------------------------------
        */

        $worker = base_path(
            'tests/Feature/ConcurrentOrderStatusWorker.php'
        );

        file_put_contents(
            $worker,
            <<<'PHP'
<?php

use App\Http\Controllers\Admin\AdminOrderController;
use App\Models\Order;
use Illuminate\Http\Request;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$orderId = (string) $argv[1];
$status = (string) $argv[2];

$order = Order::query()->findOrFail($orderId);

$request = Request::create(
    '/admin/orders/' . $order->id . '/status',
    'POST',
    [
        'status' => $status,
    ]
);

try {
    $response = app(AdminOrderController::class)->updateStatus(
        $request,
        $order
    );

    echo json_encode([
        'success' => true,
        'status' => $response->getStatusCode(),
    ]);

    exit(0);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'exception' => get_class($e),
        'message' => $e->getMessage(),
    ]);

    exit(2);
}
PHP
        );

        /*
        |--------------------------------------------------------------------------
        | 5. Prepare concurrent operations
        |--------------------------------------------------------------------------
        */

        $php = PHP_BINARY;

        $cancelCommand = sprintf(
            '"%s" "%s" "%s" "%s"',
            $php,
            $worker,
            $order->id,
            'cancelled'
        );

        $processingCommand = sprintf(
            '"%s" "%s" "%s" "%s"',
            $php,
            $worker,
            $order->id,
            'processing'
        );

        /*
         * Start both operations as close together as possible.
         */

        $cancelProcess = proc_open(
            $cancelCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $cancelPipes
        );

        $processingProcess = proc_open(
            $processingCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $processingPipes
        );

        $this->assertIsResource($cancelProcess);
        $this->assertIsResource($processingProcess);

        /*
        |--------------------------------------------------------------------------
        | 6. Collect worker results
        |--------------------------------------------------------------------------
        */

        $cancelOutput = stream_get_contents($cancelPipes[1]);
        $cancelError = stream_get_contents($cancelPipes[2]);

        $processingOutput = stream_get_contents($processingPipes[1]);
        $processingError = stream_get_contents($processingPipes[2]);

        fclose($cancelPipes[1]);
        fclose($cancelPipes[2]);

        fclose($processingPipes[1]);
        fclose($processingPipes[2]);

        $cancelExit = proc_close($cancelProcess);
        $processingExit = proc_close($processingProcess);

        @unlink($worker);

        if ($cancelExit !== 0) {
            $this->fail(
                "Cancellation worker failed.\n"
                . "Exit code: {$cancelExit}\n"
                . "STDOUT:\n{$cancelOutput}\n"
                . "STDERR:\n{$cancelError}"
            );
        }

        if ($processingExit !== 0) {
            $this->fail(
                "Processing worker failed.\n"
                . "Exit code: {$processingExit}\n"
                . "STDOUT:\n{$processingOutput}\n"
                . "STDERR:\n{$processingError}"
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Reload final database state
        |--------------------------------------------------------------------------
        */

        $finalOrder = Order::query()->findOrFail($order->id);
        $finalProduct = Product::query()->findOrFail($product->id);
        $finalCoupon = Coupon::query()->findOrFail($coupon->id);

        $remainingCouponUsage = CouponUsage::query()
            ->where('order_id', $order->id)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 8. Final order state
        |--------------------------------------------------------------------------
        |
        | If cancellation wins the order lock first:
        | pending -> cancelled
        | processing must not move the cancelled order.
        |
        | If processing wins first:
        | pending -> processing -> cancelled
        |
        | The final status must be cancelled in either valid ordering.
        */

        $this->assertSame(
            'cancelled',
            $finalOrder->status,
            'Concurrent processing and cancellation must not leave the order in processing.'
        );

        /*
        |--------------------------------------------------------------------------
        | 9. Inventory consistency
        |--------------------------------------------------------------------------
        |
        | Expected final state:
        |
        | stock          = 1
        | reserved_stock = 0
        |
        | If processing commits the reservation, it decrements both
        | stock and reserved_stock. Subsequent cancellation restores
        | physical stock.
        |
        | If cancellation happens first, it releases the reservation
        | without decrementing physical stock.
        */

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'Cancellation must leave exactly one physical unit in stock.'
        );

        $this->assertSame(
            0,
            (int) $finalProduct->reserved_stock,
            'The pending reservation must be released or committed and subsequently restored exactly once.'
        );

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->stock,
            'Physical stock cannot be negative.'
        );

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->reserved_stock,
            'Reserved stock cannot be negative.'
        );

        $this->assertLessThanOrEqual(
            (int) $finalProduct->stock,
            (int) $finalProduct->reserved_stock,
            'Reserved stock cannot exceed physical stock.'
        );

        /*
        |--------------------------------------------------------------------------
        | 10. Coupon consistency
        |--------------------------------------------------------------------------
        */

        $this->assertSame(
            0,
            (int) $finalCoupon->usage_count,
            'Coupon usage_count must be decremented exactly once.'
        );

        $this->assertSame(
            0,
            $remainingCouponUsage,
            'The coupon usage record must be removed.'
        );

        /*
        |--------------------------------------------------------------------------
        | 11. Preserve order history
        |--------------------------------------------------------------------------
        */

        $this->assertSame(
            1,
            Order::query()->count(),
            'The status race must not create additional orders.'
        );

        $this->assertSame(
            1,
            OrderItem::query()
                ->where('order_id', $order->id)
                ->count(),
            'Status transitions must not alter order items.'
        );
    }
}
