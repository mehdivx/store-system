<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function terms(): View
    {
        $store = Store::query()->firstOrFail();

        return view('terms', [
            'store' => $store,
        ]);
    }

    public function privacy(): View
    {
        $store = Store::query()->firstOrFail();

        return view('privacy', [
            'store' => $store,
        ]);
    }
}