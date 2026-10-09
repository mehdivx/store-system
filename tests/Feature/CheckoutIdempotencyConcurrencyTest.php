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
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutIdempotencyConcurrencyTest extends TestCase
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

    public function test_concurrent_same_checkout_token_creates_only_one_order(): void
    {
        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Idempotency Test Product',
            'slug' => 'idempotency-test-product-' . uniqid(),
            'sku' => 'IDEMP-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 5,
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
         * Both concurrent requests must use the exact same
         * checkout token.
         */
        $checkoutToken = (string) Str::uuid();

        /*
         * -------------------------------------------------------------
         * Create worker.
         * -------------------------------------------------------------
         */

        $workerFile = base_path(
            'tests/Feature/ConcurrentSameTokenCheckoutWorker.php'
        );

        file_put_contents(
            $workerFile,
            <<<'PHP'
<?php

use App\Http\Controllers\CheckoutController;
use App\Models\User;
use Illuminate\Http\Request;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$userId = (string) $argv[1];
$checkoutToken = (string) $argv[2];

$user = User::query()
    ->findOrFail($userId);

$request = Request::create(
    '/checkout',
    'POST',
    [
        'checkout_token' => $checkoutToken,
        'full_name' => $user->name,
        'phone' => '07701234567',
        'province' => 'basra',
        'city' => 'Basra',
        'address' => 'Test Address',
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

    $location = method_exists($response, 'getTargetUrl')
        ? $response->getTargetUrl()
        : null;

    echo json_encode([
        'success' => true,
        'status' => $response->getStatusCode(),
        'location' => $location,
    ]);

    exit(0);

} catch (Throwable $e) {

    echo json_encode([
        'success' => false,
        'exception' => get_class($e),
        'message' => $e->getMessage(),
    ]);

    exit(1);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Start both workers.
         * -------------------------------------------------------------
         */

        $php = PHP_BINARY;

        $commandOne = sprintf(
            '"%s" "%s" "%s" "%s"',
            $php,
            $workerFile,
            $user->id,
            $checkoutToken
        );

        $commandTwo = sprintf(
            '"%s" "%s" "%s" "%s"',
            $php,
            $workerFile,
            $user->id,
            $checkoutToken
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

        /*
         * -------------------------------------------------------------
         * Read outputs.
         * -------------------------------------------------------------
         */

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

        @unlink($workerFile);

        /*
         * -------------------------------------------------------------
         * Both requests must complete successfully.
         * -------------------------------------------------------------
         */

        $this->assertSame(
            0,
            $exitOne,
            "Worker 1 failed.\n"
            . "STDOUT:\n{$outputOne}\n"
            . "STDERR:\n{$errorOne}"
        );

        $this->assertSame(
            0,
            $exitTwo,
            "Worker 2 failed.\n"
            . "STDOUT:\n{$outputTwo}\n"
            . "STDERR:\n{$errorTwo}"
        );

        /*
         * -------------------------------------------------------------
         * Database verification.
         * -------------------------------------------------------------
         */

        /*
         * Same user + same checkout token must produce
         * exactly one order.
         */
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->where(
                'checkout_token',
                $checkoutToken
            )
            ->get();

        $this->assertCount(
            1,
            $orders,
            'Concurrent requests with the same checkout token must create exactly one order.'
        );

        $order = $orders->first();

        /*
         * Exactly one order item.
         */
        $this->assertSame(
            1,
            OrderItem::query()
                ->where(
                    'order_id',
                    $order->id
                )
                ->count()
        );

        /*
         * Exactly one item must have been ordered.
         */
        $this->assertSame(
            1,
            (int) OrderItem::query()
                ->where(
                    'order_id',
                    $order->id
                )
                ->sum('quantity')
        );

        /*
         * Stock must have been reduced exactly once:
         *
         * 5 -> 4
         */
        $finalProduct = Product::query()
            ->findOrFail($product->id);

        $this->assertSame(
            4,
            (int) $finalProduct->stock,
            'The same checkout must consume stock only once.'
        );

        /*
         * The cart must be empty after the successful checkout.
         */
        $this->assertSame(
            0,
            $user->cartItems()->count(),
            'The cart must be cleared after the checkout.'
        );

        /*
         * There must be exactly one order belonging to this user.
         */
        $this->assertSame(
            1,
            Order::query()
                ->where(
                    'user_id',
                    $user->id
                )
                ->count()
        );
    }
}