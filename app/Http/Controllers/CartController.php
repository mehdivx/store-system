<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Services\CartPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(
        Request $request,
        CartPricingService $pricing
    ): View {
        $cartItems = $pricing->cartFor(
            $request->user()
        );

        /*
        |--------------------------------------------------------------------------
        | تحميل التصنيف بدون تكرار استعلامات لكل منتج
        |--------------------------------------------------------------------------
        */

        $cartItems->load([
            'product.category',
        ]);

        /*
        |--------------------------------------------------------------------------
        | التسعير المركزي
        |--------------------------------------------------------------------------
        */

        $subtotal = $pricing->subtotal(
            $cartItems
        );

        /*
        |--------------------------------------------------------------------------
        | سعر التوصيل من إعدادات المتجر
        |--------------------------------------------------------------------------
        */

        $store = Store::query()->first();

        $shipping = (int) ($store?->delivery_fee ?? 0);

        return view('cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'string',
                'exists:products,id',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $user = $request->user();

        $cartItem = DB::transaction(function () use (
            $validated,
            $user
        ) {
            /*
            |--------------------------------------------------------------------------
            | التحقق من حالة المتجر
            |--------------------------------------------------------------------------
            */

            $store = Store::query()
                ->lockForUpdate()
                ->first();

            if (
                ! $store ||
                ! $store->is_active ||
                ! $store->accept_orders
            ) {
                abort(response()->json([
                    'message' =>
                        'المتجر متوقف حالياً عن استقبال الطلبات. يمكنك المحاولة لاحقاً.',
                ], 422));
            }

            /*
            |--------------------------------------------------------------------------
            | التحقق من المنتج
            |--------------------------------------------------------------------------
            */

            $product = Product::query()
                ->whereKey($validated['product_id'])
                ->where('is_visible', true)
                ->with('activeDiscount')
                ->lockForUpdate()
                ->first();

            if (! $product) {
                abort(response()->json([
                    'message' =>
                        'المنتج غير متوفر حالياً.',
                ], 404));
            }

            $requestedQuantity =
                (int) $validated['quantity'];

            if ((int) $product->stock < 1) {
                abort(response()->json([
                    'message' =>
                        'المنتج غير متوفر حالياً.',
                ], 422));
            }

            /*
            |--------------------------------------------------------------------------
            | البحث عن المنتج الموجود بالسلة
            |--------------------------------------------------------------------------
            */

            $existingItem = $user
                ->cartItems()
                ->where(
                    'product_id',
                    $product->id
                )
                ->lockForUpdate()
                ->first();

            $currentQuantity = $existingItem
                ? (int) $existingItem->quantity
                : 0;

            $newQuantity =
                $currentQuantity +
                $requestedQuantity;

            /*
            |--------------------------------------------------------------------------
            | التحقق من المخزون
            |--------------------------------------------------------------------------
            */

            if (
                $newQuantity >
                (int) $product->stock
            ) {
                abort(response()->json([
                    'message' =>
                        'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.',

                    'available_stock' =>
                        (int) $product->stock,

                    'current_quantity' =>
                        $currentQuantity,
                ], 422));
            }

            /*
            |--------------------------------------------------------------------------
            | تحديث أو إنشاء عنصر السلة
            |--------------------------------------------------------------------------
            */

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $newQuantity,
                ]);

                return $existingItem->fresh(
                    'product'
                );
            }

            return $user
                ->cartItems()
                ->create([
                    'product_id' =>
                        $product->id,

                    'quantity' =>
                        $requestedQuantity,
                ]);
        });

        $cartCount = (int) $user
            ->cartItems()
            ->sum('quantity');

        return response()->json([
            'message' =>
                'تمت إضافة المنتج إلى السلة.',

            'cart_item' => [
                'id' =>
                    $cartItem->id,

                'product_id' =>
                    $cartItem->product_id,

                'quantity' =>
                    (int) $cartItem->quantity,
            ],

            'cart_count' =>
                $cartCount,
        ], 201);
    }

    public function update(
        Request $request,
        string $cartItem
    ): JsonResponse {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $user = $request->user();

        DB::transaction(function () use (
            $validated,
            $cartItem,
            $user
        ) {
            /*
            |--------------------------------------------------------------------------
            | قفل عنصر السلة
            |--------------------------------------------------------------------------
            */

            $item = $user
                ->cartItems()
                ->whereKey($cartItem)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | قفل المنتج والتحقق منه
            |--------------------------------------------------------------------------
            */

            $product = Product::query()
                ->whereKey($item->product_id)
                ->where('is_visible', true)
                ->lockForUpdate()
                ->first();

            if (! $product) {
                abort(response()->json([
                    'message' =>
                        'المنتج غير متوفر حالياً.',
                ], 422));
            }

            if ((int) $product->stock < 1) {
                abort(response()->json([
                    'message' =>
                        'المنتج غير متوفر حالياً.',
                ], 422));
            }

            $quantity =
                (int) $validated['quantity'];

            if (
                $quantity >
                (int) $product->stock
            ) {
                abort(response()->json([
                    'message' =>
                        'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.',

                    'available_stock' =>
                        (int) $product->stock,
                ], 422));
            }

            /*
            |--------------------------------------------------------------------------
            | تحديث الكمية
            |--------------------------------------------------------------------------
            */

            $item->update([
                'quantity' => $quantity,
            ]);
        });

        return response()->json([
            'message' =>
                'تم تحديث الكمية.',
        ]);
    }

    public function destroy(
        Request $request,
        string $cartItem
    ): JsonResponse {
        $item = $request->user()
            ->cartItems()
            ->whereKey($cartItem)
            ->firstOrFail();

        $item->delete();

        return response()->json([
            'message' =>
                'تمت إزالة المنتج من السلة.',
        ]);
    }

    public function clear(
        Request $request
    ): JsonResponse {
        $request->user()
            ->cartItems()
            ->delete();

        return response()->json([
            'message' =>
                'تم تفريغ السلة.',
        ]);
    }
}