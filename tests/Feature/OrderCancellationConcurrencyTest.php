<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderCancellationConcurrencyTest extends TestCase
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

    public function test_concurrent_checkout_and_order_cancellation_keep_stock_consistent(): void
    {
        /*
         * -------------------------------------------------------------
         * Product
         * -------------------------------------------------------------
         *
         * The existing pending order reserves one physical unit.
         *
         * stock          = 1
         * reserved_stock = 1
         * available      = 0
         */

        $category = Category::query()->create([
            'name' => 'Concurrency Category',
            'slug' => 'concurrency-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Cancellation Concurrency Product',
            'slug' => 'cancellation-concurrency-product-' . uniqid(),
            'sku' => 'CANCEL-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 1,
            'reserved_stock' => 1,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        /*
         * -------------------------------------------------------------
         * Existing customer/order and checkout customer
         * -------------------------------------------------------------
         */

        $existingUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $checkoutUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $checkoutUser->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $existingOrder = Order::query()->create([
            'order_number' => 'CONCURRENCY-ORDER-1',
            'user_id' => $existingUser->id,
            'coupon_id' => null,
            'checkout_token' => (string) Str::uuid(),

            'customer_name' => $existingUser->name,
            'customer_phone' => '07701234567',
            'customer_email' => $existingUser->email,

            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Existing Order Address',
            'notes' => null,

            'payment_method' => 'cash_on_delivery',

            'subtotal' => 10000,
            'discount_amount' => 0,
            'coupon_discount' => 0,
            'shipping_fee' => 0,
            'delivery_fee' => 0,
            'total' => 10000,

            'status' => 'pending',
        ]);

        OrderItem::query()->create([
            'order_id' => $existingOrder->id,
            'product_id' => $product->id,

            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'product_image' => null,

            'unit_price' => 10000,
            'quantity' => 1,
            'line_total' => 10000,
        ]);

        /*
         * -------------------------------------------------------------
         * Worker 1: checkout
         * -------------------------------------------------------------
         */

        $checkoutWorker = base_path(
            'tests/Feature/ConcurrentOrderCheckoutWorker.php'
        );

        file_put_contents(
            $checkoutWorker,
            <<<'PHP'
<?php

use App\Http\Controllers\CheckoutController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$userId = (string) $argv[1];

$user = User::query()->findOrFail($userId);

$request = Request::create(
    '/checkout',
    'POST',
    [
        'checkout_token' => (string) Str::uuid(),
        'full_name' => $user->name,
        'phone' => '07701234567',
        'province' => 'basra',
        'city' => 'Basra',
        'address' => 'Concurrent Checkout Address',
        'notes' => null,
        'payment_method' => 'cash_on_delivery',
        'coupon_code' => null,
        'terms' => '1',
    ]
);

$request->setUserResolver(fn () => $user);

try {
    $response = app(CheckoutController::class)->store($request);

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

    /*
     * Exit code 2 represents a rejected checkout.
     */
    exit(2);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Worker 2: cancel the existing order
         * -------------------------------------------------------------
         */

        $cancelWorker = base_path(
            'tests/Feature/ConcurrentOrderCancellationWorker.php'
        );

        file_put_contents(
            $cancelWorker,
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

$order = Order::query()->findOrFail($orderId);

$request = Request::create(
    '/admin/orders/' . $order->id . '/status',
    'POST',
    [
        'status' => 'cancelled',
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

    exit(3);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Start both workers
         * -------------------------------------------------------------
         */

        $php = PHP_BINARY;

        $checkoutCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $checkoutWorker,
            $checkoutUser->id
        );

        $cancelCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $cancelWorker,
            $existingOrder->id
        );

        $checkoutProcess = proc_open(
            $checkoutCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $checkoutPipes
        );

        $cancelProcess = proc_open(
            $cancelCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $cancelPipes
        );

        $this->assertIsResource($checkoutProcess);
        $this->assertIsResource($cancelProcess);

        /*
         * -------------------------------------------------------------
         * Read worker output
         * -------------------------------------------------------------
         */

        $checkoutOutput = stream_get_contents($checkoutPipes[1]);
        $checkoutError = stream_get_contents($checkoutPipes[2]);

        $cancelOutput = stream_get_contents($cancelPipes[1]);
        $cancelError = stream_get_contents($cancelPipes[2]);

        fclose($checkoutPipes[1]);
        fclose($checkoutPipes[2]);

        fclose($cancelPipes[1]);
        fclose($cancelPipes[2]);

        $checkoutExit = proc_close($checkoutProcess);
        $cancelExit = proc_close($cancelProcess);

        @unlink($checkoutWorker);
        @unlink($cancelWorker);

        /*
         * -------------------------------------------------------------
         * Cancellation must succeed
         * -------------------------------------------------------------
         */

        if ($cancelExit !== 0) {
            $this->fail(
                "Order cancellation worker failed.\n"
                . "Exit code: {$cancelExit}\n"
                . "STDOUT:\n{$cancelOutput}\n"
                . "STDERR:\n{$cancelError}"
            );
        }

        /*
         * -------------------------------------------------------------
         * Checkout can succeed or be rejected
         * -------------------------------------------------------------
         *
         * Success means cancellation released the reservation first.
         * Rejection means checkout checked availability while the
         * existing order's reservation was still active.
         */

        if ($checkoutExit !== 0 && $checkoutExit !== 2) {
            $this->fail(
                "Unexpected checkout worker failure.\n"
                . "Exit code: {$checkoutExit}\n"
                . "STDOUT:\n{$checkoutOutput}\n"
                . "STDERR:\n{$checkoutError}"
            );
        }

        $checkoutSucceeded = $checkoutExit === 0;

        /*
         * -------------------------------------------------------------
         * Reload final database state
         * -------------------------------------------------------------
         */

        $finalProduct = Product::query()->findOrFail($product->id);

        $finalExistingOrder = Order::query()
            ->findOrFail($existingOrder->id);

        $checkoutOrders = Order::query()
            ->where('user_id', $checkoutUser->id)
            ->get();

        /*
         * Cancellation must happen exactly once.
         */

        $this->assertSame(
            'cancelled',
            $finalExistingOrder->status,
            'The existing order must end in cancelled status.'
        );

        /*
         * General inventory invariants:
         *
         * stock must not be negative.
         * reserved_stock must not be negative.
         * reserved_stock cannot exceed physical stock.
         */

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->stock,
            'Physical stock must not be negative.'
        );

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->reserved_stock,
            'Reserved stock must not be negative.'
        );

        $this->assertLessThanOrEqual(
            (int) $finalProduct->stock,
            (int) $finalProduct->reserved_stock,
            'Reserved stock cannot exceed physical stock.'
        );

        /*
         * -------------------------------------------------------------
         * Outcome A: checkout succeeds
         * -------------------------------------------------------------
         *
         * Cancellation releases the old reservation:
         *
         * stock          = 1
         * reserved_stock = 0
         *
         * Checkout reserves the available unit:
         *
         * stock          = 1
         * reserved_stock = 1
         *
         * The new order remains pending.
         */

        if ($checkoutSucceeded) {
            $this->assertSame(
                1,
                (int) $finalProduct->stock,
                'Successful checkout must not decrement physical stock.'
            );

            $this->assertSame(
                1,
                (int) $finalProduct->reserved_stock,
                'Successful checkout must reserve exactly one unit.'
            );

            $this->assertCount(
                1,
                $checkoutOrders,
                'Successful checkout must create exactly one order.'
            );

            $checkoutOrder = $checkoutOrders->first();

            $this->assertSame(
                'pending',
                $checkoutOrder->status,
                'The new order must remain pending.'
            );

            $this->assertSame(
                1,
                OrderItem::query()
                    ->where('order_id', $checkoutOrder->id)
                    ->count(),
                'The new order must contain exactly one order item.'
            );

            $this->assertSame(
                0,
                $checkoutUser->cartItems()
                    ->where('product_id', $product->id)
                    ->count(),
                'Successful checkout must clear the purchased cart item.'
            );

            $this->assertSame(
                2,
                Order::query()->count(),
                'Successful checkout must leave exactly two orders.'
            );

            return;
        }

        /*
         * -------------------------------------------------------------
         * Outcome B: checkout is rejected
         * -------------------------------------------------------------
         *
         * Checkout sees the existing reservation and cannot reserve
         * the same unit a second time.
         *
         * Cancellation releases the original reservation:
         *
         * stock          = 1
         * reserved_stock = 0
         */

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'Rejected checkout must leave one physical unit in stock.'
        );

        $this->assertSame(
            0,
            (int) $finalProduct->reserved_stock,
            'Cancellation must release the original reservation.'
        );

        $this->assertCount(
            0,
            $checkoutOrders,
            'Rejected checkout must not create an order.'
        );

        $this->assertSame(
            1,
            Order::query()->count(),
            'Rejected checkout must not create an additional order.'
        );

        $this->assertSame(
            1,
            $checkoutUser->cartItems()
                ->where('product_id', $product->id)
                ->count(),
            'Rejected checkout must leave the cart item intact.'
        );
    }
}
