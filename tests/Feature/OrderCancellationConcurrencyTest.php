<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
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
            /*
             * The existing order already consumed the only unit.
             */
            'price' => 10000,
            'stock' => 0,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        /*
         * -------------------------------------------------------------
         * Existing customer/order
         * -------------------------------------------------------------
         */

        $existingUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $checkoutUser = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        /*
         * The checkout user wants to buy the same product.
         */
        $checkoutUser->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        /*
         * This order represents the unit that has already been
         * deducted from inventory.
         */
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
         * Worker 1:
         * Checkout the same product.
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

$user = User::query()
    ->findOrFail($userId);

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

$request->setUserResolver(
    fn () => $user
);

try {
    $response = app(
        CheckoutController::class
    )->store($request);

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
     * Exit code 2 means the checkout was rejected.
     *
     * This is expected when checkout obtains the product lock
     * before cancellation restores the stock.
     */
    exit(2);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Worker 2:
         * Cancel the existing order.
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

    exit(3);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Start both workers.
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
         * Read outputs.
         * -------------------------------------------------------------
         */

        $checkoutOutput = stream_get_contents(
            $checkoutPipes[1]
        );

        $checkoutError = stream_get_contents(
            $checkoutPipes[2]
        );

        $cancelOutput = stream_get_contents(
            $cancelPipes[1]
        );

        $cancelError = stream_get_contents(
            $cancelPipes[2]
        );

        fclose($checkoutPipes[1]);
        fclose($checkoutPipes[2]);

        fclose($cancelPipes[1]);
        fclose($cancelPipes[2]);

        $checkoutExit = proc_close(
            $checkoutProcess
        );

        $cancelExit = proc_close(
            $cancelProcess
        );

        @unlink($checkoutWorker);
        @unlink($cancelWorker);

        /*
         * -------------------------------------------------------------
         * Cancellation must always succeed.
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
         * Checkout may either succeed or be rejected.
         * -------------------------------------------------------------
         *
         * Both outcomes are valid depending on which transaction
         * obtains the product lock first.
         */

        if (
            $checkoutExit !== 0
            && $checkoutExit !== 2
        ) {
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
         * Reload final state.
         * -------------------------------------------------------------
         */

        $finalProduct = Product::query()
            ->findOrFail($product->id);

        $finalExistingOrder = Order::query()
            ->findOrFail($existingOrder->id);

        $checkoutOrders = Order::query()
            ->where(
                'user_id',
                $checkoutUser->id
            )
            ->get();

        /*
         * -------------------------------------------------------------
         * Cancellation must have happened exactly once.
         * -------------------------------------------------------------
         */

        $this->assertSame(
            'cancelled',
            $finalExistingOrder->status,
            'The existing order must end in cancelled status.'
        );

        /*
         * -------------------------------------------------------------
         * Outcome A:
         *
         * Cancellation obtained the product lock first.
         *
         * Stock:
         *
         *   0
         *   +1 cancellation restore
         *   -1 successful checkout
         *   = 0
         *
         * There should be two orders total.
         * -------------------------------------------------------------
         */

        if ($checkoutSucceeded) {
            $this->assertSame(
                0,
                (int) $finalProduct->stock,
                'When checkout succeeds after cancellation, final stock must be zero.'
            );

            $this->assertCount(
                1,
                $checkoutOrders,
                'A successful concurrent checkout must create exactly one order.'
            );

            $checkoutOrder = $checkoutOrders->first();

            $this->assertSame(
                'pending',
                $checkoutOrder->status,
                'The successful checkout order must remain pending.'
            );

            $this->assertSame(
                1,
                OrderItem::query()
                    ->where(
                        'order_id',
                        $checkoutOrder->id
                    )
                    ->count(),
                'The successful checkout must contain exactly one order item.'
            );

            /*
             * The cancelled order + the new checkout order.
             */
            $this->assertSame(
                2,
                Order::query()->count(),
                'Cancellation plus successful checkout must result in exactly two orders.'
            );

            return;
        }

        /*
         * -------------------------------------------------------------
         * Outcome B:
         *
         * Checkout obtained the product lock first.
         *
         * It sees stock = 0 and is rejected.
         *
         * Cancellation then restores the unit.
         *
         * Final stock = 1.
         * -------------------------------------------------------------
         */

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'When checkout loses the race, cancellation must restore the stock to one.'
        );

        /*
         * The rejected checkout must not create an order.
         */
        $this->assertCount(
            0,
            $checkoutOrders,
            'A rejected checkout must not create an order.'
        );

        /*
         * Only the original cancelled order remains.
         */
        $this->assertSame(
            1,
            Order::query()->count(),
            'A rejected checkout must not create an additional order.'
        );

        /*
         * The cart must remain because checkout was rejected.
         */
        $this->assertSame(
            1,
            $checkoutUser->cartItems()
                ->where(
                    'product_id',
                    $product->id
                )
                ->count(),
            'The rejected checkout must not remove the cart item.'
        );
    }
}