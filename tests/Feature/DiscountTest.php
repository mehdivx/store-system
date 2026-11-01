<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Discount;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscountTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private Role $customerRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::firstOrCreate([
            'slug' => 'admin',
        ], [
            'name' => 'Admin',
        ]);

        $this->customerRole = Role::firstOrCreate([
            'slug' => 'customer',
        ], [
            'name' => 'Customer',
        ]);

        Store::firstOrCreate([
            'slug' => 'test-store',
        ], [
            'name' => 'Test Store',
        ]);

        $this->attachDiscountPermissionsToAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function attachDiscountPermissionsToAdmin(): void
    {
        $permissions = [
            'discounts.view',
            'discounts.create',
            'discounts.update',
            'discounts.delete',
            'discounts.toggle',
        ];

        foreach ($permissions as $slug) {
            $permission = Permission::firstOrCreate([
                'slug' => $slug,
            ], [
                'name' => $slug,
            ]);

            $this->adminRole->permissions()->syncWithoutDetaching(
                $permission->id
            );
        }
    }

private function createAdmin(): User
{
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $user->roles()->attach(
        $this->adminRole->id
    );

    return $user;
}
 private function createCustomer(): User
{
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $user->roles()->attach(
        $this->customerRole->id
    );

    return $user;
}

    private function createProduct(
        array $attributes = []
    ): Product {
        $category = Category::create([
            'name' => 'Category ' . uniqid(),
            'slug' => 'category-' . uniqid(),
        ]);

        return Product::create(array_merge([
            'name' => 'Test Product ' . uniqid(),
            'slug' => 'test-product-' . uniqid(),
            'description' => 'Test product description.',
            'price' => 10000,
            'stock' => 10,
            'category_id' => $category->id,
            'is_visible' => true,
            'is_featured' => false,
        ], $attributes));
    }

    private function createDiscount(
        Product $product,
        array $attributes = []
    ): Discount {
        return Discount::create(array_merge([
            'product_id' => $product->id,
            'type' => 'percentage',
            'value' => 20,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ], $attributes));
    }

    private function admin(): User
    {
        return $this->createAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Access
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_access_discounts_page(): void
    {
        $response = $this->get(
            route('admin.discounts.index')
        );

        $response->assertRedirect(
            route('login')
        );
    }

    public function test_customer_cannot_access_discounts_page(): void
    {
        $customer = $this->createCustomer();

        $response = $this
            ->actingAs($customer)
            ->get(route('admin.discounts.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_discounts_page(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->get(route('admin.discounts.index'));

        $response->assertOk();

        $response->assertViewIs(
            'admin.discounts'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_create_percentage_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 20,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertCreated();

        $response->assertJson([
            'message' => 'تم إنشاء الخصم بنجاح.',
        ]);

        $this->assertDatabaseHas('discounts', [
            'product_id' => $product->id,
            'type' => 'percentage',
            'value' => 20,
            'is_enabled' => true,
        ]);
    }

    public function test_admin_can_create_fixed_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'fixed',
                    'value' => 2000,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertCreated();

        $this->assertDatabaseHas('discounts', [
            'product_id' => $product->id,
            'type' => 'fixed',
            'value' => 2000,
            'is_enabled' => true,
        ]);
    }

    public function test_percentage_discount_cannot_exceed_100(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 101,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'value',
        ]);

        $this->assertDatabaseCount(
            'discounts',
            0
        );
    }

    public function test_fixed_discount_must_be_less_than_product_price(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'fixed',
                    'value' => 10000,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'value',
        ]);

        $this->assertDatabaseCount(
            'discounts',
            0
        );
    }

    public function test_fixed_discount_cannot_exceed_product_price(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'fixed',
                    'value' => 15000,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'value',
        ]);
    }

    public function test_discount_end_date_cannot_be_before_start_date(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 20,
                    'start_date' => now()
                        ->addDays(5)
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(2)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'end_date',
        ]);
    }

    public function test_discount_requires_valid_type(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'invalid',
                    'value' => 20,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'type',
        ]);
    }

    public function test_discount_requires_existing_product(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => '01INVALIDPRODUCTID',
                    'type' => 'percentage',
                    'value' => 20,
                    'start_date' => now()->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(7)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'product_id',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Overlap
    |--------------------------------------------------------------------------
    */

    public function test_overlapping_enabled_discount_is_rejected(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $this->createDiscount($product, [
            'starts_at' => now()->startOfDay(),
            'ends_at' => now()->addDays(7)->endOfDay(),
            'is_enabled' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 30,
                    'start_date' => now()
                        ->addDays(2)
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(5)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'start_date',
        ]);

        $this->assertDatabaseCount(
            'discounts',
            1
        );
    }

    public function test_non_overlapping_discount_is_allowed(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $this->createDiscount($product, [
            'starts_at' => now()->startOfDay(),
            'ends_at' => now()->addDays(2)->endOfDay(),
            'is_enabled' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 30,
                    'start_date' => now()
                        ->addDays(3)
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(5)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertCreated();

        $this->assertDatabaseCount(
            'discounts',
            2
        );
    }

    public function test_disabled_overlapping_discount_does_not_block_new_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $this->createDiscount($product, [
            'starts_at' => now()->startOfDay(),
            'ends_at' => now()->addDays(7)->endOfDay(),
            'is_enabled' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->postJson(
                route('admin.discounts.store'),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 30,
                    'start_date' => now()
                        ->addDays(2)
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(5)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertCreated();

        $this->assertDatabaseCount(
            'discounts',
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_update_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $discount = $this->createDiscount($product);

        $response = $this
            ->actingAs($admin)
            ->putJson(
                route(
                    'admin.discounts.update',
                    $discount
                ),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 40,
                    'start_date' => now()
                        ->addDay()
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(10)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertOk();

        $response->assertJson([
            'message' => 'تم تعديل الخصم بنجاح.',
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discount->id,
            'product_id' => $product->id,
            'type' => 'percentage',
            'value' => 40,
        ]);
    }

    public function test_admin_can_move_discount_to_another_product(): void
    {
        $admin = $this->admin();

        $productOne = $this->createProduct([
            'price' => 10000,
        ]);

        $productTwo = $this->createProduct([
            'price' => 20000,
        ]);

        $discount = $this->createDiscount(
            $productOne,
            [
                'value' => 20,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->putJson(
                route(
                    'admin.discounts.update',
                    $discount
                ),
                [
                    'product_id' => $productTwo->id,
                    'type' => 'fixed',
                    'value' => 5000,
                    'start_date' => now()
                        ->addDay()
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(5)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertOk();

        $this->assertDatabaseHas('discounts', [
            'id' => $discount->id,
            'product_id' => $productTwo->id,
            'type' => 'fixed',
            'value' => 5000,
        ]);
    }

    public function test_update_rejects_overlap_with_another_enabled_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $discountOne = $this->createDiscount($product, [
            'starts_at' => now()->startOfDay(),
            'ends_at' => now()->addDays(3)->endOfDay(),
            'value' => 20,
        ]);

        $discountTwo = $this->createDiscount($product, [
            'starts_at' => now()->addDays(5)->startOfDay(),
            'ends_at' => now()->addDays(8)->endOfDay(),
            'value' => 30,
        ]);

        $response = $this
            ->actingAs($admin)
            ->putJson(
                route(
                    'admin.discounts.update',
                    $discountTwo
                ),
                [
                    'product_id' => $product->id,
                    'type' => 'percentage',
                    'value' => 40,
                    'start_date' => now()
                        ->addDay()
                        ->format('Y-m-d'),
                    'end_date' => now()
                        ->addDays(6)
                        ->format('Y-m-d'),
                ]
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'start_date',
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discountOne->id,
            'value' => 20,
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discountTwo->id,
            'value' => 30,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_disable_enabled_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'is_enabled' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.discounts.toggle',
                    $discount
                )
            );

        $response->assertOk();

        $response->assertJson([
            'message' => 'تم إيقاف الخصم.',
            'is_enabled' => false,
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discount->id,
            'is_enabled' => false,
        ]);
    }

    public function test_admin_can_enable_disabled_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'is_enabled' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.discounts.toggle',
                    $discount
                )
            );

        $response->assertOk();

        $response->assertJson([
            'message' => 'تم تشغيل الخصم.',
            'is_enabled' => true,
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discount->id,
            'is_enabled' => true,
        ]);
    }

    public function test_expired_discount_cannot_be_enabled(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'is_enabled' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.discounts.toggle',
                    $discount
                )
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'discount',
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $discount->id,
            'is_enabled' => false,
        ]);
    }

public function test_expired_enabled_discount_can_be_disabled(): void
{
    $admin = $this->admin();

    $product = $this->createProduct();

    $discount = $this->createDiscount($product, [
        'starts_at' => now()->subDays(10),
        'ends_at' => now()->subDay(),
        'is_enabled' => true,
    ]);

    $response = $this
        ->actingAs($admin)
        ->patchJson(
            route('admin.discounts.toggle', $discount)
        );

    $response
        ->assertOk()
        ->assertJson([
            'is_enabled' => false,
        ]);

    $this->assertDatabaseHas('discounts', [
        'id' => $discount->id,
        'is_enabled' => false,
    ]);
}
    public function test_disabled_discount_cannot_be_enabled_when_another_enabled_discount_overlaps(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $this->createDiscount($product, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(5),
            'is_enabled' => true,
        ]);

        $disabledDiscount = $this->createDiscount($product, [
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDays(7),
            'is_enabled' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.discounts.toggle',
                    $disabledDiscount
                )
            );

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'start_date',
        ]);

        $this->assertDatabaseHas('discounts', [
            'id' => $disabledDiscount->id,
            'is_enabled' => false,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_delete_discount(): void
    {
        $admin = $this->admin();

        $product = $this->createProduct();

        $discount = $this->createDiscount($product);

        $response = $this
            ->actingAs($admin)
            ->deleteJson(
                route(
                    'admin.discounts.destroy',
                    $discount
                )
            );

        $response->assertOk();

        $response->assertJson([
            'message' => 'تم حذف الخصم بنجاح.',
            'id' => $discount->id,
        ]);

        $this->assertDatabaseMissing('discounts', [
            'id' => $discount->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Model behavior
    |--------------------------------------------------------------------------
    */

    public function test_percentage_discounted_price_is_calculated_correctly(): void
    {
        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $discount = $this->createDiscount($product, [
            'type' => 'percentage',
            'value' => 20,
        ]);

        $this->assertSame(
            8000,
            $discount->discountedPrice()
        );
    }

    public function test_fixed_discounted_price_is_calculated_correctly(): void
    {
        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $discount = $this->createDiscount($product, [
            'type' => 'fixed',
            'value' => 2500,
        ]);

        $this->assertSame(
            7500,
            $discount->discountedPrice()
        );
    }

    public function test_discounted_price_cannot_be_negative(): void
    {
        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $discount = $this->createDiscount($product, [
            'type' => 'fixed',
            'value' => 9000,
        ]);

        $this->assertSame(
            1000,
            $discount->discountedPrice()
        );
    }

    public function test_currently_active_scope_returns_only_current_enabled_discount(): void
    {
        $product = $this->createProduct();

        $active = $this->createDiscount($product, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ]);

        $this->createDiscount($product, [
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(2),
            'is_enabled' => true,
        ]);

        $this->createDiscount($product, [
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(5),
            'is_enabled' => true,
        ]);

        $this->createDiscount($product, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => false,
        ]);

        $results = Discount::query()
            ->currentlyActive()
            ->get();

        $this->assertCount(
            1,
            $results
        );

        $this->assertTrue(
            $results->first()->is($active)
        );
    }

    public function test_discount_status_is_active(): void
    {
        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ]);

        $this->assertSame(
            'active',
            $discount->status
        );

        $this->assertTrue(
            $discount->isCurrentlyActive()
        );
    }

    public function test_discount_status_is_scheduled(): void
    {
        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDays(5),
            'is_enabled' => true,
        ]);

        $this->assertSame(
            'scheduled',
            $discount->status
        );

        $this->assertFalse(
            $discount->isCurrentlyActive()
        );
    }

    public function test_discount_status_is_expired(): void
    {
        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDay(),
            'is_enabled' => true,
        ]);

        $this->assertSame(
            'expired',
            $discount->status
        );

        $this->assertFalse(
            $discount->isCurrentlyActive()
        );
    }

    public function test_disabled_discount_status_is_disabled(): void
    {
        $product = $this->createProduct();

        $discount = $this->createDiscount($product, [
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => false,
        ]);

        $this->assertSame(
            'disabled',
            $discount->status
        );

        $this->assertFalse(
            $discount->isCurrentlyActive()
        );
    }
}