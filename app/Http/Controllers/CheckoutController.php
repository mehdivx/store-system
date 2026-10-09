<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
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
    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with([
                'product.category',
                'product.activeDiscount',
            ])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'السلة فارغة.');
        }

        $subtotal = 0;

        foreach ($cartItems as $item) {
            $product = $item->product;

            if (! $product) {
                continue;
            }

            $unitPrice = $this->getCurrentPrice($product);

            $subtotal +=
                $unitPrice *
                (int) $item->quantity;
        }

        $store = Store::query()->first();

        $shippingFee = (int) ($store?->delivery_fee ?? 0);

        $total =
            $subtotal +
            $shippingFee;

        $storeAcceptingOrders =
            $store &&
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

    public function store(Request $request): RedirectResponse
    {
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
                'in:basra,baghdad,najaf,karbala,dhiqar,maysan,wasit,babylon,qadisiyah,muthanna,anbar,diyala,salahuddin,kirkuk,nineveh,erbil,sulaymaniyah,duhok',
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
            $order = DB::transaction(function () use (
                $validated,
                $user,
                $request
            ) {
                /*
                 * Lock the user row first.
                 *
                 * This serializes checkout attempts for the
                 * same user and prevents two concurrent requests
                 * from creating duplicate orders with the same
                 * checkout token.
                 */
                $lockedUser = $user
                    ->newQuery()
                    ->whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * If this checkout token was already processed,
                 * return the existing order instead of creating
                 * another one.
                 */
                $existingOrder = Order::query()
                    ->where('checkout_token', $validated['checkout_token'])
                    ->where('user_id', $lockedUser->id)
                    ->first();

                if ($existingOrder) {
                    return $existingOrder;
                }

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

                $cartItems = $lockedUser
                    ->cartItems()
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    abort(
                        422,
                        'السلة فارغة.'
                    );
                }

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

                    if ((int) $product->stock < 1) {
                        abort(
                            422,
                            "المنتج {$product->name} نفد من المخزون."
                        );
                    }

                    $requestedQuantity =
                        (int) $cartItem->quantity;

                    if (
                        $requestedQuantity >
                        (int) $product->stock
                    ) {
                        abort(
                            422,
                            "الكمية المطلوبة من {$product->name} غير متوفرة."
                        );
                    }

                    $products[$product->id] = $product;
                }

                $subtotal = 0;

                foreach ($cartItems as $cartItem) {
                    $product =
                        $products[$cartItem->product_id];

                    $unitPrice =
                        $this->getCurrentPrice($product);

                    $lineTotal =
                        $unitPrice *
                        (int) $cartItem->quantity;

                    $subtotal += $lineTotal;
                }

                $coupon = null;
                $couponDiscount = 0;

                if (! empty($validated['coupon_code'])) {
                    $couponService =
                        app(CouponService::class);

                    $coupon =
                        $couponService->validateCoupon(
                            $validated['coupon_code'],
                            $lockedUser,
                            $subtotal
                        );

                    $couponDiscount =
                        $couponService->calculateDiscount(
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

                do {
                    $orderNumber =
                        'ST-' .
                        now()->format('Ymd') .
                        '-' .
                        strtoupper(
                            Str::random(8)
                        );
                } while (
                    Order::query()
                        ->where(
                            'order_number',
                            $orderNumber
                        )
                        ->exists()
                );

                $order = Order::create([
                    'order_number' =>
                        $orderNumber,

                    'checkout_token' =>
                        $validated['checkout_token'],

                    'user_id' =>
                        $lockedUser->id,

                    'customer_name' =>
                        trim(
                            $validated['full_name']
                        ),

                    'customer_email' =>
                        $lockedUser->email,

                    'customer_phone' =>
                        trim(
                            $validated['phone']
                        ),

                    'province' =>
                        $validated['province'],

                    'city' =>
                        trim(
                            $validated['city']
                        ),

                    'address' =>
                        trim(
                            $validated['address']
                        ),

                    'notes' =>
                        isset($validated['notes'])
                            ? trim($validated['notes'])
                            : null,

                    'payment_method' =>
                        $validated['payment_method'],

                    'status' =>
                        'pending',

                    'subtotal' =>
                        $subtotal,

                    'shipping_fee' =>
                        $shippingFee,

                    'coupon_id' =>
                        $coupon?->id,

                    'coupon_code' =>
                        $coupon?->code,

                    'coupon_discount' =>
                        $couponDiscount,

                    'total' =>
                        $total,
                ]);

                if ($coupon) {
                    app(CouponService::class)
                        ->consume(
                            $validated['coupon_code'],
                            $lockedUser,
                            $subtotal,
                            $order,
                            $request
                        );
                }

                foreach ($cartItems as $cartItem) {
                    $product =
                        $products[$cartItem->product_id];

                    $quantity =
                        (int) $cartItem->quantity;

                    $unitPrice =
                        $this->getCurrentPrice($product);

                    $lineTotal =
                        $unitPrice *
                        $quantity;

                    $order->items()->create([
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
                            $lineTotal,
                    ]);

                    $product->decrement(
                        'stock',
                        $quantity
                    );
                }

                $lockedUser
                    ->cartItems()
                    ->delete();

                return $order;
            });

            if (! $order) {
                return redirect()
                    ->route('checkout.index')
                    ->with(
                        'error',
                        'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.'
                    );
            }

            return redirect()
                ->route(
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
                    'order' =>
                        'تعذر إتمام الطلب حالياً. حاول مرة أخرى.',
                ]);
        }
    }

    private function getCurrentPrice(
        Product $product
    ): int {
        if ($product->activeDiscount) {
            return (int) $product
                ->activeDiscount
                ->discountedPrice();
        }

        return (int) $product->price;
    }
}
