<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HomeController extends Controller
{
    private const CATEGORY_BATCH_SIZE = 8;

    private const PRODUCT_BATCH_SIZE = 8;

    private const FEATURED_BATCH_SIZE = 6;

    public function index()
    {
        $store = Store::query()->first();

        $storeAcceptingOrders = $store
            && $store->is_active
            && $store->accept_orders;

        $categories = Category::query()
            ->where('is_visible', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_visible', true);
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(self::CATEGORY_BATCH_SIZE)
            ->get();

        $products = $this->visibleProductsQuery()
            ->latest()
            ->limit(self::PRODUCT_BATCH_SIZE)
            ->get();

        $featuredProducts = $this->visibleProductsQuery()
            ->where('is_featured', true)
            ->latest()
            ->limit(self::FEATURED_BATCH_SIZE)
            ->get();

        $favoriteProductIds = $this->favoriteProductIds(
            $products->merge($featuredProducts)
        );

        return view('home', compact(
            'store',
            'storeAcceptingOrders',
            'categories',
            'products',
            'featuredProducts',
            'favoriteProductIds'
        ));
    }

    public function loadCategories(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1', 'max:10000'],
        ]);

        $page = (int) ($validated['page'] ?? 2);

        $categories = Category::query()
            ->where('is_visible', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_visible', true);
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(
                self::CATEGORY_BATCH_SIZE,
                ['*'],
                'page',
                $page
            );

        return response()->json([
            'items' => $categories->getCollection()
                ->map(function (Category $category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'icon' => $category->icon ?: '📦',
                        'products_count' => $category->products_count,
                        'url' => route('products.index', [
                            'category' => Crypt::encryptString(
                                (string) $category->id
                            ),
                        ]),
                    ];
                })
                ->values(),
            'has_more' => $categories->hasMorePages(),
            'next_page' => $categories->hasMorePages()
                ? $page + 1
                : null,
        ]);
    }

    public function loadProducts(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1', 'max:10000'],
            'type' => ['sometimes', 'string', 'in:all,featured'],
        ]);

        $page = (int) ($validated['page'] ?? 2);
        $type = $validated['type'] ?? 'all';

        $query = $this->visibleProductsQuery()
            ->when(
                $type === 'featured',
                fn ($query) => $query->where('is_featured', true)
            )
            ->latest();

        $perPage = $type === 'featured'
            ? self::FEATURED_BATCH_SIZE
            : self::PRODUCT_BATCH_SIZE;

        $products = $query->paginate(
            $perPage,
            ['*'],
            'page',
            $page
        );

        $store = Store::query()->first();

        $storeAcceptingOrders = $store
            && $store->is_active
            && $store->accept_orders;

        $favoriteIds = $this->favoriteProductIds(
            $products->getCollection()
        );

        return response()->json([
            'items' => $products->getCollection()
                ->map(function (Product $product) use (
                    $favoriteIds,
                    $storeAcceptingOrders
                ) {
                    $discount = $product->activeDiscount;

                    $finalPrice = $discount
                        ? $discount->discountedPrice()
                        : $product->price;

                    $oldPrice = $discount
                        ? $product->price
                        : $product->old_price;

                    $availableStock = max(
                        0,
                        (int) $product->stock
                        - (int) $product->reserved_stock
                    );

                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'category_name' => $product->category?->name
                            ?? 'بدون قسم',
                        'image_url' => $product->image_path
                            ? asset('storage/' . $product->image_path)
                            : null,
                        'icon' => $product->icon ?: '🛍️',
                        'url' => route('products.show', $product->id),
                        'price' => (float) $product->price,
                        'final_price' => (float) $finalPrice,
                        'old_price' => $oldPrice !== null
                            ? (float) $oldPrice
                            : null,
                        'discount' => $discount ? [
                            'type' => $discount->type,
                            'value' => (float) $discount->value,
                        ] : null,
                        'available_stock' => $availableStock,
                        'can_add_to_cart' => $availableStock > 0
                            && (bool) $storeAcceptingOrders,
                        'store_accepting_orders' => (bool) $storeAcceptingOrders,
                        'is_favorite' => isset($favoriteIds[$product->id]),
                        'favorite_store_url' => route(
                            'favorites.store',
                            $product
                        ),
                        'favorite_destroy_url' => route(
                            'favorites.destroy',
                            $product
                        ),
                        'login_url' => route('login'),
                    ];
                })
                ->values(),
            'has_more' => $products->hasMorePages(),
            'next_page' => $products->hasMorePages()
                ? $page + 1
                : null,
        ]);
    }

    private function visibleProductsQuery()
    {
        return Product::query()
            ->where('is_visible', true)
            ->with([
                'category',
                'activeDiscount',
            ]);
    }

    private function favoriteProductIds($products): array
    {
        if (
            ! auth()->check()
            || ! auth()->user()->hasVerifiedEmail()
        ) {
            return [];
        }

        $productIds = $products->pluck('id');

        if ($productIds->isEmpty()) {
            return [];
        }

        return auth()->user()
            ->favorites()
            ->whereIn('product_id', $productIds)
            ->pluck('product_id')
            ->mapWithKeys(fn ($id) => [$id => true])
            ->toArray();
    }
}
