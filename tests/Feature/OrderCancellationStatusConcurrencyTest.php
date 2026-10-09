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
            'stock' => 0,
            'is_visible' => true,
            'is_featured' => false,
        ]);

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
         * ==========================================================
         * Worker
         * ==========================================================
         *
         * The same worker can attempt either:
         *
         * - cancelled
         * - processing
         *
         * The controller itself is responsible for locking the
         * order and validating the transition from the current
         * database state.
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

$order = Order::query()
    ->findOrFail($orderId);

$request = Request::create(
    '/admin/orders/' . $order->id . '/status',
    'POST',
    [
        'status' => $status,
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

        $cancelOutput = stream_get_contents(
            $cancelPipes[1]
        );

        $cancelError = stream_get_contents(
            $cancelPipes[2]
        );

        $processingOutput = stream_get_contents(
            $processingPipes[1]
        );

        $processingError = stream_get_contents(
            $processingPipes[2]
        );

        fclose($cancelPipes[1]);
        fclose($cancelPipes[2]);

        fclose($processingPipes[1]);
        fclose($processingPipes[2]);

        $cancelExit = proc_close(
            $cancelProcess
        );

        $processingExit = proc_close(
            $processingProcess
        );

        @unlink($worker);

        /*
         * Neither worker should crash with an unexpected exception.
         *
         * A 422 invalid-transition response is expected in the
         * interleaving where cancellation obtains the order lock
         * first.
         */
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
         * ==========================================================
         * Final state
         * ==========================================================
         */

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
         * Critical assertion
         * ==========================================================
         *
         * Regardless of which worker obtained the lock first,
         * the order must eventually be cancelled.
         *
         * Case A:
         *
         * cancelled gets lock first
         * -> pending => cancelled
         * -> processing then sees cancelled
         * -> processing is rejected
         *
         * Case B:
         *
         * processing gets lock first
         * -> pending => processing
         * -> cancelled then gets lock
         * -> processing => cancelled
         *
         * Therefore the final state must always be cancelled.
         */

        $this->assertSame(
            'cancelled',
            $finalOrder->status,
            'Concurrent processing and cancellation must never leave the order in processing.'
        );

        /*
         * Cancellation must restore the original stock exactly once.
         *
         * Initial stock = 0.
         * Original order quantity = 1.
         *
         * Final stock must therefore be 1.
         */
        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'Cancellation must restore inventory exactly once.'
        );

        /*
         * The coupon had one usage before the race.
         *
         * Final usage_count must be zero.
         */
        $this->assertSame(
            0,
            (int) $finalCoupon->usage_count,
            'Coupon usage_count must be decremented exactly once.'
        );

        /*
         * CouponUsage is physically deleted by restoreCouponUsage().
         */
        $this->assertSame(
            0,
            $remainingCouponUsage,
            'Coupon usage must be removed exactly once.'
        );

        /*
         * The order itself must remain the only order.
         */
        $this->assertSame(
            1,
            Order::query()->count(),
            'The status race must not create additional orders.'
        );

        /*
         * Order items must remain untouched.
         */
        $this->assertSame(
            1,
            OrderItem::query()
                ->where(
                    'order_id',
                    $order->id
                )
                ->count(),
            'Status changes must not alter order items.'
        );
    }
}