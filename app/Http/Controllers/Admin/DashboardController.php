<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Basic Statistics
        |--------------------------------------------------------------------------
        */

        $validOrders = Order::query()
            ->where('status', '!=', 'cancelled');

        $totalSales = (clone $validOrders)->sum('total');

        $totalOrders = (clone $validOrders)->count();

        $totalCustomers = User::query()
            ->whereHas('orders', function ($query) {
                $query->where('status', '!=', 'cancelled');
            })
            ->count();

        $totalProducts = Product::query()->count();

        $lowStockProducts = Product::query()
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Sales - Last 7 Days
        |--------------------------------------------------------------------------
        */

        $startDate = now()
            ->copy()
            ->startOfDay()
            ->subDays(6);

        $salesByDay = [];

        for ($i = 0; $i < 7; $i++) {

            $date = $startDate
                ->copy()
                ->addDays($i);

            $sales = Order::query()
                ->where('status', '!=', 'cancelled')
                ->whereDate(
                    'created_at',
                    $date->toDateString()
                )
                ->sum('total');

            $salesByDay[] = [
                'date' => $date,
                'sales' => (int) $sales,
            ];
        }

        $weeklySales = collect($salesByDay)->sum('sales');

        $maxDailySales = collect($salesByDay)->max('sales');


        /*
        |--------------------------------------------------------------------------
        | Latest Orders
        |--------------------------------------------------------------------------
        */

        $latestOrders = Order::query()
            ->with('user')
            ->latest('created_at')
            ->limit(4)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Best Selling Products
        |--------------------------------------------------------------------------
        |
        | هنا نستخدم OrderItem مباشرة لأن Product
        | ما عنده علاقة orderItems().
        |
        */

        $bestSellingProducts = OrderItem::query()
            ->selectRaw(
                'product_id, SUM(quantity) as sold_quantity, SUM(line_total) as dashboard_revenue'
            )
            ->whereHas('order', function ($query) {
                $query->where('status', '!=', 'cancelled');
            })
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('sold_quantity')
            ->limit(4)
            ->with('product')
            ->get()
            ->filter(function ($item) {
                return $item->product !== null;
            })
            ->map(function ($item) {

                $product = $item->product;

                $product->sold_quantity = (int) $item->sold_quantity;

                $product->dashboard_revenue = (int) $item->dashboard_revenue;

                return $product;
            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | Low Stock Products
        |--------------------------------------------------------------------------
        */

        $lowStock = Product::query()
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(4)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Currency
        |--------------------------------------------------------------------------
        */

        $currency = 'د.ع';


        /*
        |--------------------------------------------------------------------------
        | Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'salesByDay',
            'weeklySales',
            'maxDailySales',
            'latestOrders',
            'bestSellingProducts',
            'lowStock',
            'currency'
        ));
    }
}