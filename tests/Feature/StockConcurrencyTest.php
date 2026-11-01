<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Tests\TestCase;
use RuntimeException;

class StockConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    private const TEST_DATABASE = 'store_system_testing';

    /**
     * Verify the configured database BEFORE DatabaseMigrations runs.
     * This prevents this test from migrating the wrong database.
     */
    // public static function setUpBeforeClass(): void
    // {
    //     parent::setUpBeforeClass();

    //     $app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

    //     $app->make(
    //         \Illuminate\Contracts\Console\Kernel::class
    //     )->bootstrap();

    //     $database = $app['config']->get(
    //         'database.connections.mysql.database'
    //     );

    //     if ($database !== self::TEST_DATABASE) {
    //         throw new RuntimeException(
    //             'Unsafe test database. Expected "'
    //             . self::TEST_DATABASE
    //             . '", but Laravel is configured to use "'
    //             . (string) $database
    //             . '". Check phpunit.xml before running this test.'
    //         );
    //     }
    // }

    protected function setUp(): void
    {
        parent::setUp();

        $actualDatabase = DB::connection()->getDatabaseName();

        $this->assertSame(
            self::TEST_DATABASE,
            $actualDatabase,
            'PHPUnit must use the dedicated testing database.'
        );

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
            'reserved_stock' => 0,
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

        $workerFile = base_path(
            'tests/Feature/ConcurrentCheckoutWorker.php'
        );

        $workerCode = <<<'PHP'
<?php

use App\Http\Controllers\CheckoutController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';

$app->make(
    \Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

try {
    $database = DB::connection()->getDatabaseName();

    if ($database !== 'store_system_testing') {
        fwrite(
            STDERR,
            'Unsafe worker database: ' . $database
        );

        exit(3);
    }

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
            'address' => 'Test Address',
            'notes' => null,
            'payment_method' => 'cash_on_delivery',
            'coupon_code' => null,
            'terms' => '1',
        ]
    );

    $request->setUserResolver(fn () => $user);

    try {
        $response = app(CheckoutController::class)->store(
            $request,
            app(\App\Services\CartPricingService::class)
        );

        echo json_encode([
            'success' => true,
            'status' => $response->getStatusCode(),
            'database' => $database,
        ], JSON_THROW_ON_ERROR);

        exit(0);

    } catch (Throwable $e) {
        $message = $e->getMessage();

       $expectedStockRejection =
    $e instanceof HttpExceptionInterface
    && str_contains($message, 'غير متوفرة')
    && preg_match(
        '/المتاح.*:\s*0/u',
        $message
    ) === 1;

        echo json_encode([
            'success' => false,
            'exception' => get_class($e),
            'message' => $message,
            'database' => $database,
        ], JSON_THROW_ON_ERROR);

        // Exit 2 is reserved ONLY for the expected stock rejection.
        // Every unexpected exception must fail the test.
        exit($expectedStockRejection ? 2 : 3);
    }

} catch (Throwable $e) {
    fwrite(
        STDERR,
        get_class($e) . ': ' . $e->getMessage()
    );

    exit(3);
}
PHP;

        if (file_put_contents($workerFile, $workerCode) === false) {
            $this->fail('Could not create the checkout worker script.');
        }

        /*
         * Explicitly pass the testing database configuration to both
         * independent PHP processes. Preserve inherited credentials.
         */
        $workerEnvironment = getenv();

        if (! is_array($workerEnvironment)) {
            $workerEnvironment = [];
        }

        $workerEnvironment = array_merge(
            $workerEnvironment,
            [
                'APP_ENV' => 'testing',
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => (string) config('database.connections.mysql.host'),
                'DB_PORT' => (string) config('database.connections.mysql.port'),
                'DB_DATABASE' => self::TEST_DATABASE,
            ]
        );

        $processOne = null;
        $processTwo = null;
        $pipesOne = [];
        $pipesTwo = [];

        try {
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

            $descriptors = [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ];

            // Start both workers before waiting for either one.
            $processOne = proc_open(
                $commandOne,
                $descriptors,
                $pipesOne,
                base_path(),
                $workerEnvironment
            );

            $this->assertIsResource(
                $processOne,
                'Could not start worker one.'
            );

            $processTwo = proc_open(
                $commandTwo,
                $descriptors,
                $pipesTwo,
                base_path(),
                $workerEnvironment
            );

            $this->assertIsResource(
                $processTwo,
                'Could not start worker two.'
            );

            fclose($pipesOne[0]);
            fclose($pipesTwo[0]);

            $outputOne = stream_get_contents($pipesOne[1]);
            $errorOne = stream_get_contents($pipesOne[2]);

            $outputTwo = stream_get_contents($pipesTwo[1]);
            $errorTwo = stream_get_contents($pipesTwo[2]);

            fclose($pipesOne[1]);
            fclose($pipesOne[2]);
            fclose($pipesTwo[1]);
            fclose($pipesTwo[2]);

            $exitOne = proc_close($processOne);
            $processOne = null;

            $exitTwo = proc_close($processTwo);
            $processTwo = null;

        } finally {
            foreach ([$pipesOne, $pipesTwo] as $pipes) {
                foreach ($pipes as $pipe) {
                    if (is_resource($pipe)) {
                        fclose($pipe);
                    }
                }
            }

            foreach ([$processOne, $processTwo] as $process) {
                if (is_resource($process)) {
                    proc_terminate($process);
                    proc_close($process);
                }
            }

            if (is_file($workerFile)) {
                @unlink($workerFile);
            }
        }

        /*
         * Parse and validate each worker result.
         */
        $results = [
            [
                'name' => 'Worker 1',
                'exit' => $exitOne,
                'output' => $outputOne,
                'error' => $errorOne,
            ],
            [
                'name' => 'Worker 2',
                'exit' => $exitTwo,
                'output' => $outputTwo,
                'error' => $errorTwo,
            ],
        ];

        $successfulWorkers = 0;
        $rejectedWorkers = 0;

        foreach ($results as $worker) {
            $this->assertSame(
                '',
                trim($worker['error']),
                $worker['name'] . ' wrote to STDERR: '
                    . $worker['error']
            );

      $rawOutput = trim(
    $worker['output'],
    "\xEF\xBB\xBF \t\n\r\0\x0B"
);

try {
    $data = json_decode(
        $rawOutput,
        true,
        512,
        JSON_THROW_ON_ERROR
    );
} catch (\JsonException $e) {
    $this->fail(
        $worker['name']
        . ' JSON parsing failed: ' . $e->getMessage()
        . "\nRaw output (escaped): "
        . json_encode($worker['output'])
        . "\nOutput length: "
        . strlen($worker['output'])
    );
}

            $this->assertSame(
                self::TEST_DATABASE,
                $data['database'] ?? null,
                $worker['name'] . ' used the wrong database.'
            );

            if ($worker['exit'] === 0) {
                $this->assertTrue(
                    $data['success'] ?? false,
                    $worker['name'] . ' exited successfully but reported failure.'
                );

                $this->assertSame(
                    302,
                    $data['status'] ?? null,
                    $worker['name'] . ' returned an unexpected HTTP status.'
                );

                $successfulWorkers++;

                continue;
            }

            if ($worker['exit'] === 2) {
                $this->assertFalse(
                    $data['success'] ?? true,
                    $worker['name'] . ' reported an invalid rejection.'
                );

                $this->assertSame(
                    HttpExceptionInterface::class,
                    is_a(
                        $data['exception'] ?? '',
                        HttpExceptionInterface::class,
                        true
                    ) ? HttpExceptionInterface::class : null,
                    $worker['name'] . ' was not rejected by the expected HTTP exception.'
                );

                $this->assertStringContainsString(
                    'غير متوفرة',
                    $data['message'] ?? '',
                    $worker['name'] . ' was rejected for the wrong reason.'
                );

                $this->assertSame(
                    1,
                    preg_match(
                        '/المتاح.*:\s*0/u',
                        $data['message'] ?? ''
                    ),
                    $worker['name'] . ' did not report zero available stock.'
                );

                $rejectedWorkers++;

                continue;
            }

            $this->fail(
                $worker['name']
                . ' failed unexpectedly. Exit code: '
                . $worker['exit']
                . '. Output: '
                . $worker['output']
                . '. STDERR: '
                . $worker['error']
            );
        }

        $this->assertSame(
            1,
            $successfulWorkers,
            'Exactly one concurrent checkout must succeed.'
        );

        $this->assertSame(
            1,
            $rejectedWorkers,
            'Exactly one checkout must be rejected due to insufficient stock.'
        );

        /*
         * Verify the actual final database state.
         */
        $finalProduct = Product::query()->findOrFail($product->id);

        $this->assertSame(
            1,
            (int) $finalProduct->stock,
            'Physical stock must remain unchanged at checkout.'
        );

        $this->assertSame(
            1,
            (int) $finalProduct->reserved_stock,
            'Exactly one unit must be reserved.'
        );

        $orders = Order::query()
            ->whereIn('user_id', [$userOne->id, $userTwo->id])
            ->get();

        $this->assertCount(
            1,
            $orders,
            'Exactly one concurrent checkout must create an order.'
        );

        $orderIds = $orders->pluck('id');

        $this->assertSame(
            1,
            (int) OrderItem::query()
                ->whereIn('order_id', $orderIds)
                ->sum('quantity'),
            'The total ordered quantity must not exceed available stock.'
        );

        $this->assertSame(
            1,
            OrderItem::query()
                ->whereIn('order_id', $orderIds)
                ->count(),
            'Exactly one order item should exist.'
        );
    }
}
