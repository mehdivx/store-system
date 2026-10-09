<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreOfferController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | المنتجات التي عليها عروض فعالة حاليًا
        |--------------------------------------------------------------------------
        */

        $query = Product::query()
            ->where('is_visible', true)
            ->whereHas('activeDiscount')
            ->with([
                'category',
                'activeDiscount',
            ]);


        /*
        |--------------------------------------------------------------------------
        | ترتيب العروض
        |--------------------------------------------------------------------------
        */

        switch ($request->input('sort')) {

            case 'price-low':

                $query->orderBy('price', 'asc');

                break;


            case 'price-high':

                $query->orderBy('price', 'desc');

                break;


            case 'name':

                $query->orderBy('name', 'asc');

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
            ->paginate(9)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | حالة المفضلة
        |--------------------------------------------------------------------------
        */

        $favoriteProductIds = auth()->check()
            ? auth()->user()
                ->favorites()
                ->whereIn(
                    'product_id',
                    $products->pluck('id')
                )
                ->pluck('product_id')
                ->flip()
                ->toArray()
            : [];


        /*
        |--------------------------------------------------------------------------
        | إرسال البيانات للواجهة
        |--------------------------------------------------------------------------
        */

        return view('offers', compact(
            'products',
            'favoriteProductIds'
        ));
    }
}