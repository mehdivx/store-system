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
use Illuminate\Support\Str;
use Tests\TestCase;

class CartClearCheckoutConcurrencyTest extends TestCase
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

    public function test_concurrent_cart_clear_and_checkout_keep_order_stock_and_cart_consistent(): void
    {
        $category = Category::query()->create([
            'name' => 'Cart Clear Concurrency Category',
            'slug' => 'cart-clear-concurrency-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Cart Clear Checkout Concurrency Product',
            'slug' => 'cart-clear-checkout-concurrency-' . uniqid(),
            'sku' => 'CART-CLEAR-CONCURRENCY-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 1,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        /*
         * ==========================================================
         * Checkout worker
         * ==========================================================
         */

        $checkoutWorker = base_path(
            'tests/Feature/ConcurrentCartClearCheckoutWorker.php'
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
        'address' => 'Concurrent Cart Clear Checkout Address',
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
         * Clear cart worker
         * ==========================================================
         */

        $clearWorker = base_path(
            'tests/Feature/ConcurrentCartClearWorker.php'
        );

        file_put_contents(
            $clearWorker,
            <<<'PHP'
<?php

use App\Http\Controllers\CartController;
use App\Models\User;
use Illuminate\Http\Request;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$userId = (string) $argv[1];

$user = User::query()
    ->findOrFail($userId);

$request = Request::create(
    '/cart',
    'DELETE'
);

$request->setUserResolver(
    fn () => $user
);

try {
    $response = app(
        CartController::class
    )->clear($request);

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
         * Start both workers
         * ==========================================================
         */

        $php = PHP_BINARY;

        $checkoutCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $checkoutWorker,
            $user->id
        );

        $clearCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $clearWorker,
            $user->id
        );

        $checkoutProcess = proc_open(
            $checkoutCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $checkoutPipes
        );

        $clearProcess = proc_open(
            $clearCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $clearPipes
        );

        $this->assertIsResource(
            $checkoutProcess
        );

        $this->assertIsResource(
            $clearProcess
        );

        /*
         * ==========================================================
         * Collect worker output
         * ==========================================================
         */

        $checkoutOutput = stream_get_contents(
            $checkoutPipes[1]
        );

        $checkoutError = stream_get_contents(
            $checkoutPipes[2]
        );

        $clearOutput = stream_get_contents(
            $clearPipes[1]
        );

        $clearError = stream_get_contents(
            $clearPipes[2]
        );

        fclose(
            $checkoutPipes[1]
        );

        fclose(
            $checkoutPipes[2]
        );

        fclose(
            $clearPipes[1]
        );

        fclose(
            $clearPipes[2]
        );

        $checkoutExit = proc_close(
            $checkoutProcess
        );

        $clearExit = proc_close(
            $clearProcess
        );

        @unlink($checkoutWorker);
        @unlink($clearWorker);

        /*
         * ==========================================================
         * Validate worker execution
         * ==========================================================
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

        if (
            $clearExit !== 0
            && $clearExit !== 2
        ) {
            $this->fail(
                "Unexpected clear worker failure.\n"
                . "Exit code: {$clearExit}\n"
                . "STDOUT:\n{$clearOutput}\n"
                . "STDERR:\n{$clearError}"
            );
        }

        $checkoutSucceeded =
            $checkoutExit === 0;

        $clearSucceeded =
            $clearExit === 0;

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

        $remainingCartItems = $user
            ->cartItems()
            ->get();

        /*
         * ==========================================================
         * Basic safety assertions
         * ==========================================================
         */

        $this->assertLessThanOrEqual(
            1,
            $orders->count(),
            'Concurrent cart clear and checkout must never create multiple orders.'
        );

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->stock,
            'Concurrent cart clear and checkout must never produce negative stock.'
        );

        /*
         * ==========================================================
         * Successful checkout
         * ==========================================================
         *
         * If checkout wins the race:
         *
         * 1. One order must exist.
         * 2. Exactly one product quantity must be ordered.
         * 3. Stock must decrease by exactly that quantity.
         * 4. The cart must be empty after checkout.
         *
         * Even if clear executes after checkout, the cart remains empty.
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

            $this->assertSame(
                1,
                (int) $orderItem->quantity,
                'The order must contain exactly the quantity that was present in the cart.'
            );

            $this->assertSame(
                0,
                (int) $finalProduct->stock,
                'Successful checkout must reduce stock from one to zero.'
            );

            $this->assertCount(
                0,
                $remainingCartItems,
                'The cart must be empty after a successful checkout.'
            );

            /*
             * If clear also succeeded, it must simply operate on
             * an already empty cart and remain harmless.
             */
            if ($clearSucceeded) {
                $this->assertCount(
                    0,
                    $remainingCartItems,
                    'A successful cart clear must leave no cart items.'
                );
            }

            return;
        }

        /*
         * ==========================================================
         * Checkout rejected
         * ==========================================================
         *
         * If clear wins first:
         *
         * 1. No order may be created.
         * 2. Stock must remain unchanged.
         * 3. The cart must be empty.
         */

        $this->assertSame(
            0,
            $orders->count(),
            'If checkout does not succeed because the cart was cleared first, no order may be created.'
        );

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'If checkout does not create an order, product stock must remain unchanged.'
        );

        if ($clearSucceeded) {
            $this->assertCount(
                0,
                $remainingCartItems,
                'A successful cart clear must leave the cart empty.'
            );
        }
    }
}