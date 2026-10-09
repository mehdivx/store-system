<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreProductController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | الأقسام الفعلية الموجودة بالمتجر
        |--------------------------------------------------------------------------
        */

        $categories = Category::query()
            ->where('is_visible', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_visible', true);
                },
            ])
            ->orderBy('sort_order')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | المنتجات
        |--------------------------------------------------------------------------
        */

        $query = Product::query()
            ->where('is_visible', true)
            ->with([
                'category',
                'activeDiscount',
            ]);


        /*
        |--------------------------------------------------------------------------
        | البحث
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhere(
                    'description',
                    'like',
                    '%' . $search . '%'
                );
            });
        }


        /*
        |--------------------------------------------------------------------------
        | فلترة القسم
        |--------------------------------------------------------------------------
        */

        if ($request->filled('category')) {

            $categoryId = trim(
                $request->input('category')
            );

            $category = Category::query()
                ->where('is_visible', true)
                ->whereKey($categoryId)
                ->firstOrFail();

            $query->where(
                'category_id',
                $category->id
            );
        }


        /*
        |--------------------------------------------------------------------------
        | الترتيب
        |--------------------------------------------------------------------------
        */

        switch ($request->input('sort')) {

            case 'price-low':

                $query->orderBy(
                    'price',
                    'asc'
                );

                break;


            case 'price-high':

                $query->orderBy(
                    'price',
                    'desc'
                );

                break;


            case 'name':

                $query->orderBy(
                    'name',
                    'asc'
                );

                break;


            case 'oldest':

                $query->oldest();

                break;


            case 'newest':
            default:

                $query->latest();

                break;
        }


        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $products = $query
            ->paginate(8)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | حالة المفضلة للمنتجات
        |--------------------------------------------------------------------------
        */

        $favoriteProductIds = auth()->check()
            ? auth()->user()
                ->favorites()
                ->pluck('product_id')
                ->flip()
                ->toArray()
            : [];


        /*
        |--------------------------------------------------------------------------
        | إرسال البيانات للواجهة
        |--------------------------------------------------------------------------
        */

        return view('products', compact(
            'products',
            'categories',
            'favoriteProductIds'
        ));
    }


    public function show($id)
    {
        /*
        |--------------------------------------------------------------------------
        | المنتج
        |--------------------------------------------------------------------------
        */

        $product = Product::query()
            ->where('id', $id)
            ->where('is_visible', true)
            ->with([
                'category',
                'activeDiscount',
            ])
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | السعر
        |--------------------------------------------------------------------------
        */

        $discount = $product->activeDiscount;

        $finalPrice = $discount
            ? $discount->discountedPrice(
                $product->price
            )
            : $product->price;

        $oldPrice = $discount
            ? $product->price
            : $product->old_price;


        /*
        |--------------------------------------------------------------------------
        | المنتجات المشابهة
        |--------------------------------------------------------------------------
        */

        $relatedProducts = Product::query()
            ->where('is_visible', true)
            ->where(
                'id',
                '!=',
                $product->id
            )
            ->where(
                'category_id',
                $product->category_id
            )
            ->with([
                'category',
                'activeDiscount',
            ])
            ->latest()
            ->take(4)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | حالة المفضلة للمنتج الحالي
        |--------------------------------------------------------------------------
        */

        $isFavorite = auth()->check()
            ? auth()->user()
                ->favorites()
                ->where(
                    'product_id',
                    $product->id
                )
                ->exists()
            : false;


        /*
        |--------------------------------------------------------------------------
        | إرسال البيانات للواجهة
        |--------------------------------------------------------------------------
        */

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