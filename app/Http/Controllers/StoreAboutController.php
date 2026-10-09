<?php

namespace App\Http\Controllers;

use App\Models\Store;

class StoreAboutController extends Controller
{
    public function index()
    {
        $store = Store::query()->firstOrFail();

        return view('about', compact('store'));
    }
}