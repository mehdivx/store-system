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

class StockConcurrencyTest extends TestCase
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

    public function test_concurrent_checkouts_cannot_oversell_stock(): void
    {
        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category-' . uniqid(),
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Concurrency Test Product',
            'slug' => 'concurrency-test-product-' . uniqid(),
            'sku' => 'CONC-' . strtoupper(uniqid()),
            'price' => 10000,
            'stock' => 1,
            'is_visible' => true,
            'is_featured' => false,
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
         * Create a standalone worker script.
         *
         * We intentionally use separate PHP processes so both
         * checkout transactions can actually run concurrently.
         * -------------------------------------------------------------
         */

        $workerFile = base_path(
            'tests/Feature/ConcurrentCheckoutWorker.php'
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
     * This is expected for one of the two concurrent workers
     * when only one item exists in stock.
     */
    exit(2);
}
PHP
        );

        /*
         * -------------------------------------------------------------
         * Start both workers before waiting for either one.
         * -------------------------------------------------------------
         */

        $php = PHP_BINARY;

        $commandOne = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $workerFile,
            $userOne->id
        );

        $commandTwo = sprintf(
            '"%s" "%s" "%s"',
            $php,
            $workerFile,
            $userTwo->id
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
         *
         * Success = exit code 0
         * Rejected checkout = exit code 2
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
            'Exactly one concurrent checkout must succeed.'
        );

        /*
         * Exactly one checkout must be rejected.
         */
        $this->assertSame(
            1,
            $rejectedWorkers,
            'Exactly one concurrent checkout must be rejected.'
        );

        /*
         * -------------------------------------------------------------
         * Verify final database state.
         * -------------------------------------------------------------
         */

        $finalProduct = Product::query()
            ->findOrFail($product->id);

        /*
         * Initial stock = 1.
         *
         * Exactly one successful checkout must consume it.
         */
        $this->assertSame(
            0,
            (int) $finalProduct->stock,
            'Final stock must be exactly zero.'
        );

        /*
         * Exactly one order must exist.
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
            'Exactly one concurrent checkout must create an order.'
        );

        $orderIds = $orders->pluck('id');

        /*
         * Total ordered quantity must equal available stock,
         * never exceed it.
         */
        $orderedQuantity = OrderItem::query()
            ->whereIn(
                'order_id',
                $orderIds
            )
            ->sum('quantity');

        $this->assertSame(
            1,
            (int) $orderedQuantity,
            'Total ordered quantity must never exceed available stock.'
        );

        /*
         * Exactly one order item should exist.
         */
        $this->assertSame(
            1,
            OrderItem::query()
                ->whereIn(
                    'order_id',
                    $orderIds
                )
                ->count()
        );
    }
}
