<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CouponService
{
    /**
     * Normalize coupon code.
     */
    public function normalizeCode(string $code): string
    {
        return strtoupper(
            trim($code)
        );
    }

    /**
     * Calculate discount amount.
     */
    public function calculateDiscount(
        Coupon $coupon,
        int $subtotal
    ): int {
        if ($subtotal <= 0) {
            return 0;
        }

        if ($coupon->type === 'percentage') {
            return min(
                $subtotal,
                intdiv(
                    $subtotal * (int) $coupon->value,
                    100
                )
            );
        }

        return min(
            $subtotal,
            (int) $coupon->value
        );
    }

    /**
     * Validate coupon without consuming it.
     *
     * Used by the checkout preview endpoint.
     */
    public function validateCoupon(
        string $code,
        User $user,
        int $subtotal
    ): Coupon {
        $code = $this->normalizeCode($code);

        $coupon = Coupon::query()
            ->where('code', $code)
            ->first();

        if (! $coupon) {
            $this->invalidCoupon();
        }

        $this->assertBasicUsability(
            $coupon,
            $subtotal
        );

        $totalUsed = CouponUsage::query()
            ->where('coupon_id', $coupon->id)
            ->count();

        if (
            $totalUsed >=
            (int) $coupon->usage_limit
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'هذا الكوبون استنفد عدد استخداماته.',
            ]);
        }

        $customerUsed = CouponUsage::query()
            ->where('coupon_id', $coupon->id)
            ->where('user_id', $user->id)
            ->count();

        if (
            $customerUsed >=
            (int) $coupon->customer_usage_limit
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'لقد تجاوزت الحد المسموح لاستخدام هذا الكوبون.',
            ]);
        }

        return $coupon;
    }

    /**
     * Consume coupon permanently as part of an order transaction.
     *
     * The caller must execute this inside a database transaction.
     */
    public function consume(
        string $code,
        User $user,
        int $subtotal,
        Order $order,
        Request $request
    ): CouponUsage {
        $code = $this->normalizeCode($code);

        /*
         * Lock the coupon row first.
         *
         * This serializes all concurrent attempts to consume
         * the same coupon.
         */
        $coupon = Coupon::query()
            ->where('code', $code)
            ->lockForUpdate()
            ->first();

        if (! $coupon) {
            $this->invalidCoupon();
        }

        $this->assertBasicUsability(
            $coupon,
            $subtotal
        );

        /*
         * IMPORTANT:
         *
         * The coupon row is already locked with FOR UPDATE.
         *
         * Therefore usage_count is the authoritative current
         * value for the global usage limit.
         *
         * We intentionally do NOT calculate the global usage
         * count from CouponUsage::count() here because a normal
         * SELECT under MySQL REPEATABLE READ may use an older
         * transaction snapshot after waiting for the coupon lock.
         */
        $totalUsed = (int) $coupon->usage_count;

        if (
            $totalUsed >=
            (int) $coupon->usage_limit
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'هذا الكوبون استنفد عدد استخداماته.',
            ]);
        }

        /*
         * Lock matching customer usage rows.
         *
         * This is a current read and therefore sees the latest
         * committed state after waiting for locks.
         *
         * Concurrent requests from the same user are also
         * serialized by the user lock in CheckoutController.
         */
        $customerUsed = CouponUsage::query()
            ->where('coupon_id', $coupon->id)
            ->where('user_id', $user->id)
            ->lockForUpdate()
            ->count();

        if (
            $customerUsed >=
            (int) $coupon->customer_usage_limit
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'لقد تجاوزت الحد المسموح لاستخدام هذا الكوبون.',
            ]);
        }

        $discount = $this->calculateDiscount(
            $coupon,
            $subtotal
        );

        $usage = CouponUsage::create([
            'coupon_id' => $coupon->id,

            'user_id' => $user->id,

            'order_id' => $order->id,

            'code_snapshot' => $coupon->code,

            'discount_type' => $coupon->type,

            'discount_value' => $coupon->value,

            'order_subtotal' => $subtotal,

            'discount_amount' => $discount,

            'customer_name' => $user->name,

            'customer_email' => $user->email,

            'customer_phone' => $user->phone,

            'ip_address' => $request->ip(),

            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                1000
            ),

            'used_at' => now(),
        ]);

        /*
         * The coupon row is still locked.
         *
         * Increment its counter from the locked current value.
         */
        $coupon->usage_count =
            $totalUsed + 1;

        $coupon->save();

        return $usage;
    }

    private function assertBasicUsability(
        Coupon $coupon,
        int $subtotal
    ): void {
        if (! $coupon->is_enabled) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'هذا الكوبون غير متاح حالياً.',
            ]);
        }

        $now = now();

        if ($now->lt($coupon->starts_at)) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'هذا الكوبون غير متاح حالياً.',
            ]);
        }

        if ($now->gt($coupon->ends_at)) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'انتهت صلاحية هذا الكوبون.',
            ]);
        }

        if (
            $subtotal <
            (int) $coupon->minimum_order
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'قيمة الطلب لا تحقق الحد الأدنى لاستخدام هذا الكوبون.',
            ]);
        }
    }

    private function invalidCoupon(): never
    {
        throw ValidationException::withMessages([
            'coupon_code' =>
                'كود الخصم غير صالح.',
        ]);
    }
}