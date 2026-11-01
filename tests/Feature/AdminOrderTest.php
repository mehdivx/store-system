<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create([
            'name' => 'Customer',
            'slug' => 'customer',
            'description' => 'Customer role',
        ]);

        Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Admin role',
        ]);

        Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'currency' => 'IQD',
            'delivery_fee' => 3000,
            'is_active' => true,
            'accept_orders' => true,
        ]);
    }

private function createAdmin(): User
{
    $admin = User::factory()->create([
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $admin->roles()->attach(
        Role::where('slug', 'admin')->firstOrFail()->id
    );

    return $admin;
}

private function createCustomer(): User
{
    $customer = User::factory()->create([
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $customer->roles()->attach(
        Role::where('slug', 'customer')->firstOrFail()->id
    );

    return $customer;
}

    private function createProduct(
        array $attributes = []
    ): Product {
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

    private function createOrder(
        array $attributes = []
    ): Order {
        $customer = $attributes['user_id'] ?? User::factory()->create();

        if ($customer instanceof User) {
            $customerId = $customer->id;
        } else {
            $customerId = $customer;
        }

        return Order::create(array_merge([
            'order_number' =>
                'ST-' .
                now()->format('Ymd') .
                '-' .
                strtoupper(Str::random(8)),

            'checkout_token' =>
                (string) Str::uuid(),

            'user_id' =>
                $customerId,

            'customer_name' =>
                'Test Customer',

            'customer_email' =>
                'customer@example.com',

            'customer_phone' =>
                '07701234567',

            'province' =>
                'basra',

            'city' =>
                'Basra',

            'address' =>
                'Test Address',

            'notes' =>
                null,

            'payment_method' =>
                'cash_on_delivery',

            'status' =>
                'pending',

            'subtotal' =>
                10000,

            'shipping_fee' =>
                3000,

            'total' =>
                13000,

            'coupon_id' =>
                null,

            'coupon_code' =>
                null,

            'coupon_discount' =>
                0,
        ], $attributes));
    }

    private function addOrderItem(
        Order $order,
        Product $product,
        int $quantity = 1,
        ?int $unitPrice = null
    ): OrderItem {
        $unitPrice ??= (int) $product->price;

        return $order->items()->create([
            'product_id' =>
                $product->id,

            'product_name' =>
                $product->name,

            'product_sku' =>
                $product->sku,

            'product_image' =>
                $product->image_path,

            'unit_price' =>
                $unitPrice,

            'quantity' =>
                $quantity,

            'line_total' =>
                $unitPrice * $quantity,
        ]);
    }

    private function createCoupon(
        array $attributes = []
    ): Coupon {
        $couponAttributes = array_merge([
            'code' =>
                'TEST' . strtoupper(Str::random(5)),

            'type' =>
                'percentage',

            'value' =>
                10,

            'minimum_order' =>
                0,

            'usage_limit' =>
                100,

            'usage_count' =>
                1,

            'customer_usage_limit' =>
                1,

            'starts_at' =>
                now()->subDay(),

            'ends_at' =>
                now()->addDay(),

            'is_enabled' =>
                true,
        ], $attributes);

        $usageCount = (int) $couponAttributes['usage_count'];

        unset($couponAttributes['usage_count']);

        $coupon = Coupon::create(
            $couponAttributes
        );

        $coupon->forceFill([
            'usage_count' =>
                $usageCount,
        ])->save();

        return $coupon->refresh();
    }

    public function test_guest_cannot_access_admin_orders(): void
    {
        $response = $this->get(
            route('admin.orders.index')
        );

        $response->assertRedirect();
    }

    public function test_customer_cannot_access_admin_orders(): void
    {
        $customer = $this->createCustomer();

        $response = $this
            ->actingAs($customer)
            ->get(route('admin.orders.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_orders_page(): void
    {
        $admin = $this->createAdmin();

        $response = $this
            ->actingAs($admin)
            ->get(route('admin.orders.index'));

        $response->assertOk();
    }

    public function test_admin_can_get_orders_as_json(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder();

        $response = $this
            ->actingAs($admin)
            ->getJson(
                route('admin.orders.index')
            );

        $response->assertOk()
            ->assertJsonPath(
                'success',
                true
            )
            ->assertJsonPath(
                'stats.total',
                1
            )
            ->assertJsonPath(
                'orders.data.0.id',
                $order->id
            )
            ->assertJsonPath(
                'orders.data.0.order_number',
                $order->order_number
            )
            ->assertJsonPath(
                'orders.data.0.status',
                'pending'
            );
    }

    public function test_admin_can_search_orders(): void
    {
        $admin = $this->createAdmin();

        $matchingOrder = $this->createOrder([
            'order_number' =>
                'ST-SEARCH-001',

            'customer_name' =>
                'Ali Hassan',

            'customer_phone' =>
                '07701234567',
        ]);

        $otherOrder = $this->createOrder([
            'order_number' =>
                'ST-OTHER-001',

            'customer_name' =>
                'Omar Ahmed',

            'customer_phone' =>
                '07801234567',
        ]);

        $response = $this
            ->actingAs($admin)
            ->getJson(
                route('admin.orders.index', [
                    'search' => 'SEARCH',
                ])
            );

        $response->assertOk()
            ->assertJsonPath(
                'pagination.total',
                1
            )
            ->assertJsonPath(
                'orders.data.0.id',
                $matchingOrder->id
            );

        $this->assertNotSame(
            $matchingOrder->id,
            $otherOrder->id
        );
    }

    public function test_admin_can_filter_orders_by_status(): void
    {
        $admin = $this->createAdmin();

        $processingOrder = $this->createOrder([
            'status' =>
                'processing',
        ]);

        $this->createOrder([
            'status' =>
                'shipping',
        ]);

        $response = $this
            ->actingAs($admin)
            ->getJson(
                route('admin.orders.index', [
                    'status' => 'processing',
                ])
            );

        $response->assertOk()
            ->assertJsonPath(
                'pagination.total',
                1
            )
            ->assertJsonPath(
                'stats.total',
                1
            )
            ->assertJsonPath(
                'stats.processing',
                1
            )
            ->assertJsonPath(
                'orders.data.0.id',
                $processingOrder->id
            );
    }

    public function test_admin_can_filter_orders_by_date(): void
    {
        $admin = $this->createAdmin();

        $todayOrder = $this->createOrder();

        $oldOrder = $this->createOrder();

        $oldOrder->forceFill([
            'created_at' =>
                now()
                    ->subMonths(2)
                    ->startOfDay(),

            'updated_at' =>
                now()
                    ->subMonths(2)
                    ->startOfDay(),
        ])->save();

        $response = $this
            ->actingAs($admin)
            ->getJson(
                route('admin.orders.index', [
                    'date' => 'today',
                ])
            );

        $response->assertOk()
            ->assertJsonPath(
                'pagination.total',
                1
            )
            ->assertJsonPath(
                'orders.data.0.id',
                $todayOrder->id
            );

        $this->assertNotSame(
            $todayOrder->id,
            $oldOrder->id
        );
    }

    public function test_admin_can_view_order_details(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'customer_name' =>
                'Mahdi',

            'customer_email' =>
                'mahdi@example.com',

            'customer_phone' =>
                '07701234567',

            'province' =>
                'basra',

            'city' =>
                'Basra',

            'address' =>
                'Test Address',

            'notes' =>
                'Please call before delivery',

            'subtotal' =>
                20000,

            'shipping_fee' =>
                3000,

            'total' =>
                23000,
        ]);

        $product = $this->createProduct([
            'price' => 10000,
        ]);

        $this->addOrderItem(
            $order,
            $product,
            2
        );

        $response = $this
            ->actingAs($admin)
            ->getJson(
                route(
                    'admin.orders.show',
                    $order
                )
            );

        $response->assertOk()
            ->assertJsonPath(
                'id',
                $order->id
            )
            ->assertJsonPath(
                'order_number',
                $order->order_number
            )
            ->assertJsonPath(
                'customer_name',
                'Mahdi'
            )
            ->assertJsonPath(
                'customer_email',
                'mahdi@example.com'
            )
            ->assertJsonPath(
                'customer_phone',
                '07701234567'
            )
            ->assertJsonPath(
                'notes',
                'Please call before delivery'
            )
            ->assertJsonPath(
                'subtotal',
                20000
            )
            ->assertJsonPath(
                'shipping_fee',
                3000
            )
            ->assertJsonPath(
                'total',
                23000
            )
            ->assertJsonCount(
                1,
                'items'
            )
            ->assertJsonPath(
                'items.0.product_name',
                $product->name
            )
            ->assertJsonPath(
                'items.0.quantity',
                2
            )
            ->assertJsonPath(
                'items.0.line_total',
                20000
            );
    }

    public function test_admin_can_change_pending_order_to_processing(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'processing',
                ]
            );

        $response->assertOk()
            ->assertJsonPath(
                'success',
                true
            )
            ->assertJsonPath(
                'status',
                'processing'
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'processing',
        ]);
    }

    public function test_admin_can_progress_order_through_valid_statuses(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'processing',
                ]
            )
            ->assertOk();

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'shipping',
                ]
            )
            ->assertOk();

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'delivered',
                ]
            )
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'delivered',
        ]);
    }

    public function test_admin_can_cancel_pending_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            );

        $response->assertOk()
            ->assertJsonPath(
                'success',
                true
            )
            ->assertJsonPath(
                'status',
                'cancelled'
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'cancelled',
        ]);
    }

    public function test_admin_cannot_make_invalid_status_transition(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'shipping',
                ]
            );

        $response->assertStatus(422)
            ->assertJsonPath(
                'success',
                false
            )
            ->assertJsonPath(
                'status',
                'pending'
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'pending',
        ]);
    }

    public function test_admin_cannot_change_delivered_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'delivered',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            );

        $response->assertStatus(422)
            ->assertJsonPath(
                'success',
                false
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'delivered',
        ]);
    }

    public function test_admin_cannot_change_cancelled_order(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'cancelled',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'processing',
                ]
            );

        $response->assertStatus(422)
            ->assertJsonPath(
                'success',
                false
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'cancelled',
        ]);
    }

    public function test_same_order_status_is_idempotent(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'processing',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'processing',
                ]
            );

        $response->assertOk()
            ->assertJsonPath(
                'success',
                true
            )
            ->assertJsonPath(
                'status',
                'processing'
            );

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'processing',
        ]);
    }

    public function test_cancelling_order_restores_inventory(): void
    {
        $admin = $this->createAdmin();

        $product = $this->createProduct([
            'stock' =>
                5,
        ]);

        $order = $this->createOrder([
            'status' =>
                'processing',
        ]);

        $this->addOrderItem(
            $order,
            $product,
            3
        );

        $product->decrement(
            'stock',
            3
        );

        $this->assertDatabaseHas('products', [
            'id' =>
                $product->id,

            'stock' =>
                2,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            );

        $response->assertOk()
            ->assertJsonPath(
                'status',
                'cancelled'
            );

        $this->assertDatabaseHas('products', [
            'id' =>
                $product->id,

            'stock' =>
                5,
        ]);
    }

    public function test_cancelling_order_restores_inventory_for_multiple_items(): void
    {
        $admin = $this->createAdmin();

        $productA = $this->createProduct([
            'name' =>
                'Product A',

            'stock' =>
                10,
        ]);

        $productB = $this->createProduct([
            'name' =>
                'Product B',

            'stock' =>
                20,
        ]);

        $order = $this->createOrder([
            'status' =>
                'shipping',
        ]);

        $this->addOrderItem(
            $order,
            $productA,
            4
        );

        $this->addOrderItem(
            $order,
            $productB,
            7
        );

        $productA->decrement(
            'stock',
            4
        );

        $productB->decrement(
            'stock',
            7
        );

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            )
            ->assertOk();

        $this->assertDatabaseHas('products', [
            'id' =>
                $productA->id,

            'stock' =>
                10,
        ]);

        $this->assertDatabaseHas('products', [
            'id' =>
                $productB->id,

            'stock' =>
                20,
        ]);
    }

    public function test_cancelling_order_releases_coupon_usage(): void
    {
        $admin = $this->createAdmin();

        $customer = $this->createCustomer();

        $coupon = $this->createCoupon([
            'code' =>
                'CANCEL10',

            'usage_count' =>
                1,
        ]);

        $order = $this->createOrder([
            'user_id' =>
                $customer->id,

            'status' =>
                'processing',

            'coupon_id' =>
                $coupon->id,

            'coupon_code' =>
                $coupon->code,

            'coupon_discount' =>
                1000,

            'total' =>
                12000,
        ]);

        $usage = CouponUsage::create([
            'coupon_id' =>
                $coupon->id,

            'user_id' =>
                $customer->id,

            'order_id' =>
                $order->id,

            'code_snapshot' =>
                $coupon->code,

            'discount_type' =>
                $coupon->type,

            'discount_value' =>
                $coupon->value,

            'order_subtotal' =>
                10000,

            'discount_amount' =>
                1000,

            'customer_name' =>
                $order->customer_name,

            'customer_email' =>
                $order->customer_email,

            'customer_phone' =>
                $order->customer_phone,

            'ip_address' =>
                '127.0.0.1',

            'user_agent' =>
                'PHPUnit',

            'used_at' =>
                now(),
        ]);

        $this->assertDatabaseHas('coupon_usages', [
            'id' =>
                $usage->id,

            'order_id' =>
                $order->id,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' =>
                $coupon->id,

            'usage_count' =>
                1,
        ]);

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            )
            ->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'cancelled',
        ]);

        $this->assertDatabaseMissing('coupon_usages', [
            'id' =>
                $usage->id,
        ]);

        $this->assertDatabaseHas('coupons', [
            'id' =>
                $coupon->id,

            'usage_count' =>
                0,
        ]);
    }

    public function test_cancelling_order_without_coupon_does_not_change_coupon_usage(): void
    {
        $admin = $this->createAdmin();

        $coupon = $this->createCoupon([
            'usage_count' =>
                5,
        ]);

        $order = $this->createOrder([
            'status' =>
                'processing',
        ]);

        $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'cancelled',
                ]
            )
            ->assertOk();

        $this->assertDatabaseHas('coupons', [
            'id' =>
                $coupon->id,

            'usage_count' =>
                5,
        ]);
    }

    public function test_status_validation_rejects_unknown_status(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                [
                    'status' =>
                        'something_invalid',
                ]
            );

        $response->assertStatus(422);

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'pending',
        ]);
    }

    public function test_status_is_required(): void
    {
        $admin = $this->createAdmin();

        $order = $this->createOrder([
            'status' =>
                'pending',
        ]);

        $response = $this
            ->actingAs($admin)
            ->patchJson(
                route(
                    'admin.orders.status',
                    $order
                ),
                []
            );

        $response->assertStatus(422);

        $this->assertDatabaseHas('orders', [
            'id' =>
                $order->id,

            'status' =>
                'pending',
        ]);
    }
}