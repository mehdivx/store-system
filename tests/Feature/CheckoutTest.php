<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutTest extends TestCase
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
            'phone' => '+964770' . fake()->unique()->numerify('######'),
            'email_verified_at' => now(),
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

    private function createUserWithProductInCart(
        array $productAttributes = [],
        int $quantity = 1
    ): array {
        $user = $this->createUser();

        $product = $this->createProduct($productAttributes);

        $this->addToCart($user, $product, $quantity);

        return [$user, $product];
    }

    private function createCoupon(
        array $attributes = []
    ): Coupon {
        return Coupon::create(array_merge([
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order' => 0,
            'usage_limit' => 10,
            'usage_count' => 0,
            'customer_usage_limit' => 1,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_enabled' => true,
        ], $attributes));
    }

    private function addToCart(
        User $user,
        Product $product,
        int $quantity = 1
    ): void {
        $this->actingAs($user)
            ->postJson('/cart/items', [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ])
            ->assertCreated();
    }

    private function forceAddToCart(
        User $user,
        Product $product,
        int $quantity = 1
    ): void {
        $user->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    private function validCheckoutData(
        array $overrides = []
    ): array {
        return array_merge([
            'checkout_token' => (string) Str::uuid(),
            'full_name' => 'Test Customer',
            'phone' => '07701234567',
            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Test Address',
            'notes' => null,
            'payment_method' => 'cash_on_delivery',
            'coupon_code' => null,
            'terms' => '1',
        ], $overrides);
    }

    private function createCouponUsage(
        Coupon $coupon,
        User $user,
        Order $order
    ): CouponUsage {
        return CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'code_snapshot' => $coupon->code,
            'discount_type' => $coupon->type,
            'discount_value' => $coupon->value,
            'order_subtotal' => 20000,
            'discount_amount' => 2000,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'CheckoutTest',
            'used_at' => now(),
        ]);
    }

    private function createUsedCouponOrder(
        Coupon $coupon,
        User $user
    ): Order {
        return Order::create([
            'order_number' => 'TEST-' . uniqid(),
            'checkout_token' => (string) Str::uuid(),
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Test Address',
            'payment_method' => 'cash_on_delivery',
            'status' => 'processing',
            'subtotal' => 20000,
            'shipping_fee' => 3000,
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'coupon_discount' => 2000,
            'total' => 21000,
        ]);
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $response = $this->get('/checkout');

        $response->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_checkout(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)
            ->get('/checkout');

        $response->assertRedirect('/email/verify');
    }

    public function test_user_cannot_access_checkout_with_empty_cart(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->get('/checkout');

        $response->assertRedirect('/cart')
            ->assertSessionHas('error', 'السلة فارغة.');
    }

    public function test_user_can_view_checkout_with_cart_items(): void
    {
        [$user] = $this->createUserWithProductInCart(
            ['price' => 10000],
            2
        );

        $response = $this->actingAs($user)
            ->get('/checkout');

        $response->assertOk();

        $response->assertViewHas('subtotal', 20000);
        $response->assertViewHas('shippingFee', 3000);
        $response->assertViewHas('total', 23000);
        $response->assertViewHas('storeAcceptingOrders', true);
        $response->assertViewHas('checkoutToken');

        $checkoutToken = $response->viewData('checkoutToken');

        $this->assertTrue(
            Str::isUuid((string) $checkoutToken)
        );
    }

    public function test_user_can_create_order_from_cart(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'customer_name' => 'Test Customer',
            'customer_email' => $user->email,
            'customer_phone' => '07701234567',
            'province' => 'basra',
            'city' => 'Basra',
            'address' => 'Test Address',
            'payment_method' => 'cash_on_delivery',
            'status' => 'pending',
            'subtotal' => 20000,
            'shipping_fee' => 3000,
            'coupon_discount' => 0,
            'total' => 23000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 10000,
            'quantity' => 2,
            'line_total' => 20000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_checkout_uses_current_product_price(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 15000,
                'stock' => 10,
            ],
            2
        );

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'subtotal' => 30000,
            'shipping_fee' => 3000,
            'total' => 33000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'unit_price' => 15000,
            'quantity' => 2,
            'line_total' => 30000,
        ]);
    }

    public function test_checkout_decreases_stock_by_order_quantity(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            ['stock' => 7],
            4
        );

        $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData())
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);
    }

    public function test_checkout_fails_when_requested_quantity_exceeds_stock(): void
    {
        [$user, $product] = [
            $this->createUser(),
            $this->createProduct(['stock' => 3]),
        ];

        $this->forceAddToCart($user, $product, 4);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertStatus(422)
            ->assertSee(
                "الكمية المطلوبة من {$product->name} غير متوفرة."
            );

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 3,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);
    }

    public function test_checkout_fails_for_hidden_product(): void
    {
        [$user, $product] = [
            $this->createUser(),
            $this->createProduct([
                'is_visible' => false,
                'stock' => 10,
            ]),
        ];

        $this->forceAddToCart($user, $product, 1);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertStatus(422)
            ->assertSee(
                "المنتج {$product->name} غير متاح حالياً."
            );

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_checkout_fails_for_out_of_stock_product(): void
    {
        [$user, $product] = [
            $this->createUser(),
            $this->createProduct(['stock' => 0]),
        ];

        $this->forceAddToCart($user, $product, 1);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertStatus(422)
            ->assertSee(
                "المنتج {$product->name} نفد من المخزون."
            );

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 0,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_checkout_fails_when_store_is_inactive(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [],
            1
        );

        Store::query()->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertRedirect('/checkout')
            ->assertSessionHas(
                'error',
                'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
            );

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_checkout_fails_when_store_does_not_accept_orders(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [],
            1
        );

        Store::query()->update([
            'accept_orders' => false,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData());

        $response->assertRedirect('/checkout')
            ->assertSessionHas(
                'error',
                'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
            );

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_checkout_validation_rejects_invalid_payment_method(): void
    {
        [$user, $product] = $this->createUserWithProductInCart();

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'payment_method' => 'credit_card',
            ]));

        $response->assertSessionHasErrors('payment_method');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_checkout_validation_rejects_invalid_phone(): void
    {
        [$user] = $this->createUserWithProductInCart();

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'phone' => '123456789',
            ]));

        $response->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);
    }

    public function test_checkout_validation_requires_terms(): void
    {
        [$user] = $this->createUserWithProductInCart();

        $data = $this->validCheckoutData();

        unset($data['terms']);

        $response = $this->actingAs($user)
            ->post('/checkout', $data);

        $response->assertSessionHasErrors('terms');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);
    }

    public function test_checkout_preserves_customer_notes(): void
    {
        [$user] = $this->createUserWithProductInCart();

        $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'notes' => 'Please call before delivery.',
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'notes' => 'Please call before delivery.',
        ]);
    }

    public function test_checkout_applies_percentage_coupon_correctly(): void
    {
        [$user] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $coupon = $this->createCoupon([
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'SAVE10',
            ]));

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'subtotal' => 20000,
            'shipping_fee' => 3000,
            'coupon_id' => $coupon->id,
            'coupon_code' => 'SAVE10',
            'coupon_discount' => 2000,
            'total' => 21000,
        ]);

        $this->assertDatabaseHas('coupon_usages', [
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'order_subtotal' => 20000,
            'discount_amount' => 2000,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'usage_count' => 1,
        ]);
    }

    public function test_checkout_applies_fixed_coupon_correctly(): void
    {
        [$user] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $coupon = $this->createCoupon([
            'code' => 'SAVE7000',
            'type' => 'fixed',
            'value' => 7000,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'SAVE7000',
            ]));

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'subtotal' => 20000,
            'shipping_fee' => 3000,
            'coupon_id' => $coupon->id,
            'coupon_code' => 'SAVE7000',
            'coupon_discount' => 7000,
            'total' => 16000,
        ]);

        $this->assertDatabaseHas('coupon_usages', [
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'discount_type' => 'fixed',
            'discount_value' => 7000,
            'order_subtotal' => 20000,
            'discount_amount' => 7000,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'usage_count' => 1,
        ]);
    }

    public function test_checkout_rejects_invalid_coupon(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'WRONGCODE',
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_checkout_rejects_expired_coupon(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $this->createCoupon([
            'code' => 'EXPIRED',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subHour(),
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'EXPIRED',
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_checkout_rejects_disabled_coupon(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $this->createCoupon([
            'code' => 'DISABLED',
            'is_enabled' => false,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'DISABLED',
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_checkout_rejects_coupon_below_minimum_order(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $this->createCoupon([
            'code' => 'MINIMUM',
            'minimum_order' => 30000,
        ]);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => 'MINIMUM',
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_checkout_rejects_coupon_when_global_usage_limit_is_reached(): void
    {
        $userA = $this->createUser();
        $userB = $this->createUser();

        $product = $this->createProduct([
            'price' => 10000,
            'stock' => 10,
        ]);

        $coupon = $this->createCoupon([
            'code' => 'LIMITED',
            'usage_limit' => 1,
            'usage_count' => 0,
        ]);

        $usedOrder = $this->createUsedCouponOrder(
            $coupon,
            $userA
        );

        $this->createCouponUsage(
            $coupon,
            $userA,
            $usedOrder
        );

        $coupon->usage_count = 1;
        $coupon->save();

        $this->addToCart($userB, $product, 2);

        $response = $this->actingAs($userB)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => $coupon->code,
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $userB->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $userB->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'usage_count' => 1,
        ]);
    }

    public function test_checkout_rejects_coupon_when_customer_usage_limit_is_reached(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'price' => 10000,
            'stock' => 10,
        ]);

        $coupon = $this->createCoupon([
            'code' => 'ONCE',
            'customer_usage_limit' => 1,
            'usage_count' => 0,
        ]);

        $usedOrder = $this->createUsedCouponOrder(
            $coupon,
            $user
        );

        $this->createCouponUsage(
            $coupon,
            $user,
            $usedOrder
        );

        $coupon->usage_count = 1;
        $coupon->save();

        $this->addToCart($user, $product, 2);

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => $coupon->code,
            ]));

        $response->assertSessionHasErrors('coupon_code');

        $this->assertDatabaseHas('coupon_usages', [
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'order_id' => $usedOrder->id,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'usage_count' => 1,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_checkout_rolls_back_order_when_coupon_consumption_fails(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $coupon = $this->createCoupon([
            'code' => 'ROLLBACK',
            'usage_count' => 0,
        ]);

        $this->partialMock(
            CouponService::class,
            function ($mock): void {
                $mock->shouldReceive('consume')
                    ->once()
                    ->andThrow(
                        new \RuntimeException(
                            'Simulated coupon consumption failure.'
                        )
                    );
            }
        );

        $response = $this->actingAs($user)
            ->post('/checkout', $this->validCheckoutData([
                'coupon_code' => $coupon->code,
            ]));

        $response->assertRedirect()
            ->assertSessionHasErrors('order');

        $this->assertDatabaseMissing('orders', [
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseMissing('order_items', [
            'product_id' => $product->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        $this->assertDatabaseMissing('coupon_usages', [
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'usage_count' => 0,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_same_checkout_token_does_not_create_duplicate_orders(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 10000,
                'stock' => 10,
            ],
            2
        );

        $token = (string) Str::uuid();

        $data = $this->validCheckoutData([
            'checkout_token' => $token,
        ]);

        $firstResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $firstResponse->assertRedirect();

        $order = Order::query()
            ->where('checkout_token', $token)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $secondResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $secondResponse->assertRedirect(
            route('orders.success', $order)
        );

        $this->assertDatabaseCount('orders', 1);

        $this->assertDatabaseCount('order_items', 1);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_repeating_successful_checkout_with_same_token_returns_same_order(): void
    {
        [$user, $product] = $this->createUserWithProductInCart(
            [
                'price' => 12000,
                'stock' => 5,
            ],
            1
        );

        $token = (string) Str::uuid();

        $data = $this->validCheckoutData([
            'checkout_token' => $token,
        ]);

        $firstResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $firstResponse->assertRedirect();

        $firstOrder = Order::query()
            ->where('checkout_token', $token)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $firstOrderId = $firstOrder->id;

        $secondResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $secondResponse->assertRedirect(
            route('orders.success', $firstOrder)
        );

        $secondOrder = Order::query()
            ->where('checkout_token', $token)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $this->assertSame(
            $firstOrderId,
            $secondOrder->id
        );

        $this->assertSame(
            1,
            Order::query()
                ->where('checkout_token', $token)
                ->where('user_id', $user->id)
                ->count()
        );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 4,
        ]);
    }

    public function test_failed_checkout_can_be_retried_with_same_token(): void
    {
        $user = $this->createUser();

        $product = $this->createProduct([
            'price' => 10000,
            'stock' => 1,
        ]);

        $this->forceAddToCart(
            $user,
            $product,
            2
        );

        $token = (string) Str::uuid();

        $data = $this->validCheckoutData([
            'checkout_token' => $token,
        ]);

        $firstResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $firstResponse->assertStatus(422)
            ->assertSee(
                "الكمية المطلوبة من {$product->name} غير متوفرة."
            );

        $this->assertDatabaseMissing('orders', [
            'checkout_token' => $token,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 1,
        ]);

        $product->update([
            'stock' => 2,
        ]);

        $secondResponse = $this->actingAs($user)
            ->post('/checkout', $data);

        $secondResponse->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'checkout_token' => $token,
            'user_id' => $user->id,
            'subtotal' => 20000,
            'shipping_fee' => 3000,
            'total' => 23000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 0,
        ]);

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->assertDatabaseCount('orders', 1);
    }
}