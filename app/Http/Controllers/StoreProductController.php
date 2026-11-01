<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => [
                'nullable',
                'in:newest,oldest,price-low,price-high,name',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $categoryId = $validated['category'] ?? null;
        $minPrice = $validated['min_price'] ?? null;
        $maxPrice = $validated['max_price'] ?? null;
        $sort = $validated['sort'] ?? 'newest';

        if (
            $minPrice !== null
            && $maxPrice !== null
            && $minPrice > $maxPrice
        ) {
            throw ValidationException::withMessages([
                'max_price' => 'السعر الأعلى يجب أن يكون أكبر من أو يساوي السعر الأدنى.',
            ]);
        }

        $categories = Category::query()
            ->where('is_visible', true)
            ->withCount([
                'products' => fn ($query) => $query
                    ->where('is_visible', true),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $selectedCategoryId = null;

        if ($categoryId !== null && $categoryId !== '') {
            // Support the existing encrypted category values, if any.
            if (! $categories->contains(
                fn ($category) => (string) $category->id === $categoryId
            )) {
                try {
                    $decryptedCategoryId = Crypt::decryptString($categoryId);
                } catch (DecryptException $exception) {
                    abort(404);
                }

                $categoryId = $decryptedCategoryId;
            }

            $selectedCategory = $categories->first(
                fn ($category) => (string) $category->id === (string) $categoryId
            );

            if (! $selectedCategory) {
                abort(404);
            }

            $selectedCategoryId = $selectedCategory->id;
        }

        $now = now();

        // Select at most one active discount per product.
        $activeDiscount = DB::table('discounts as d')
            ->select([
                'd.product_id',
                'd.type',
                'd.value',
            ])
            ->where('d.is_enabled', true)
            ->where('d.starts_at', '<=', $now)
            ->where('d.ends_at', '>=', $now)
            ->whereRaw(
                'd.id = (
                    SELECT d2.id
                    FROM discounts AS d2
                    WHERE d2.product_id = d.product_id
                      AND d2.is_enabled = ?
                      AND d2.starts_at <= ?
                      AND d2.ends_at >= ?
                    ORDER BY d2.starts_at DESC, d2.id DESC
                    LIMIT 1
                )',
                [true, $now, $now]
            );

        $effectivePrice = <<<'SQL'
CASE
    WHEN active_discounts.type = 'percentage'
        THEN ROUND(
            products.price
            - (products.price * active_discounts.value / 100)
        )
    WHEN active_discounts.type = 'fixed'
        THEN CASE
            WHEN products.price - active_discounts.value < 0 THEN 0
            ELSE products.price - active_discounts.value
        END
    ELSE products.price
END
SQL;

        $query = Product::query()
            ->where('products.is_visible', true)
            ->leftJoinSub(
                $activeDiscount,
                'active_discounts',
                fn ($join) => $join->on(
                    'active_discounts.product_id',
                    '=',
                    'products.id'
                )
            )
            ->select('products.*')
            ->selectRaw("({$effectivePrice}) AS effective_price")
            ->with(['category', 'activeDiscount']);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.description', 'like', "%{$search}%");
            });
        }

        if ($selectedCategoryId !== null) {
            $query->where(
                'products.category_id',
                $selectedCategoryId
            );
        }

        if ($minPrice !== null) {
            $query->whereRaw(
                "({$effectivePrice}) >= ?",
                [$minPrice]
            );
        }

        if ($maxPrice !== null) {
            $query->whereRaw(
                "({$effectivePrice}) <= ?",
                [$maxPrice]
            );
        }

        switch ($sort) {
            case 'price-low':
                $query->orderBy('effective_price')
                    ->orderBy('products.id');
                break;

            case 'price-high':
                $query->orderByDesc('effective_price')
                    ->orderBy('products.id');
                break;

            case 'name':
                $query->orderBy('products.name');
                break;

            case 'oldest':
                $query->oldest('products.created_at');
                break;

            default:
                $query->latest('products.created_at');
                break;
        }

        $products = $query->paginate(8)->withQueryString();

        $favoriteProductIds = [];

        if (auth()->check() && auth()->user()->hasVerifiedEmail()) {
            $favoriteProductIds = auth()->user()
                ->favorites()
                ->whereIn(
                    'product_id',
                    $products->getCollection()->pluck('id')
                )
                ->pluck('product_id')
                ->flip()
                ->toArray();
        }

        return view('products', compact(
            'products',
            'categories',
            'favoriteProductIds',
            'selectedCategoryId'
        ));
    }

    public function show($id)
    {
        $product = Product::query()
            ->where('id', $id)
            ->where('is_visible', true)
            ->with([
                'category',
                'activeDiscount',
            ])
            ->firstOrFail();

        $discount = $product->activeDiscount;

        $finalPrice = $discount
            ? $discount->discountedPrice($product->price)
            : $product->price;

        $oldPrice = $discount
            ? $product->price
            : $product->old_price;

        $relatedProducts = Product::query()
            ->where('is_visible', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->with([
                'category',
                'activeDiscount',
            ])
            ->latest()
            ->take(4)
            ->get();

        $isFavorite = auth()->check()
            ? auth()->user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists()
            : false;

        return view('product-details', compact(
            'product',
            'discount',
            'finalPrice',
            'oldPrice',
            'relatedProducts',
            'isFavorite'
        ));
    }
}
