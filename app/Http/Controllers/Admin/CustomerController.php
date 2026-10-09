<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CustomerController extends Controller
{
    /**
     * Display customers.
     *
     * Active = verified email.
     * Purchases/orders = all orders except cancelled orders.
     */
    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'nullable',
                'string',
                'in:active,inactive',
            ],

            'orders' => [
                'nullable',
                'string',
                'in:orders,no-orders',
            ],
        ]);

        $search = trim($validated['q'] ?? '');
        $status = $validated['status'] ?? '';
        $ordersFilter = $validated['orders'] ?? '';

        $customerBase = User::query()
            ->whereHas('roles', function ($query) {
                $query->where('slug', 'customer');
            });

        $stats = [
            'total' => (clone $customerBase)->count(),

            'active' => (clone $customerBase)
                ->whereNotNull('email_verified_at')
                ->count(),

            'bought_today' => (clone $customerBase)
                ->whereHas('orders', function ($query) {
                    $query
                        ->where('status', '!=', 'cancelled')
                        ->whereDate('created_at', today());
                })
                ->count(),

            'repeat' => (clone $customerBase)
                ->whereHas(
                    'orders',
                    function ($query) {
                        $query->where('status', '!=', 'cancelled');
                    },
                    '>=',
                    2
                )
                ->count(),
        ];

        $customersQuery = (clone $customerBase)
            ->withCount([
                'orders as orders_count' => function ($query) {
                    $query->where('status', '!=', 'cancelled');
                },
            ])
            ->withSum([
                'orders as total_purchases' => function ($query) {
                    $query->where('status', '!=', 'cancelled');
                },
            ], 'total')
            ->withMax([
                'orders as last_order_at' => function ($query) {
                    $query->where('status', '!=', 'cancelled');
                },
            ], 'created_at');

        if ($search !== '') {
            $customersQuery->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'active') {
            $customersQuery->whereNotNull('email_verified_at');
        }

        if ($status === 'inactive') {
            $customersQuery->whereNull('email_verified_at');
        }

        if ($ordersFilter === 'orders') {
            $customersQuery->whereHas(
                'orders',
                function ($query) {
                    $query->where('status', '!=', 'cancelled');
                }
            );
        }

        if ($ordersFilter === 'no-orders') {
            $customersQuery->whereDoesntHave(
                'orders',
                function ($query) {
                    $query->where('status', '!=', 'cancelled');
                }
            );
        }

        $customers = $customersQuery
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return response()
            ->view('admin.customers', [
                'customers' => $customers,

                'stats' => $stats,

                'filters' => [
                    'q' => $search,
                    'status' => $status,
                    'orders' => $ordersFilter,
                ],
            ])
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, max-age=0'
            )
            ->header(
                'Pragma',
                'no-cache'
            )
            ->header(
                'Expires',
                '0'
            );
    }

    /**
     * Return one customer's details and latest orders.
     */
    public function show(User $customer): JsonResponse
    {
        /*
         * Only customer accounts may be accessed through this endpoint.
         *
         * Return 404 instead of exposing arbitrary user accounts.
         */
        abort_unless(
            $customer->hasRole('customer'),
            404
        );

        $orders = $customer
            ->orders()
            ->where('status', '!=', 'cancelled')
            ->latest('created_at')
            ->limit(3)
            ->get([
                'id',
                'order_number',
                'total',
                'created_at',
            ]);

        $ordersCount = $customer
            ->orders()
            ->where('status', '!=', 'cancelled')
            ->count();

        $totalPurchases = $customer
            ->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $lastOrder = $orders->first();

        $name = trim($customer->name);

        $initial = mb_substr(
            $name !== '' ? $name : 'م',
            0,
            1
        );

        return response()
            ->json([
                'customer' => [
                    'id' => $customer->id,

                    'name' =>
                        $name !== ''
                            ? $name
                            : 'مستخدم',

                    'email' =>
                        $customer->email,

                    'phone' =>
                        $customer->phone,

                    'initial' =>
                        $initial,

                    'orders_count' =>
                        $ordersCount,

                    'total_purchases' =>
                        number_format(
                            (int) $totalPurchases
                        ),

                    'last_order' =>
                        $lastOrder
                            ? Carbon::parse(
                                $lastOrder->created_at
                            )
                                ->locale('ar')
                                ->translatedFormat('j F Y')
                            : null,

                    'status' =>
                        $customer->email_verified_at
                            ? 'active'
                            : 'inactive',
                ],

                'orders' => $orders->map(
                    function ($order) {
                        return [
                            'id' =>
                                $order->id,

                            'order_number' =>
                                $order->order_number,

                            'total' =>
                                number_format(
                                    (int) $order->total
                                ),

                            'date' =>
                                Carbon::parse(
                                    $order->created_at
                                )
                                    ->locale('ar')
                                    ->translatedFormat(
                                        'j F Y'
                                    ),
                        ];
                    }
                )->values(),
            ])
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, max-age=0'
            )
            ->header(
                'Pragma',
                'no-cache'
            )
            ->header(
                'Expires',
                '0'
            );
    }
}