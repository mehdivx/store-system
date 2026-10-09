<?php

namespace App\Http\Controllers;

use App\Models\Category;

class StoreCategoryController extends Controller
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

        return view('categories', compact('categories'));
    }
}