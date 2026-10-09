<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Services\CartPricingService;
use App\Services\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CheckoutCouponController extends Controller
{
    public function check(
        Request $request,
        CartPricingService $pricing,
        CouponService $coupons
    ): JsonResponse {
        $validated = $request->validate([
            'coupon_code' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9_-]{3,30}$/',
            ],
        ]);

        $user = $request->user();

        $items = $pricing->cartFor($user);

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'coupon_code' => 'السلة فارغة.',
            ]);
        }

        $store = Store::query()->first();

        if (
            ! $store ||
            ! $store->is_active ||
            ! $store->accept_orders
        ) {
            throw ValidationException::withMessages([
                'coupon_code' =>
                    'المتجر متوقف حالياً عن استقبال الطلبات.',
            ]);
        }

        /*
         * سعر التوصيل من قاعدة البيانات.
         */
        $shippingFee = (int) $store->delivery_fee;

        $subtotal = $pricing->subtotal($items);

        $coupon = $coupons->validateCoupon(
            $validated['coupon_code'],
            $user,
            $subtotal
        );

        $discount = $coupons->calculateDiscount(
            $coupon,
            $subtotal
        );

        $total = max(
            0,
            $subtotal +
            $shippingFee -
            $discount
        );

        return response()->json([
            'valid' => true,

            'code' => $coupon->code,

            'discount' => $discount,

            'subtotal' => $subtotal,

            'shipping_fee' => $shippingFee,

            'total' => $total,
        ]);
    }
}