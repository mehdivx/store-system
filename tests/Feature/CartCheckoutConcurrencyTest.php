<?php

namespace Tests\Feature;

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Tests\TestCase;

class CartCheckoutConcurrencyTest extends TestCase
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

    public function test_concurrent_cart_update_and_checkout_keep_quantity_and_stock_consistent(): void
    {
        $category = Category::query()->create([
            'name' => 'Cart Concurrency Category',
            'slug' => 'cart-concurrency-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Cart Checkout Concurrency Product',
            'slug' => 'cart-checkout-concurrency-' . uniqid(),
            'sku' => 'CART-CONCURRENCY-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 2,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $cartItem = $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        /*
         * ==========================================================
         * Checkout worker
         * ==========================================================
         */

        $checkoutWorker = base_path(
            'tests/Feature/ConcurrentCartCheckoutWorker.php'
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
        'address' => 'Concurrent Cart Checkout Address',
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

    exit(2);
}
PHP
        );

        /*
         * ==========================================================
         * Cart update worker
         * ==========================================================
         */

        $updateWorker = base_path(
            'tests/Feature/ConcurrentCartUpdateWorker.php'
        );

        file_put_contents(
            $updateWorker,
            <<<'PHP'
<?php

use App\Http\Controllers\CartController;
use App\Models\CartItem;
use Illuminate\Http\Request;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$cartItemId = (string) $argv[1];

$cartItem = CartItem::query()
    ->findOrFail($cartItemId);

$request = Request::create(
    '/cart/' . $cartItem->id,
    'PUT',
    [
        'quantity' => 2,
    ]
);

try {
    $response = app(
        CartController::class
    )->update(
        $request,
        $cartItem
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

        $checkoutCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $checkoutWorker,
            $user->id
        );

        $updateCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $updateWorker,
            $cartItem->id
        );

        /*
         * Start both operations as close together as possible.
         */
        $checkoutProcess = proc_open(
            $checkoutCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $checkoutPipes
        );

        $updateProcess = proc_open(
            $updateCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $updatePipes
        );

        $this->assertIsResource($checkoutProcess);
        $this->assertIsResource($updateProcess);

        $checkoutOutput = stream_get_contents(
            $checkoutPipes[1]
        );

        $checkoutError = stream_get_contents(
            $checkoutPipes[2]
        );

        $updateOutput = stream_get_contents(
            $updatePipes[1]
        );

        $updateError = stream_get_contents(
            $updatePipes[2]
        );

        fclose($checkoutPipes[1]);
        fclose($checkoutPipes[2]);

        fclose($updatePipes[1]);
        fclose($updatePipes[2]);

        $checkoutExit = proc_close(
            $checkoutProcess
        );

        $updateExit = proc_close(
            $updateProcess
        );

        @unlink($checkoutWorker);
        @unlink($updateWorker);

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

        if (
            $updateExit !== 0
            && $updateExit !== 2
        ) {
            $this->fail(
                "Unexpected cart update worker failure.\n"
                . "Exit code: {$updateExit}\n"
                . "STDOUT:\n{$updateOutput}\n"
                . "STDERR:\n{$updateError}"
            );
        }

        $checkoutSucceeded = $checkoutExit === 0;
        $updateSucceeded = $updateExit === 0;

        /*
         * ==========================================================
         * Final database state
         * ==========================================================
         */

        $finalProduct = Product::query()
            ->findOrFail($product->id);

        $orders = Order::query()
            ->where(
                'user_id',
                $user->id
            )
            ->get();

        /*
         * ==========================================================
         * Basic safety assertions
         * ==========================================================
         */

        $this->assertLessThanOrEqual(
            1,
            $orders->count(),
            'Concurrent cart update and checkout must never create multiple orders.'
        );

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->stock,
            'Concurrent cart update and checkout must never produce negative stock.'
        );

        /*
         * ==========================================================
         * Successful checkout
         * ==========================================================
         */

        if ($checkoutSucceeded) {
            $this->assertCount(
                1,
                $orders,
                'A successful checkout must create exactly one order.'
            );

            $order = $orders->first();

            $orderItem = OrderItem::query()
                ->where(
                    'order_id',
                    $order->id
                )
                ->firstOrFail();

            /*
             * The checkout must use either:
             *
             * quantity 1
             *
             * or
             *
             * quantity 2
             *
             * depending on which transaction obtained the
             * relevant locks first.
             */
            $this->assertContains(
                (int) $orderItem->quantity,
                [1, 2],
                'The order quantity must be one of the valid serialized cart states.'
            );

            $expectedStock = 2 - (int) $orderItem->quantity;

            $this->assertSame(
                $expectedStock,
                (int) $finalProduct->stock,
                'Final stock must exactly match the quantity actually ordered.'
            );

            /*
             * Checkout clears the cart after creating the order.
             *
             * If the cart update legitimately obtains its lock after
             * checkout has already cleared the cart, it must not cause
             * a second order or corrupt stock.
             */
            $remainingCartItem = $user->cartItems()
                ->where(
                    'product_id',
                    $product->id
                )
                ->first();

            if ($remainingCartItem) {
                $this->assertSame(
                    2,
                    (int) $remainingCartItem->quantity,
                    'If cart update runs after checkout, its final quantity must be exactly two.'
                );
            }

            return;
        }

        /*
         * ==========================================================
         * Checkout rejected
         * ==========================================================
         *
         * If checkout loses because the cart update changes the
         * quantity before checkout reads/locks it, the update itself
         * must still leave the cart in a valid state.
         */

        if ($updateSucceeded) {
            $finalCartItem = $user->cartItems()
                ->where(
                    'product_id',
                    $product->id
                )
                ->first();

            $this->assertNotNull(
                $finalCartItem,
                'A successful cart update must leave the cart item available when checkout did not create an order.'
            );

            $this->assertSame(
                2,
                (int) $finalCartItem->quantity,
                'A successful cart update must result in quantity two.'
            );
        }

        $this->assertSame(
            2,
            (int) $finalProduct->stock,
            'If checkout does not create an order, stock must remain unchanged.'
        );

        $this->assertSame(
            0,
            $orders->count(),
            'A rejected checkout must not create an order.'
        );
    }
}
