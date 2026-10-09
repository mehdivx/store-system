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

class ProductVisibilityCheckoutConcurrencyTest extends TestCase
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

    public function test_concurrent_product_visibility_change_and_checkout_keep_order_and_visibility_consistent(): void
    {
        $category = Category::query()->create([
            'name' => 'Product Visibility Concurrency Category',
            'slug' => 'product-visibility-concurrency-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Product Visibility Checkout Concurrency Product',
            'slug' => 'product-visibility-checkout-concurrency-' . uniqid(),
            'sku' => 'PRODUCT-VISIBILITY-CONCURRENCY-' . strtoupper(uniqid()),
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
            'tests/Feature/ConcurrentProductVisibilityCheckoutWorker.php'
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
        'address' => 'Concurrent Product Visibility Address',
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
         * Visibility update worker
         * ==========================================================
         *
         * This reproduces the important concurrency part of
         * ProductController::toggle():
         *
         * 1. Begin transaction.
         * 2. Lock the product row.
         * 3. Change is_visible from true to false.
         * 4. Commit.
         */

        $visibilityWorker = base_path(
            'tests/Feature/ConcurrentProductVisibilityWorker.php'
        );

        file_put_contents(
            $visibilityWorker,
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
         * Simulate an admin hiding the product.
         */
        $product->update([
            'is_visible' => false,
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

        $visibilityCommand = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $visibilityWorker,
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

        $visibilityProcess = proc_open(
            $visibilityCommand,
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $visibilityPipes
        );

        $this->assertIsResource(
            $checkoutProcess
        );

        $this->assertIsResource(
            $visibilityProcess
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

        $visibilityOutput = stream_get_contents(
            $visibilityPipes[1]
        );

        $visibilityError = stream_get_contents(
            $visibilityPipes[2]
        );

        fclose(
            $checkoutPipes[1]
        );

        fclose(
            $checkoutPipes[2]
        );

        fclose(
            $visibilityPipes[1]
        );

        fclose(
            $visibilityPipes[2]
        );

        $checkoutExit = proc_close(
            $checkoutProcess
        );

        $visibilityExit = proc_close(
            $visibilityProcess
        );

        @unlink($checkoutWorker);
        @unlink($visibilityWorker);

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
            $visibilityExit !== 0
            && $visibilityExit !== 2
        ) {
            $this->fail(
                "Unexpected visibility worker failure.\n"
                . "Exit code: {$visibilityExit}\n"
                . "STDOUT:\n{$visibilityOutput}\n"
                . "STDERR:\n{$visibilityError}"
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
            'Concurrent visibility change and checkout must never produce negative stock.'
        );

        $this->assertLessThanOrEqual(
            1,
            $orders->count(),
            'Concurrent visibility change and checkout must never create multiple orders.'
        );

        /*
         * The visibility worker always changes the product
         * from visible to hidden.
         */
        $this->assertFalse(
            (bool) $finalProduct->is_visible,
            'The concurrent visibility update must leave the product hidden.'
        );

        /*
         * ==========================================================
         * Successful checkout
         * ==========================================================
         *
         * If Checkout obtained the product lock first:
         *
         * 1. Checkout sees is_visible = true.
         * 2. Checkout creates the order.
         * 3. Visibility update waits for the product lock.
         * 4. Visibility update then hides the product.
         *
         * This is a valid serialized outcome.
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
                'Successful checkout must reduce stock from one to zero.'
            );

            $remainingCartItem = $user
                ->cartItems()
                ->where(
                    'product_id',
                    $product->id
                )
                ->first();

            $this->assertNull(
                $remainingCartItem,
                'A successful checkout must clear the purchased product from the cart.'
            );

            return;
        }

        /*
         * ==========================================================
         * Visibility update won first
         * ==========================================================
         *
         * If the visibility update obtained the product lock first:
         *
         * 1. is_visible becomes false.
         * 2. The transaction commits.
         * 3. Checkout obtains the product lock.
         * 4. Checkout reads is_visible = false.
         * 5. Checkout rejects the product.
         *
         * Therefore no order may exist and stock must remain unchanged.
         */

        $this->assertSame(
            0,
            $orders->count(),
            'Checkout must not create an order after the product becomes hidden first.'
        );

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'If visibility is changed first, rejected checkout must not modify stock.'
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