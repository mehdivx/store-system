<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function success(
        Request $request,
        Order $order
    ): View {
        $order = $request->user()
            ->orders()
            ->whereKey($order->getKey())
            ->with('items')
            ->firstOrFail();

        return view('orders.success', [
            'order' => $order,
        ]);
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $allowedStatuses = [
            'pending',
            'processing',
            'shipping',
            'delivered',
            'cancelled',
        ];

        $status = $request->query('status');

        if (
            ! is_string($status)
            || ! in_array($status, $allowedStatuses, true)
        ) {
            $status = null;
        }

        $ordersQuery = $user->orders()
            ->with('items');

        if ($status !== null) {
            $ordersQuery->where(
                'status',
                $status
            );
        }

        $orders = $ordersQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $ordersCount = $user->orders()->count();

        $shippingCount = $user->orders()
            ->where('status', 'shipping')
            ->count();

        $deliveredCount = $user->orders()
            ->where('status', 'delivered')
            ->count();

        return view('orders', [
            'orders' => $orders,
            'ordersCount' => $ordersCount,
            'shippingCount' => $shippingCount,
            'deliveredCount' => $deliveredCount,
            'currentStatus' => $status,
        ]);
    }

    public function show(
        Request $request,
        Order $order
    ): View {
        $order = $request->user()
            ->orders()
            ->whereKey($order->getKey())
            ->with('items')
            ->firstOrFail();

        return view('order-details', [
            'order' => $order,
        ]);
    }
}