<?php

namespace Tests\Feature;

use App\Http\Controllers\CheckoutController;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Tests\TestCase;

class CouponConcurrencyTest extends TestCase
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

    public function test_concurrent_coupon_usage_cannot_exceed_global_usage_limit(): void
    {
        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Coupon Concurrency Product',
            'slug' => 'coupon-concurrency-product-' . uniqid(),
            'sku' => 'COUPON-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 10,
            'is_visible' => true,
            'is_featured' => false,
        ]);

        /*
         * The coupon can only be used once globally.
         */
        $coupon = Coupon::query()->create([
            'code' => 'RACE10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order' => 0,
            'usage_limit' => 1,
            'usage_count' => 0,
            'customer_usage_limit' => 1,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ]);

        $userOne = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $userTwo = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $userOne->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $userTwo->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        /*
         * -------------------------------------------------------------
         * Create worker.
         * -------------------------------------------------------------
         */

        $workerFile = base_path(
            'tests/Feature/ConcurrentCouponCheckoutWorker.php'
        );

        file_put_contents(
            $workerFile,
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
$couponCode = (string) $argv[2];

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
        'address' => 'Test Address',
        'notes' => null,
        'payment_method' => 'cash_on_delivery',
        'coupon_code' => $couponCode,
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
     * This is expected for one worker because the coupon
     * has a global usage limit of exactly one.
     */
    exit(2);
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
            $userOne->id,
            $coupon->code
        );

        $commandTwo = sprintf(
            '"%s" "%s" "%s" "%s"',
            $php,
            $workerFile,
            $userTwo->id,
            $coupon->code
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
         * Read worker output.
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
         * Exactly one worker must succeed.
         * -------------------------------------------------------------
         */

        $successfulWorkers = 0;
        $rejectedWorkers = 0;

        foreach (
            [
                [
                    'exit' => $exitOne,
                    'output' => $outputOne,
                    'error' => $errorOne,
                ],
                [
                    'exit' => $exitTwo,
                    'output' => $outputTwo,
                    'error' => $errorTwo,
                ],
            ] as $worker
        ) {
            if ($worker['exit'] === 0) {
                $successfulWorkers++;

                continue;
            }

            if ($worker['exit'] === 2) {
                $rejectedWorkers++;

                continue;
            }

            $this->fail(
                "Unexpected worker failure.\n"
                . "Exit code: {$worker['exit']}\n"
                . "STDOUT:\n{$worker['output']}\n"
                . "STDERR:\n{$worker['error']}"
            );
        }

        /*
         * Exactly one checkout must succeed.
         */
        $this->assertSame(
            1,
            $successfulWorkers,
            'Exactly one concurrent checkout must successfully consume the coupon.'
        );

        /*
         * Exactly one checkout must be rejected.
         */
        $this->assertSame(
            1,
            $rejectedWorkers,
            'Exactly one concurrent checkout must be rejected by the coupon usage limit.'
        );

        /*
         * -------------------------------------------------------------
         * Verify coupon state.
         * -------------------------------------------------------------
         */

        $freshCoupon = Coupon::query()
            ->findOrFail($coupon->id);

        $this->assertSame(
            1,
            (int) $freshCoupon->usage_count,
            'Coupon usage_count must never exceed its global usage limit.'
        );

        $this->assertSame(
            1,
            CouponUsage::query()
                ->where(
                    'coupon_id',
                    $coupon->id
                )
                ->count()
        );

        /*
         * -------------------------------------------------------------
         * Verify orders.
         * -------------------------------------------------------------
         */

        $orders = Order::query()
            ->whereIn(
                'user_id',
                [
                    $userOne->id,
                    $userTwo->id,
                ]
            )
            ->get();

        $this->assertCount(
            1,
            $orders,
            'Exactly one order must be created when the coupon usage limit is 1.'
        );

        $order = $orders->first();

        $this->assertSame(
            $coupon->id,
            $order->coupon_id
        );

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
         * -------------------------------------------------------------
         * Verify stock.
         * -------------------------------------------------------------
         */

        $finalProduct = Product::query()
            ->findOrFail($product->id);

        $this->assertSame(
            9,
            (int) $finalProduct->stock,
            'Stock must be reduced only once.'
        );
    }

    public function test_concurrent_coupon_usage_cannot_exceed_customer_usage_limit(): void
    {
        $coupon = Coupon::query()->create([
            'code' => 'CUSTOMER1',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order' => 0,
            'usage_limit' => 10,
            'usage_count' => 0,
            'customer_usage_limit' => 1,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        /*
         * -------------------------------------------------------------
         * Create two independent orders.
         * -------------------------------------------------------------
         *
         * We intentionally test CouponService directly here.
         *
         * This avoids the user's cart becoming a shared resource
         * and ensures the test actually targets the
         * customer_usage_limit concurrency behavior.
         */

        $orderOne = $this->createCouponConcurrencyOrder(
            $user,
            'CUSTOMER-LIMIT-1'
        );

        $orderTwo = $this->createCouponConcurrencyOrder(
            $user,
            'CUSTOMER-LIMIT-2'
        );

        /*
         * -------------------------------------------------------------
         * Create worker.
         * -------------------------------------------------------------
         */

        $workerFile = base_path(
            'tests/Feature/ConcurrentCouponUsageWorker.php'
        );

        file_put_contents(
            $workerFile,
            <<<'PHP'
<?php

use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$userId = (string) $argv[1];
$couponId = (string) $argv[2];
$orderId = (string) $argv[3];

$user = User::query()
    ->findOrFail($userId);

$coupon = Coupon::query()
    ->findOrFail($couponId);

$order = Order::query()
    ->findOrFail($orderId);

$request = Request::create(
    '/checkout',
    'POST'
);

$request->setUserResolver(
    fn () => $user
);

try {
    $usage = DB::transaction(
        function () use (
            $coupon,
            $user,
            $order,
            $request
        ) {
            return app(CouponService::class)->consume(
                $coupon->code,
                $user,
                10000,
                $order,
                $request
            );
        }
    );

    echo json_encode([
        'success' => true,
        'usage_id' => $usage->id,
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
         * -------------------------------------------------------------
         * Start both workers.
         * -------------------------------------------------------------
         */

        $php = PHP_BINARY;

        $commandOne = sprintf(
            '"%s" "%s" "%s" "%s" "%s"',
            $php,
            $workerFile,
            $user->id,
            $coupon->id,
            $orderOne->id
        );

        $commandTwo = sprintf(
            '"%s" "%s" "%s" "%s" "%s"',
            $php,
            $workerFile,
            $user->id,
            $coupon->id,
            $orderTwo->id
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
         * Read worker output.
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
         * Exactly one worker must succeed.
         * -------------------------------------------------------------
         */

        $successfulWorkers = 0;
        $rejectedWorkers = 0;

        foreach (
            [
                [
                    'exit' => $exitOne,
                    'output' => $outputOne,
                    'error' => $errorOne,
                ],
                [
                    'exit' => $exitTwo,
                    'output' => $outputTwo,
                    'error' => $errorTwo,
                ],
            ] as $worker
        ) {
            if ($worker['exit'] === 0) {
                $successfulWorkers++;

                continue;
            }

            if ($worker['exit'] === 2) {
                $rejectedWorkers++;

                continue;
            }

            $this->fail(
                "Unexpected worker failure.\n"
                . "Exit code: {$worker['exit']}\n"
                . "STDOUT:\n{$worker['output']}\n"
                . "STDERR:\n{$worker['error']}"
            );
        }

        /*
         * Customer usage limit = 1.
         *
         * Therefore exactly one concurrent consumption may succeed
         * for this user.
         */
        $this->assertSame(
            1,
            $successfulWorkers,
            'Exactly one concurrent coupon consumption must succeed for the same customer.'
        );

        $this->assertSame(
            1,
            $rejectedWorkers,
            'Exactly one concurrent coupon consumption must be rejected by the customer usage limit.'
        );

        /*
         * -------------------------------------------------------------
         * Verify coupon state.
         * -------------------------------------------------------------
         */

        $freshCoupon = Coupon::query()
            ->findOrFail($coupon->id);

        $this->assertSame(
            1,
            (int) $freshCoupon->usage_count,
            'Coupon usage_count must be incremented exactly once.'
        );

        /*
         * Exactly one usage record for this customer.
         */
        $this->assertSame(
            1,
            CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $user->id)
                ->count()
        );

        /*
         * Exactly one usage record globally.
         */
        $this->assertSame(
            1,
            CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->count()
        );
    }

    private function createCouponConcurrencyOrder(
        User $user,
        string $orderNumber
    ): Order {
        return Order::query()->create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'coupon_id' => null,
            'checkout_token' => (string) Str::uuid(),
            'customer_name' => $user->name,
            'customer_phone' => '07701234567',
            'customer_email' => $user->email,
            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Test Address',
            'notes' => null,
            'payment_method' => 'cash_on_delivery',
            'subtotal' => 10000,
            'discount_amount' => 0,
            'shipping_fee' => 0,
            'delivery_fee' => 0,
            'total' => 10000,
            'status' => 'pending',
        ]);
    }
}