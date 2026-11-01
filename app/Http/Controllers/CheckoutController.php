<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Services\CartPricingService;
use App\Services\CouponService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index(
        Request $request,
        CartPricingService $pricing
    ): View|RedirectResponse {
        $cartItems = $pricing->cartFor(
            $request->user()
        );

        $cartItems->load([
            'product.category',
            'product.activeDiscount',
        ]);

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'السلة فارغة.');
        }

        $subtotal = $pricing->subtotal(
            $cartItems
        );

        $store = Store::query()->first();

        $shippingFee = (int) (
            $store?->delivery_fee ?? 0
        );

        $total = $subtotal + $shippingFee;

        $storeAcceptingOrders =
            $store !== null &&
            $store->is_active &&
            $store->accept_orders;

        return view('checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $total,
            'storeAcceptingOrders' => $storeAcceptingOrders,
            'checkoutToken' => (string) Str::uuid(),
        ]);
    }

    /**
     * Validate checkout, create the order and reserve inventory.
     */
    public function store(
        Request $request,
        CartPricingService $pricing
    ): RedirectResponse {
        $validated = $request->validate([
            'checkout_token' => [
                'required',
                'uuid',
            ],

            'full_name' => [
                'required',
                'string',
                'max:100',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^07[3-9][0-9]{8}$/',
            ],

            'province' => [
                'required',
                'string',
                'in:basra,baghdad,najaf,karbala,dhiqar,maysan,wasit,babylon,qadisiyah,muthanna,anbar,diyala,salahuddin,kirkuk,nineveh,erbil,sulaymaniyah,duhok,halabja',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'address' => [
                'required',
                'string',
                'max:1000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'payment_method' => [
                'required',
                'string',
                'in:cash_on_delivery',
            ],

            'coupon_code' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9_-]{3,30}$/',
            ],

            'terms' => [
                'accepted',
            ],
        ]);

        $user = $request->user();

        try {
            $order = DB::transaction(
                function () use (
                    $validated,
                    $user,
                    $request,
                    $pricing
                ): ?Order {
                    /*
                     * Serialize checkout attempts for this user.
                     */
                    $lockedUser = $user
                        ->newQuery()
                        ->whereKey($user->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    /*
                     * Idempotency:
                     * an existing order with the same token
                     * must not create a second order.
                     */
                    $existingOrder = Order::query()
                        ->where(
                            'checkout_token',
                            $validated['checkout_token']
                        )
                        ->where(
                            'user_id',
                            $lockedUser->getKey()
                        )
                        ->first();

                    if ($existingOrder) {
                        return $existingOrder;
                    }

                    /*
                     * Lock the store before checking its state.
                     */
                    $store = Store::query()
                        ->lockForUpdate()
                        ->first();

                    if (
                        ! $store ||
                        ! $store->is_active ||
                        ! $store->accept_orders
                    ) {
                        return null;
                    }

                    $shippingFee = (int) $store->delivery_fee;

                    /*
                     * Lock the user's cart rows.
                     */
                    $cartItems = $lockedUser
                        ->cartItems()
                        ->lockForUpdate()
                        ->get();

                    if ($cartItems->isEmpty()) {
                        abort(422, 'السلة فارغة.');
                    }

                    /*
                     * Sort consistently before locking products.
                     * This reduces deadlock risk when different
                     * orders contain overlapping products.
                     */
                    $cartItems = $cartItems
                        ->sortBy('product_id')
                        ->values();

                    $products = [];

                    foreach ($cartItems as $cartItem) {
                        $product = Product::query()
                            ->whereKey($cartItem->product_id)
                            ->with('activeDiscount')
                            ->lockForUpdate()
                            ->first();

                        if (! $product) {
                            abort(
                                422,
                                'أحد المنتجات في السلة لم يعد متوفراً.'
                            );
                        }

                        if (! $product->is_visible) {
                            abort(
                                422,
                                "المنتج {$product->name} غير متاح حالياً."
                            );
                        }

                        $availableStock = max(
                            0,
                            (int) $product->stock -
                            (int) $product->reserved_stock
                        );

                        $requestedQuantity = (int) $cartItem->quantity;

                        if (
                            $requestedQuantity < 1 ||
                            $requestedQuantity > $availableStock
                        ) {
                            abort(
                                422,
                                "الكمية المطلوبة من {$product->name} غير متوفرة. المتاح حالياً: {$availableStock}."
                            );
                        }

                        $products[
                            (string) $product->getKey()
                        ] = $product;
                    }

                    /*
                     * Calculate prices using the shared pricing
                     * service, rather than duplicating discount
                     * calculations in this controller.
                     */
                    $subtotal = 0;

                    foreach ($cartItems as $cartItem) {
                        $product = $products[
                            (string) $cartItem->product_id
                        ];

                        $unitPrice = $pricing->currentUnitPrice(
                            $product
                        );

                        $subtotal +=
                            $unitPrice *
                            (int) $cartItem->quantity;
                    }

                    /*
                     * Validate coupon and calculate its discount.
                     * Coupon consumption happens later, inside
                     * this same database transaction.
                     */
                    $coupon = null;
                    $couponDiscount = 0;

                    if (! empty($validated['coupon_code'])) {
                        $couponService = app(
                            CouponService::class
                        );

                        $coupon = $couponService->validateCoupon(
                            $validated['coupon_code'],
                            $lockedUser,
                            $subtotal
                        );

                        $couponDiscount = $couponService->calculateDiscount(
                            $coupon,
                            $subtotal
                        );
                    }

                    $total = max(
                        0,
                        $subtotal +
                        $shippingFee -
                        $couponDiscount
                    );

                    /*
                     * Generate an order number.
                     * A unique database index should also protect
                     * order_number against concurrent collisions.
                     */
                    do {
                        $orderNumber =
                            'ST-' .
                            now()->format('Ymd') .
                            '-' .
                            strtoupper(Str::random(8));
                    } while (
                        Order::query()
                            ->where('order_number', $orderNumber)
                            ->exists()
                    );

                    /*
                     * Create the order as pending.
                     *
                     * Physical stock is not deducted here.
                     */
                    $order = Order::create([
                        'order_number' => $orderNumber,
                        'checkout_token' => $validated['checkout_token'],
                        'user_id' => $lockedUser->getKey(),

                        'customer_name' => trim(
                            $validated['full_name']
                        ),

                        'customer_email' => $lockedUser->email,

                        'customer_phone' => trim(
                            $validated['phone']
                        ),

                        'province' => $validated['province'],

                        'city' => trim(
                            $validated['city']
                        ),

                        'address' => trim(
                            $validated['address']
                        ),

                        'notes' => isset($validated['notes'])
                            ? trim($validated['notes'])
                            : null,

                        'payment_method' => $validated['payment_method'],
                        'status' => 'pending',
                        'subtotal' => $subtotal,
                        'shipping_fee' => $shippingFee,
                        'coupon_id' => $coupon?->id,
                        'coupon_code' => $coupon?->code,
                        'coupon_discount' => $couponDiscount,
                        'total' => $total,
                    ]);

                    /*
                     * Consume coupon usage in the same transaction.
                     * If a later step fails, this consumption rolls back.
                     */
                    if ($coupon) {
                        app(CouponService::class)->consume(
                            $validated['coupon_code'],
                            $lockedUser,
                            $subtotal,
                            $order,
                            $request
                        );
                    }

                    /*
                     * Create order items and reserve inventory.
                     */
                    foreach ($cartItems as $cartItem) {
                        $product = $products[
                            (string) $cartItem->product_id
                        ];

                        $quantity = (int) $cartItem->quantity;

                        $unitPrice = $pricing->currentUnitPrice(
                            $product
                        );

                        $lineTotal = $unitPrice * $quantity;

                        $order->items()->create([
                            'product_id' => $product->getKey(),
                            'product_name' => $product->name,
                            'product_sku' => $product->sku,
                            'product_image' => $product->image_path,
                            'unit_price' => $unitPrice,
                            'quantity' => $quantity,
                            'line_total' => $lineTotal,
                        ]);

                        /*
                         * Reserve only if enough unreserved stock
                         * remains. The product row is already locked.
                         */
                        $affectedRows = Product::query()
                            ->whereKey($product->getKey())
                            ->whereRaw(
                                'stock - reserved_stock >= ?',
                                [$quantity]
                            )
                            ->increment('reserved_stock', $quantity);

                        if ($affectedRows !== 1) {
                            abort(
                                422,
                                "الكمية المطلوبة من {$product->name} لم تعد متوفرة."
                            );
                        }
                    }

                    /*
                     * Clear the cart only after all order items
                     * and reservations have succeeded.
                     */
                    $lockedUser
                        ->cartItems()
                        ->delete();

                    return $order;
                },
                3
            );

            if (! $order) {
                return redirect()
                    ->route('checkout.index')
                    ->with(
                        'error',
                        'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
                    );
            }

            return redirect()->route(
                'orders.success',
                $order
            );

        } catch (ValidationException $e) {
            throw $e;

        } catch (HttpExceptionInterface $e) {
            throw $e;

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'order' => 'تعذر إتمام الطلب حالياً. حاول مرة أخرى.',
                ]);
        }
    }
}