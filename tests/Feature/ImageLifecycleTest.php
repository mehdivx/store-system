<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Store $store;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin']
        );

        Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'currency' => 'IQD',
            'delivery_fee' => 0,
            'minimum_order' => 0,
            'accept_orders' => true,
            'is_active' => true,
        ]);

        $this->store = Store::firstOrFail();

        foreach ([
            'products.create',
            'products.update',
            'products.delete',
        ] as $slug) {
            $permission = Permission::firstOrCreate(
                ['slug' => $slug],
                ['name' => $slug]
            );

            $this->adminRole->permissions()
                ->syncWithoutDetaching([$permission->id]);
        }
    }

private function admin(): User
{
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $user->roles()->attach($this->adminRole->id);

    return $user;
}

    private function category(): Category
    {
        return Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_visible' => true,
        ]);
    }

    private function productPayload(Category $category): array
    {
        return [
            'category_id' => $category->id,
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 10000,
            'stock' => 5,
            'is_visible' => true,
            'is_featured' => false,
        ];
    }

    public function test_product_creation_stores_uploaded_image(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            array_merge(
                $this->productPayload($category),
                [
                    'image' => UploadedFile::fake()
                        ->image('product.jpg'),
                ]
            )
        );

        $response->assertCreated();

        $product = Product::firstOrFail();

        $this->assertNotNull($product->image_path);

        Storage::disk('public')
            ->assertExists($product->image_path);
    }

    public function test_replacing_product_image_deletes_old_image(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $oldPath = UploadedFile::fake()
            ->image('old.jpg')
            ->store('products', 'public');

        $product = Product::create(array_merge(
            $this->productPayload($category),
            [
                'slug' => 'existing-product',
                'image_path' => $oldPath,
            ]
        ));

        $response = $this->actingAs($admin)->put(
            route('admin.products.update', $product),
            array_merge(
                $this->productPayload($category),
                [
                    'image' => UploadedFile::fake()
                        ->image('new.jpg'),
                ]
            )
        );

        $response->assertOk();

        $product->refresh();

        $this->assertNotNull($product->image_path);
        $this->assertNotSame($oldPath, $product->image_path);

        Storage::disk('public')->assertMissing($oldPath);

        Storage::disk('public')
            ->assertExists($product->image_path);
    }

    public function test_deleting_product_deletes_its_image(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $imagePath = UploadedFile::fake()
            ->image('product.jpg')
            ->store('products', 'public');

        $product = Product::create(array_merge(
            $this->productPayload($category),
            [
                'slug' => 'product-to-delete',
                'image_path' => $imagePath,
            ]
        ));

        $response = $this->actingAs($admin)->delete(
            route('admin.products.destroy', $product)
        );

        $response->assertOk();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);

        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_updating_store_settings_replaces_logo(): void
    {
        $admin = $this->admin();

        $oldPath = UploadedFile::fake()
            ->image('old-logo.jpg')
            ->store('logos', 'public');

        $this->store->update([
            'logo_path' => $oldPath,
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.store-settings.update'),
            [
                'name' => 'Updated Store',
                'site_name' => 'Updated Site',
                'currency' => 'IQD',
                'delivery_fee' => 3000,
                'minimum_order' => 5000,
                'accept_orders' => true,
                'is_active' => true,
                'logo' => UploadedFile::fake()
                    ->image('new-logo.jpg'),
            ]
        );

        $response->assertOk();

        $this->store->refresh();

        $this->assertNotNull($this->store->logo_path);
        $this->assertNotSame($oldPath, $this->store->logo_path);

        Storage::disk('public')->assertMissing($oldPath);

        Storage::disk('public')
            ->assertExists($this->store->logo_path);
    }

    public function test_failed_old_logo_deletion_is_logged(): void
    {
        $admin = $this->admin();

        $oldPath = UploadedFile::fake()
            ->image('old-logo.jpg')
            ->store('logos', 'public');

        $this->store->update([
            'logo_path' => $oldPath,
        ]);

        $disk = \Mockery::mock(
            Storage::disk('public')
        )->makePartial();

        $disk->shouldReceive('delete')
            ->once()
            ->with($oldPath)
            ->andReturn(false);

        Storage::shouldReceive('disk')
            ->with('public')
            ->andReturn($disk);

        Log::shouldReceive('warning')
            ->once()
            ->with(
                'Failed to delete old store logo.',
                \Mockery::on(
                    function (array $context) use ($oldPath): bool {
                        return ($context['old_logo'] ?? null)
                            === $oldPath;
                    }
                )
            );

        $response = $this->actingAs($admin)->put(
            route('admin.store-settings.update'),
            [
                'name' => 'Updated Store',
                'site_name' => 'Updated Site',
                'currency' => 'IQD',
                'delivery_fee' => 3000,
                'minimum_order' => 5000,
                'accept_orders' => true,
                'is_active' => true,
                'logo' => UploadedFile::fake()
                    ->image('new-logo.jpg'),
            ]
        );

        $response->assertOk();

        $this->store->refresh();

        $this->assertNotSame($oldPath, $this->store->logo_path);

        Storage::disk('public')->assertExists($oldPath);

        Storage::disk('public')
            ->assertExists($this->store->logo_path);
    }

    public function test_failed_store_settings_update_logs_new_logo_cleanup_failure(): void
    {
        $admin = $this->admin();

        $disk = \Mockery::mock(
            Storage::disk('public')
        )->makePartial();

        $disk->shouldReceive('delete')
            ->once()
            ->with(\Mockery::type('string'))
            ->andReturn(false);

        Storage::shouldReceive('disk')
            ->with('public')
            ->andReturn($disk);

        DB::shouldReceive('transaction')
            ->once()
            ->andThrow(
                new \RuntimeException(
                    'Simulated database failure.'
                )
            );

        Log::shouldReceive('error')
            ->once()
            ->with(
                'Failed to clean up new store logo after update failure.',
                \Mockery::on(
                    function (array $context): bool {
                        return ! empty($context['new_logo']);
                    }
                )
            );

        Log::shouldReceive('error')
            ->once()
            ->with(
                'Store settings update failed.',
                \Mockery::type('array')
            );

        $response = $this->actingAs($admin)->put(
            route('admin.store-settings.update'),
            [
                'name' => 'Updated Store',
                'site_name' => 'Updated Site',
                'currency' => 'IQD',
                'delivery_fee' => 3000,
                'minimum_order' => 5000,
                'accept_orders' => true,
                'is_active' => true,
                'logo' => UploadedFile::fake()
                    ->image('new-logo.jpg'),
            ]
        );

        $response->assertStatus(500);
    }

    public function test_product_creation_rejects_non_image_upload(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)
            ->withHeader('Accept', 'application/json')
            ->post(
                route('admin.products.store'),
                array_merge(
                    $this->productPayload($category),
                    [
                        'image' => UploadedFile::fake()->create(
                            'malicious.php',
                            10,
                            'application/x-php'
                        ),
                    ]
                )
            );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->assertDatabaseMissing('products', [
            'name' => 'Test Product',
        ]);
    }

    public function test_store_settings_rejects_non_image_logo_upload(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->withHeader('Accept', 'application/json')
            ->put(
                route('admin.store-settings.update'),
                [
                    'name' => 'Updated Store',
                    'site_name' => 'Updated Site',
                    'currency' => 'IQD',
                    'delivery_fee' => 3000,
                    'minimum_order' => 5000,
                    'accept_orders' => true,
                    'is_active' => true,
                    'logo' => UploadedFile::fake()->create(
                        'malicious.php',
                        10,
                        'application/x-php'
                    ),
                ]
            );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('logo');

        $this->assertSame(
            'Test Store',
            $this->store->fresh()->name
        );
    }
}