<?php

namespace Tests\Feature;

use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProductStockCheckoutConcurrencyTest extends TestCase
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

    public function test_concurrent_product_stock_update_and_checkout_keep_stock_and_order_consistent(): void
    {
        $category = Category::query()->create([
            'name' => 'Product Stock Concurrency Category',
            'slug' => 'product-stock-concurrency-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Product Stock Checkout Concurrency Product',
            'slug' => 'product-stock-checkout-concurrency-' . uniqid(),
            'sku' => 'PRODUCT-STOCK-CONCURRENCY-' . strtoupper(uniqid()),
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
            'tests/Feature/ConcurrentProductStockCheckoutWorker.php'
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
        'address' => 'Concurrent Product Stock Address',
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
         * Product stock update worker
         * ==========================================================
         *
         * This reproduces the important concurrency part of
         * ProductController::update():
         *
         * 1. Begin transaction.
         * 2. Lock the product row.
         * 3. Change stock to zero.
         * 4. Commit.
         *
         * The purpose is to verify that Checkout and product
         * modification serialize correctly on the same row lock.
         */

        $stockWorker = base_path(
            'tests/Feature/ConcurrentProductStockUpdateWorker.php'
        );

        file_put_contents(
            $stockWorker,
            <<<'PHP'
<?php

use App\Models\Product;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$productId = (string) $argv[1];

try {
    DB::transaction(function () use ($productId): void {

        $product = Product::query()
            ->whereKey($productId)
            ->lockForUpdate()
            ->firstOrFail();

        /*
         * Simulate an admin changing the stock to zero.
         */
        $product->update([
            'stock' => 0,
        ]);
    });

    echo json_encode([
        'success' => true,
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

        $stockCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $stockWorker,
            $product->id
        );

        $checkoutProcess = proc_open(
            $checkoutCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $checkoutPipes
        );

        $stockProcess = proc_open(
            $stockCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $stockPipes
        );

        $this->assertIsResource(
            $checkoutProcess
        );

        $this->assertIsResource(
            $stockProcess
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

        $stockOutput = stream_get_contents(
            $stockPipes[1]
        );

        $stockError = stream_get_contents(
            $stockPipes[2]
        );

        fclose(
            $checkoutPipes[1]
        );

        fclose(
            $checkoutPipes[2]
        );

        fclose(
            $stockPipes[1]
        );

        fclose(
            $stockPipes[2]
        );

        $checkoutExit = proc_close(
            $checkoutProcess
        );

        $stockExit = proc_close(
            $stockProcess
        );

        @unlink($checkoutWorker);
        @unlink($stockWorker);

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
            $stockExit !== 0
            && $stockExit !== 2
        ) {
            $this->fail(
                "Unexpected stock update worker failure.\n"
                . "Exit code: {$stockExit}\n"
                . "STDOUT:\n{$stockOutput}\n"
                . "STDERR:\n{$stockError}"
            );
        }

        $checkoutSucceeded =
            $checkoutExit === 0;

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

        $this->assertGreaterThanOrEqual(
            0,
            (int) $finalProduct->stock,
            'Concurrent stock update and checkout must never produce negative stock.'
        );

        $this->assertLessThanOrEqual(
            1,
            $orders->count(),
            'Concurrent stock update and checkout must never create multiple orders.'
        );

        /*
         * ==========================================================
         * Successful checkout
         * ==========================================================
         *
         * If Checkout obtained the product lock first:
         *
         * Checkout sees stock = 1 and creates the order.
         *
         * Then the stock-update transaction waits for the product
         * lock and eventually changes stock from 0 to 0.
         *
         * Final result:
         *
         * Order exists.
         * Stock = 0.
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
                'The successful checkout must contain exactly one item.'
            );

            $this->assertSame(
                0,
                (int) $finalProduct->stock,
                'Final stock must be zero after checkout and the concurrent stock update.'
            );

            return;
        }

        /*
         * ==========================================================
         * Stock update won first
         * ==========================================================
         *
         * If the stock update obtained the product lock first:
         *
         * stock becomes 0 and commits.
         *
         * Checkout then acquires the product lock and must read
         * the new stock value of zero.
         *
         * Therefore checkout must reject the order.
         */

        $this->assertSame(
            0,
            $orders->count(),
            'Checkout must not create an order after stock was changed to zero first.'
        );

        $this->assertSame(
            0,
            (int) $finalProduct->stock,
            'Final stock must remain zero when the stock update wins the race.'
        );

        $remainingCartItem = $user
            ->cartItems()
            ->where(
                'product_id',
                $product->id
            )
            ->first();

        $this->assertNotNull(
            $remainingCartItem,
            'Rejected checkout must leave the cart item available.'
        );

        $this->assertSame(
            1,
            (int) $remainingCartItem->quantity,
            'Rejected checkout must not modify the cart quantity.'
        );
    }
}