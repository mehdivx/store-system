<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = $request->user()
            ->favorites()
            ->with([
                'product.category',
                'product.activeDiscount',
            ])
            ->whereHas('product', function ($query) {
                $query->where('is_visible', true);
            })
            ->latest()
            ->paginate(12);

        return view('favorites', compact('favorites'));
    }

    public function store(
        Request $request,
        Product $product
    ): JsonResponse {
        if (! $product->is_visible) {
            return response()->json([
                'message' => 'هذا المنتج غير متاح حالياً.',
            ], 404);
        }

        $request->user()
            ->favorites()
            ->firstOrCreate([
                'product_id' => $product->id,
            ]);

        $favoriteCount = $request->user()
            ->favorites()
            ->count();

        return response()->json([
            'favorited' => true,
            'favorite_count' => $favoriteCount,
            'message' => 'تمت إضافة المنتج إلى المفضلة',
        ]);
    }

    public function destroy(
        Request $request,
        Product $product
    ): JsonResponse {
        $request->user()
            ->favorites()
            ->where('product_id', $product->id)
            ->delete();

        $favoriteCount = $request->user()
            ->favorites()
            ->count();

        return response()->json([
            'favorited' => false,
            'favorite_count' => $favoriteCount,
            'message' => 'تمت إزالة المنتج من المفضلة',
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->user()
            ->favorites()
            ->delete();

        return response()->json([
            'favorite_count' => 0,
            'message' => 'تمت إزالة جميع المنتجات من المفضلة',
        ]);
    }
}