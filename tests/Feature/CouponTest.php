<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    private CouponService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(CouponService::class);
    }

    private function createUser(): User
    {
        return User::factory()->create([
            'phone' => '+964770' . fake()->unique()->numerify('######'),
            'email_verified_at' => now(),
        ]);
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

    private function createOrder(User $user): Order
    {
        return Order::create([
            'order_number' => 'TEST-' . Str::upper(Str::random(12)),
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
            'subtotal' => 10000,
            'shipping_fee' => 3000,
            'coupon_id' => null,
            'coupon_code' => null,
            'coupon_discount' => 0,
            'total' => 13000,
        ]);
    }

    private function createUsage(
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
            'order_subtotal' => 10000,
            'discount_amount' => 1000,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test',
            'used_at' => now(),
        ]);
    }

    private function request(): Request
    {
        return Request::create(
            '/checkout',
            'POST',
            [],
            [],
            [],
            [
                'REMOTE_ADDR' => '127.0.0.1',
                'HTTP_USER_AGENT' => 'CouponTestAgent',
            ]
        );
    }

    public function test_normalize_code_trims_and_uppercases(): void
    {
        $result = $this->service->normalizeCode(
            '  save10  '
        );

        $this->assertSame(
            'SAVE10',
            $result
        );
    }

    public function test_percentage_discount_is_calculated_correctly(): void
    {
        $coupon = $this->createCoupon([
            'type' => 'percentage',
            'value' => 10,
        ]);

        $discount = $this->service->calculateDiscount(
            $coupon,
            50000
        );

        $this->assertSame(
            5000,
            $discount
        );
    }

    public function test_fixed_discount_is_calculated_correctly(): void
    {
        $coupon = $this->createCoupon([
            'type' => 'fixed',
            'value' => 7000,
        ]);

        $discount = $this->service->calculateDiscount(
            $coupon,
            50000
        );

        $this->assertSame(
            7000,
            $discount
        );
    }

    public function test_percentage_discount_never_exceeds_subtotal(): void
    {
        $coupon = $this->createCoupon([
            'type' => 'percentage',
            'value' => 100,
        ]);

        $discount = $this->service->calculateDiscount(
            $coupon,
            5000
        );

        $this->assertSame(
            5000,
            $discount
        );
    }

    public function test_fixed_discount_never_exceeds_subtotal(): void
    {
        $coupon = $this->createCoupon([
            'type' => 'fixed',
            'value' => 10000,
        ]);

        $discount = $this->service->calculateDiscount(
            $coupon,
            5000
        );

        $this->assertSame(
            5000,
            $discount
        );
    }

    public function test_zero_or_negative_subtotal_has_no_discount(): void
    {
        $coupon = $this->createCoupon();

        $this->assertSame(
            0,
            $this->service->calculateDiscount(
                $coupon,
                0
            )
        );

        $this->assertSame(
            0,
            $this->service->calculateDiscount(
                $coupon,
                -100
            )
        );
    }

    public function test_valid_coupon_is_accepted(): void
    {
        $user = $this->createUser();

        $coupon = $this->createCoupon([
            'minimum_order' => 10000,
        ]);

        $result = $this->service->validateCoupon(
            ' save10 ',
            $user,
            15000
        );

        $this->assertSame(
            $coupon->id,
            $result->id
        );
    }

    public function test_invalid_coupon_code_is_rejected(): void
    {
        $user = $this->createUser();

        $this->createCoupon();

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            'WRONGCODE',
            $user,
            10000
        );
    }

    public function test_disabled_coupon_is_rejected(): void
    {
        $user = $this->createUser();

        $this->createCoupon([
            'is_enabled' => false,
        ]);

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            'SAVE10',
            $user,
            10000
        );
    }

    public function test_coupon_before_start_date_is_rejected(): void
    {
        $user = $this->createUser();

        $this->createCoupon([
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addDays(2),
        ]);

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            'SAVE10',
            $user,
            10000
        );
    }

    public function test_expired_coupon_is_rejected(): void
    {
        $user = $this->createUser();

        $this->createCoupon([
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subHour(),
        ]);

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            'SAVE10',
            $user,
            10000
        );
    }

    public function test_coupon_below_minimum_order_is_rejected(): void
    {
        $user = $this->createUser();

        $this->createCoupon([
            'minimum_order' => 20000,
        ]);

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            'SAVE10',
            $user,
            10000
        );
    }

    public function test_coupon_global_usage_limit_is_enforced(): void
    {
        $coupon = $this->createCoupon([
            'usage_limit' => 2,
        ]);

        $userA = $this->createUser();
        $orderA = $this->createOrder($userA);

        $this->createUsage(
            $coupon,
            $userA,
            $orderA
        );

        $userB = $this->createUser();
        $orderB = $this->createOrder($userB);

        $this->createUsage(
            $coupon,
            $userB,
            $orderB
        );

        $anotherUser = $this->createUser();

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            $coupon->code,
            $anotherUser,
            10000
        );
    }

    public function test_customer_usage_limit_is_enforced(): void
    {
        $user = $this->createUser();

        $coupon = $this->createCoupon([
            'customer_usage_limit' => 1,
        ]);

        $order = $this->createOrder($user);

        $this->createUsage(
            $coupon,
            $user,
            $order
        );

        $this->expectException(
            ValidationException::class
        );

        $this->service->validateCoupon(
            $coupon->code,
            $user,
            10000
        );
    }

    public function test_consume_creates_coupon_usage(): void
    {
        $user = $this->createUser();

        $coupon = $this->createCoupon([
            'value' => 10,
        ]);

        $order = $this->createOrder($user);

        $usage = $this->service->consume(
            $coupon->code,
            $user,
            20000,
            $order,
            $this->request()
        );

        $this->assertInstanceOf(
            CouponUsage::class,
            $usage
        );

        $this->assertDatabaseHas(
            'coupon_usages',
            [
                'id' => $usage->id,
                'coupon_id' => $coupon->id,
                'user_id' => $user->id,
                'order_id' => $order->id,
                'code_snapshot' => 'SAVE10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'order_subtotal' => 20000,
                'discount_amount' => 2000,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'CouponTestAgent',
            ]
        );
    }

    public function test_consume_updates_cached_usage_count(): void
    {
        $user = $this->createUser();

        $coupon = $this->createCoupon([
            'usage_count' => 0,
            'usage_limit' => 5,
        ]);

        $order = $this->createOrder($user);

        $this->service->consume(
            $coupon->code,
            $user,
            10000,
            $order,
            $this->request()
        );

        $coupon->refresh();

        $this->assertSame(
            1,
            (int) $coupon->usage_count
        );
    }

    public function test_consume_normalizes_coupon_code(): void
    {
        $user = $this->createUser();

        $coupon = $this->createCoupon([
            'code' => 'SAVE10',
        ]);

        $order = $this->createOrder($user);

        $usage = $this->service->consume(
            '  save10  ',
            $user,
            10000,
            $order,
            $this->request()
        );

        $this->assertSame(
            $coupon->id,
            $usage->coupon_id
        );
    }
}