<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\CartPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the authenticated user's cart.
     */
    public function index(
        Request $request,
        CartPricingService $pricing
    ): View {
        $cartItems = $pricing->cartFor(
            $request->user()
        );

        $cartItems->load([
            'product.category',
        ]);

        $subtotal = $pricing->subtotal(
            $cartItems
        );

        $store = Store::query()->first();

        $shipping = (int) (
            $store?->delivery_fee ?? 0
        );

        return view('cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
        ]);
    }

    /**
     * Add a product to the authenticated user's cart.
     */
    public function store(
        Request $request
    ): JsonResponse {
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

        $cartItem = DB::transaction(
            function () use (
                $validated,
                $user
            ) {
                /*
                 * Lock order:
                 * user -> store -> cart item -> product.
                 *
                 * Locking the user serializes cart mutations
                 * for this user and helps prevent duplicate
                 * cart rows during concurrent additions.
                 */
                $lockedUser = User::query()
                    ->whereKey($user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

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
                 * Lock an existing cart row before locking
                 * the product, matching checkout's item-first
                 * inventory locking strategy.
                 */
                $existingItem = $lockedUser
                    ->cartItems()
                    ->where(
                        'product_id',
                        $validated['product_id']
                    )
                    ->lockForUpdate()
                    ->first();

                $product = Product::query()
                    ->whereKey(
                        $validated['product_id']
                    )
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

                $requestedQuantity = (int) (
                    $validated['quantity']
                );

                $currentQuantity = $existingItem
                    ? (int) $existingItem->quantity
                    : 0;

                $newQuantity =
                    $currentQuantity +
                    $requestedQuantity;

                /*
                 * Stock includes units reserved by pending orders.
                 * Only stock minus reservations is available.
                 *
                 * Adding to the cart does not reserve inventory.
                 */
                $availableStock = $this->availableStock(
                    $product
                );

                if ($availableStock < 1) {
                    abort(response()->json([
                        'message' =>
                            'المنتج غير متوفر حالياً.',

                        'available_stock' =>
                            $availableStock,
                    ], 422));
                }

                if ($newQuantity > $availableStock) {
                    abort(response()->json([
                        'message' =>
                            'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.',

                        'available_stock' =>
                            $availableStock,

                        'current_quantity' =>
                            $currentQuantity,
                    ], 422));
                }

                if ($existingItem) {
                    $existingItem->update([
                        'quantity' => $newQuantity,
                    ]);

                    return $existingItem->fresh(
                        'product'
                    );
                }

                return $lockedUser
                    ->cartItems()
                    ->create([
                        'product_id' =>
                            $product->id,

                        'quantity' =>
                            $requestedQuantity,
                    ]);
            },
            3
        );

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

    /**
     * Update the quantity of an existing cart item.
     */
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

        DB::transaction(
            function () use (
                $validated,
                $cartItem,
                $user
            ): void {
                /*
                 * Keep the user-first lock order consistent
                 * with checkout and cart additions.
                 */
                $lockedUser = User::query()
                    ->whereKey($user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $item = $lockedUser
                    ->cartItems()
                    ->whereKey($cartItem)
                    ->lockForUpdate()
                    ->firstOrFail();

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

                $quantity = (int) (
                    $validated['quantity']
                );

                $availableStock = $this->availableStock(
                    $product
                );

                if (
                    $availableStock < 1 ||
                    $quantity > $availableStock
                ) {
                    abort(response()->json([
                        'message' =>
                            'الكمية المطلوبة تتجاوز الكمية المتوفرة في المخزون.',

                        'available_stock' =>
                            $availableStock,
                    ], 422));
                }

                $item->update([
                    'quantity' => $quantity,
                ]);
            },
            3
        );

        return response()->json([
            'message' =>
                'تم تحديث الكمية.',
        ]);
    }

    /**
     * Remove one item from the authenticated user's cart.
     */

public function destroy(
    Request $request,
    string $cartItem
): JsonResponse {
    $user = $request->user();

    $deleted = DB::transaction(
        function () use (
            $user,
            $cartItem
        ): bool {
            $lockedUser = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->first();

            if (!$lockedUser) {
                return false;
            }

            $item = $lockedUser
                ->cartItems()
                ->whereKey($cartItem)
                ->lockForUpdate()
                ->first();

            if (!$item) {
                return false;
            }

            $item->delete();

            return true;
        },
        3
    );

    if (!$deleted) {
        return response()->json([
            'message' => 'المنتج غير موجود في السلة.',
        ], 404);
    }

    return response()->json([
        'message' => 'تمت إزالة المنتج من السلة.',
    ]);
}

    /**
     * Remove all items from the authenticated user's cart.
     */
    public function clear(
        Request $request
    ): JsonResponse {
        $user = $request->user();

        DB::transaction(
            function () use ($user): void {
                $lockedUser = User::query()
                    ->whereKey($user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedUser
                    ->cartItems()
                    ->delete();
            },
            3
        );

        return response()->json([
            'message' =>
                'تم تفريغ السلة.',
        ]);
    }

    /**
     * Calculate sellable inventory.
     *
     * stock = physical inventory, including reserved units.
     * reserved_stock = inventory reserved by pending orders.
     */
    private function availableStock(
        Product $product
    ): int {
        return max(
            0,
            (int) $product->stock -
            (int) $product->reserved_stock
        );
    }
}