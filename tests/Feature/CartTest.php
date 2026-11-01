<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'currency' => 'IQD',
            'delivery_fee' => 3000,
            'is_active' => true,
            'accept_orders' => true,
        ]);
    }

    private function createUser(): User
    {
        return User::factory()->create([
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);
    }

    private function createProduct(array $attributes = []): Product
    {
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category-' . uniqid(),
        ]);

        return Product::create(array_merge([
            'name' => 'Test Product',
            'slug' => 'test-product-' . uniqid(),
            'description' => 'Test product',
            'price' => 10000,
            'stock' => 10,
            'category_id' => $category->id,
            'is_visible' => true,
            'is_featured' => false,
        ], $attributes));
    }

    public function test_guest_cannot_add_product_to_cart(): void
    {
        $product = $this->createProduct();

        $response = $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertUnauthorized();
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct();

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertCreated()
            ->assertJsonPath('cart_item.product_id', $product->id)
            ->assertJsonPath('cart_item.quantity', 2)
            ->assertJsonPath('cart_count', 2);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_adding_same_product_increases_existing_quantity(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 10,
        ]);

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response->assertCreated()
            ->assertJsonPath('cart_item.quantity', 5)
            ->assertJsonPath('cart_count', 5);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
    }

    public function test_user_cannot_add_quantity_greater_than_stock(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 3,
        ]);

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.'
            );

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_existing_cart_quantity_cannot_be_increased_beyond_stock(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 5,
        ]);

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ])->assertCreated();

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.'
            );

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
    }

    public function test_user_cannot_add_hidden_product_to_cart(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'is_visible' => false,
        ]);

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_user_cannot_add_out_of_stock_product_to_cart(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 0,
        ]);

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'المنتج غير متوفر حالياً.'
            );

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_user_can_update_cart_quantity(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 10,
        ]);

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $cartItem = $user->cartItems()
            ->where('product_id', $product->id)
            ->firstOrFail();

        $response = $this->actingAs($user)->patchJson(
            "/cart/items/{$cartItem->id}",
            [
                'quantity' => 5,
            ]
        );

        $response->assertOk()
            ->assertJson([
                'message' => 'تم تحديث الكمية.',
            ]);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
    }

    public function test_user_cannot_update_cart_quantity_beyond_stock(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'stock' => 3,
        ]);

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $cartItem = $user->cartItems()
            ->where('product_id', $product->id)
            ->firstOrFail();

        $response = $this->actingAs($user)->patchJson(
            "/cart/items/{$cartItem->id}",
            [
                'quantity' => 4,
            ]
        );

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.'
            );

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 2,
        ]);
    }

    public function test_user_can_remove_cart_item(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct();

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $cartItem = $user->cartItems()
            ->where('product_id', $product->id)
            ->firstOrFail();

        $response = $this->actingAs($user)->deleteJson(
            "/cart/items/{$cartItem->id}"
        );

        $response->assertOk()
            ->assertJson([
                'message' => 'تمت إزالة المنتج من السلة.',
            ]);

        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_user_can_clear_cart(): void
    {
        $user = $this->createUser();

        $productA = $this->createProduct();
        $productB = $this->createProduct();

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $productA->id,
            'quantity' => 2,
        ])->assertCreated();

        $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $productB->id,
            'quantity' => 3,
        ])->assertCreated();

        $this->assertDatabaseCount('cart_items', 2);

        $response = $this->actingAs($user)->deleteJson('/cart');

        $response->assertOk()
            ->assertJson([
                'message' => 'تم تفريغ السلة.',
            ]);

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
        ]);
    }

    public function test_users_cannot_access_each_others_cart_items(): void
    {
        $userA = $this->createUser();
        $userB = $this->createUser();

        $product = $this->createProduct();

        $this->actingAs($userA)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $cartItem = $userA->cartItems()
            ->where('product_id', $product->id)
            ->firstOrFail();

        $response = $this->actingAs($userB)->patchJson(
            "/cart/items/{$cartItem->id}",
            [
                'quantity' => 5,
            ]
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'user_id' => $userA->id,
            'quantity' => 2,
        ]);
    }

    public function test_user_cannot_remove_another_users_cart_item(): void
    {
        $userA = $this->createUser();
        $userB = $this->createUser();

        $product = $this->createProduct();

        $this->actingAs($userA)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $cartItem = $userA->cartItems()
            ->where('product_id', $product->id)
            ->firstOrFail();

        $response = $this->actingAs($userB)->deleteJson(
            "/cart/items/{$cartItem->id}"
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'user_id' => $userA->id,
            'quantity' => 2,
        ]);
    }

    public function test_user_can_only_see_their_own_cart(): void
    {
        $userA = $this->createUser();
        $userB = $this->createUser();

        $productA = $this->createProduct([
            'name' => 'Product A',
        ]);

        $productB = $this->createProduct([
            'name' => 'Product B',
        ]);

        $this->actingAs($userA)->postJson('/cart/items', [
            'product_id' => $productA->id,
            'quantity' => 2,
        ])->assertCreated();

        $this->actingAs($userB)->postJson('/cart/items', [
            'product_id' => $productB->id,
            'quantity' => 3,
        ])->assertCreated();

        $response = $this->actingAs($userA)->get('/cart');

        $response->assertOk()
            ->assertSee('Product A')
            ->assertDontSee('Product B');
    }

    public function test_user_cannot_add_to_cart_when_store_is_inactive(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct();

        Store::query()->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
            );

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_user_cannot_add_to_cart_when_store_does_not_accept_orders(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct();

        Store::query()->update([
            'accept_orders' => false,
        ]);

        $response = $this->actingAs($user)->postJson('/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
            );

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }
}