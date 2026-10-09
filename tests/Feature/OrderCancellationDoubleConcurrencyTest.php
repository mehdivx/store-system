<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminOrderController;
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

class OrderCancellationDoubleConcurrencyTest extends TestCase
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

    public function test_concurrent_cancellation_of_same_order_restores_inventory_and_coupon_only_once(): void
    {
        $category = Category::query()->create([
            'name' => 'Concurrency Category',
            'slug' => 'concurrency-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Double Cancellation Product',
            'slug' => 'double-cancellation-product-' . uniqid(),
            'sku' => 'DOUBLE-CANCEL-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 0,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $coupon = Coupon::query()->create([
            'code' => 'DOUBLECANCEL' . strtoupper(uniqid()),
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

        $order = Order::query()->create([
            'order_number' => 'DOUBLE-CANCEL-ORDER-1',
            'user_id' => $user->id,
            'coupon_id' => $coupon->id,
            'checkout_token' => (string) Str::uuid(),
            'customer_name' => $user->name,
            'customer_phone' => '07701234567',
            'customer_email' => $user->email,
            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Cancellation Test Address',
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

        $worker = base_path(
            'tests/Feature/ConcurrentSameOrderCancellationWorker.php'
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

$order = Order::query()
    ->findOrFail($orderId);

$request = Request::create(
    '/admin/orders/' . $order->id . '/status',
    'POST',
    [
        'status' => 'cancelled',
    ]
);

try {
    $response = app(
        AdminOrderController::class
    )->updateStatus(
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

        $php = PHP_BINARY;

        $commandOne = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $worker,
            $order->id
        );

        $commandTwo = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $worker,
            $order->id
        );

        $processOne = proc_open(
            $commandOne,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipesOne
        );

        $processTwo = proc_open(
            $commandTwo,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipesTwo
        );

        $this->assertIsResource($processOne);
        $this->assertIsResource($processTwo);

        $outputOne = stream_get_contents(
            $pipesOne[1]
        );

        $errorOne = stream_get_contents(
            $pipesOne[2]
        );

        $outputTwo = stream_get_contents(
            $pipesTwo[1]
        );

        $errorTwo = stream_get_contents(
            $pipesTwo[2]
        );

        fclose($pipesOne[1]);
        fclose($pipesOne[2]);

        fclose($pipesTwo[1]);
        fclose($pipesTwo[2]);

        $exitOne = proc_close(
            $processOne
        );

        $exitTwo = proc_close(
            $processTwo
        );

        @unlink($worker);

        if ($exitOne !== 0) {
            $this->fail(
                "First cancellation worker failed.\n"
                . "Exit code: {$exitOne}\n"
                . "STDOUT:\n{$outputOne}\n"
                . "STDERR:\n{$errorOne}"
            );
        }

        if ($exitTwo !== 0) {
            $this->fail(
                "Second cancellation worker failed.\n"
                . "Exit code: {$exitTwo}\n"
                . "STDOUT:\n{$outputTwo}\n"
                . "STDERR:\n{$errorTwo}"
            );
        }

        $finalOrder = Order::query()
            ->findOrFail($order->id);

        $finalProduct = Product::query()
            ->findOrFail($product->id);

        $finalCoupon = Coupon::query()
            ->findOrFail($coupon->id);

        $remainingCouponUsage = CouponUsage::query()
            ->where(
                'order_id',
                $order->id
            )
            ->count();

        /*
         * ==========================================================
         * Final state
         * ==========================================================
         */

        $this->assertSame(
            'cancelled',
            $finalOrder->status,
            'The order must end in cancelled status.'
        );

        /*
         * Original stock was zero because the order had already
         * consumed one unit.
         *
         * Cancellation must restore exactly one unit.
         *
         * If restoration happened twice, stock would become 2.
         */
        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'Concurrent cancellation must restore inventory exactly once.'
        );

        /*
         * The coupon had exactly one usage before cancellation.
         *
         * Both requests must not decrement it twice.
         */
        $this->assertSame(
            0,
            (int) $finalCoupon->usage_count,
            'Coupon usage_count must be decremented exactly once.'
        );

        /*
         * CouponUsage does not use SoftDeletes in this project.
         *
         * Therefore cancellation must physically delete the usage
         * record, and the second concurrent cancellation must not
         * cause an additional deletion or any other corruption.
         */
        $this->assertSame(
            0,
            $remainingCouponUsage,
            'The coupon usage record must be deleted exactly once.'
        );

        /*
         * There must still be exactly one order.
         *
         * The second cancellation must never create another order.
         */
        $this->assertSame(
            1,
            Order::query()->count(),
            'Concurrent cancellation must not create additional orders.'
        );

        /*
         * The order must still contain exactly one item.
         */
        $this->assertSame(
            1,
            OrderItem::query()
                ->where(
                    'order_id',
                    $order->id
                )
                ->count(),
            'Cancellation must not alter the order items.'
        );
    }
}