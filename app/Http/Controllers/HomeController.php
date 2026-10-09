<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_visible', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_visible', true);
                },
            ])
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->where('is_visible', true)
            ->with([
                'category',
                'activeDiscount',
            ])
            ->latest()
            ->take(8)
            ->get();

        $featuredProducts = Product::query()
            ->where('is_visible', true)
            ->where('is_featured', true)
            ->with([
                'category',
                'activeDiscount',
            ])
            ->latest()
            ->take(6)
            ->get();

        $favoriteProductIds = [];

        if (
            auth()->check() &&
            auth()->user()->hasVerifiedEmail()
        ) {
            $favoriteProductIds = auth()->user()
                ->favorites()
                ->pluck('product_id')
                ->mapWithKeys(function ($productId) {
                    return [$productId => true];
                })
                ->toArray();
        }

        return view('home', compact(
            'categories',
            'products',
            'featuredProducts',
            'favoriteProductIds'
        ));
    }
}

