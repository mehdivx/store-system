<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class AdminOrderController extends Controller
{
    /**
     * Allowed order status transitions.
     */
    private const STATUS_TRANSITIONS = [
        'pending' => [
            'processing',
            'cancelled',
        ],

        'processing' => [
            'shipping',
            'cancelled',
        ],

        'shipping' => [
            'delivered',
            'cancelled',
        ],

        'delivered' => [],

        'cancelled' => [],
    ];

    /**
     * Order status labels.
     */
    private const STATUS_LABELS = [
        'pending' => 'جديد',
        'processing' => 'قيد المعالجة',
        'shipping' => 'قيد الشحن',
        'delivered' => 'تم التوصيل',
        'cancelled' => 'ملغي',
    ];

    public function index(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                'string',
                'in:pending,processing,shipping,delivered,cancelled',
            ],

            'date' => [
                'nullable',
                'string',
                'in:today,week,month',
            ],
        ]);

        $search = isset($validated['search'])
            ? trim($validated['search'])
            : null;

        $status = $validated['status'] ?? null;
        $date = $validated['date'] ?? null;

        $baseQuery = Order::query();

        if (
            $search !== null &&
            $search !== ''
        ) {
            $baseQuery->where(function ($query) use ($search) {
                $query
                    ->where(
                        'order_number',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'customer_name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'customer_phone',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        if ($status !== null) {
            $baseQuery->where(
                'status',
                $status
            );
        }

        if ($date !== null) {
            $now = now();

            if ($date === 'today') {
                $baseQuery->whereBetween(
                    'created_at',
                    [
                        $now->copy()->startOfDay(),
                        $now->copy()->endOfDay(),
                    ]
                );
            }

            if ($date === 'week') {
                $baseQuery->whereBetween(
                    'created_at',
                    [
                        $now->copy()
                            ->subDays(6)
                            ->startOfDay(),

                        $now->copy()->endOfDay(),
                    ]
                );
            }

            if ($date === 'month') {
                $baseQuery->whereBetween(
                    'created_at',
                    [
                        $now->copy()->startOfMonth(),
                        $now->copy()->endOfMonth(),
                    ]
                );
            }
        }

        $totalOrders = (clone $baseQuery)->count();

        $processingOrders = (clone $baseQuery)
            ->where('status', 'processing')
            ->count();

        $shippingOrders = (clone $baseQuery)
            ->where('status', 'shipping')
            ->count();

        $deliveredOrders = (clone $baseQuery)
            ->where('status', 'delivered')
            ->count();

        $orders = (clone $baseQuery)
            ->withCount('items')
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,

                'stats' => [
                    'total' => $totalOrders,
                    'processing' => $processingOrders,
                    'shipping' => $shippingOrders,
                    'delivered' => $deliveredOrders,
                ],

                'orders' => $orders->through(
                    function (Order $order) {
                        return [
                            'id' => $order->id,

                            'order_number' =>
                                $order->order_number,

                            'customer_name' =>
                                $order->customer_name,

                            'customer_phone' =>
                                $order->customer_phone,

                            'customer_initial' =>
                                mb_substr(
                                    trim($order->customer_name),
                                    0,
                                    1
                                ),

                            'items_count' =>
                                (int) $order->items_count,

                            'total' =>
                                (int) $order->total,

                            'created_at' =>
                                $order->created_at
                                    ? $order->created_at
                                        ->format('d-m-Y H:i')
                                    : null,

                            'status' =>
                                $order->status,

                            'show_url' =>
                                route(
                                    'admin.orders.show',
                                    $order
                                ),

                            'status_url' =>
                                route(
                                    'admin.orders.status',
                                    $order
                                ),
                        ];
                    }
                ),

                'pagination' => [
                    'current_page' =>
                        $orders->currentPage(),

                    'last_page' =>
                        $orders->lastPage(),

                    'per_page' =>
                        $orders->perPage(),

                    'total' =>
                        $orders->total(),
                ],
            ]);
        }

        return view('admin.orders', [
            'orders' =>
                $orders,

            'totalOrders' =>
                $totalOrders,

            'processingOrders' =>
                $processingOrders,

            'shippingOrders' =>
                $shippingOrders,

            'deliveredOrders' =>
                $deliveredOrders,

            'search' =>
                $search,

            'currentStatus' =>
                $status,

            'currentDate' =>
                $date,
        ]);
    }

    public function show(
        Request $request,
        Order $order
    ): JsonResponse {
        $order->load('items');

        return response()->json([
            'id' =>
                $order->id,

            'order_number' =>
                $order->order_number,

            'customer_name' =>
                $order->customer_name,

            'customer_email' =>
                $order->customer_email,

            'customer_phone' =>
                $order->customer_phone,

            'province' =>
                $order->province,

            'city' =>
                $order->city,

            'address' =>
                $order->address,

            'notes' =>
                $order->notes,

            'payment_method' =>
                $order->payment_method,

            'status' =>
                $order->status,

            'subtotal' =>
                (int) $order->subtotal,

            'shipping_fee' =>
                (int) $order->shipping_fee,

            'coupon_code' =>
                $order->coupon_code,

            'coupon_discount' =>
                (int) $order->coupon_discount,

            'total' =>
                (int) $order->total,

            'created_at' =>
                $order->created_at
                    ? $order->created_at->format(
                        'Y-m-d H:i'
                    )
                    : null,

            'items' =>
                $order->items
                    ->map(function ($item) {
                        return [
                            'id' =>
                                $item->id,

                            'product_name' =>
                                $item->product_name,

                            'product_sku' =>
                                $item->product_sku,

                            'product_image' =>
                                $item->product_image,

                            'unit_price' =>
                                (int) $item->unit_price,

                            'quantity' =>
                                (int) $item->quantity,

                            'line_total' =>
                                (int) $item->line_total,
                        ];
                    })
                    ->values(),
        ]);
    }

    public function updateStatus(
        Request $request,
        Order $order
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:pending,processing,shipping,delivered,cancelled',
            ],
        ]);

        $requestedStatus = $validated['status'];

        try {
            $result = DB::transaction(function () use (
                $order,
                $requestedStatus
            ) {
                /*
                 * Always lock the order first.
                 *
                 * This guarantees that two simultaneous admin
                 * requests cannot transition the same order based
                 * on the same old status.
                 */
                $lockedOrder = Order::query()
                    ->whereKey($order->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentStatus = $lockedOrder->status;

                /*
                 * Same status is treated as an idempotent request.
                 */
                if ($currentStatus === $requestedStatus) {
                    return [
                        'status' => $currentStatus,
                        'changed' => false,
                    ];
                }

                $allowedTransitions =
                    self::STATUS_TRANSITIONS[$currentStatus]
                    ?? [];

                if (
                    ! in_array(
                        $requestedStatus,
                        $allowedTransitions,
                        true
                    )
                ) {
                    return [
                        'invalid_transition' => true,
                        'current_status' => $currentStatus,
                    ];
                }

                /*
                 * Cancellation is a business operation, not merely
                 * a status update.
                 *
                 * The order was already deducted from inventory during
                 * checkout, so cancellation must restore the quantities.
                 */
                if ($requestedStatus === 'cancelled') {
                    $this->restoreOrderInventory($lockedOrder);

                    $this->restoreCouponUsage($lockedOrder);
                }

                $lockedOrder->update([
                    'status' => $requestedStatus,
                ]);

                return [
                    'status' => $requestedStatus,
                    'changed' => true,
                    'invalid_transition' => false,
                ];
            });

            if ($result['invalid_transition'] ?? false) {
                $currentStatus =
                    $result['current_status'];

                $currentLabel =
                    self::STATUS_LABELS[$currentStatus]
                    ?? $currentStatus;

                $message =
                    'لا يمكن تغيير حالة الطلب من "' .
                    $currentLabel .
                    '" إلى "' .
                    (self::STATUS_LABELS[$requestedStatus]
                        ?? $requestedStatus) .
                    '".';

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                        'status' => $currentStatus,
                        'status_label' => $currentLabel,
                    ], 422);
                }

                return back()->withErrors([
                    'order' => $message,
                ]);
            }

            $status = $result['status'];

            $statusLabel =
                self::STATUS_LABELS[$status]
                ?? $status;

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,

                    'message' =>
                        'تم تغيير حالة الطلب إلى ' .
                        $statusLabel .
                        ' بنجاح.',

                    'status' =>
                        $status,

                    'status_label' =>
                        $statusLabel,
                ]);
            }

            return back()->with(
                'success',
                'تم تحديث حالة الطلب بنجاح.'
            );
        } catch (Throwable $e) {
            Log::error('Admin order status update failed.', [
                'order_id' => $order->id,
                'user_id' => $request->user()?->id,
                'requested_status' => $requestedStatus,
                'exception' => $e,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'تعذر تحديث حالة الطلب حالياً.',
                ], 500);
            }

            return back()->withErrors([
                'order' =>
                    'تعذر تحديث حالة الطلب حالياً.',
            ]);
        }
    }

    /**
     * Restore stock consumed by an order.
     */
    private function restoreOrderInventory(Order $order): void
    {
        $items = $order->items()
            ->select([
                'id',
                'product_id',
                'quantity',
            ])
            ->orderBy('product_id')
            ->get();

        /*
         * Lock products in deterministic ID order.
         *
         * This reduces the chance of deadlocks when multiple
         * cancelled orders contain overlapping products.
         */
        $productIds = $items
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($productIds->isEmpty()) {
            return;
        }

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            if ($item->product_id === null) {
                continue;
            }

            $product = $products->get($item->product_id);

            /*
             * The product may have been permanently deleted.
             * We cannot restore stock to a product that no longer exists.
             */
            if ($product === null) {
                Log::warning(
                    'Could not restore inventory for cancelled order item.',
                    [
                        'order_id' => $order->id,
                        'order_item_id' => $item->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                    ]
                );

                continue;
            }

            $product->increment(
                'stock',
                (int) $item->quantity
            );
        }
    }

    /**
     * Release coupon usage consumed by the order.
     */
    private function restoreCouponUsage(Order $order): void
    {
        if ($order->coupon_id === null) {
            return;
        }

        /*
         * Lock coupon first so concurrent coupon operations cannot
         * modify its cached usage count at the same time.
         */
        $coupon = Coupon::query()
            ->whereKey($order->coupon_id)
            ->lockForUpdate()
            ->first();

        if ($coupon === null) {
            Log::warning(
                'Coupon not found while restoring cancelled order.',
                [
                    'order_id' => $order->id,
                    'coupon_id' => $order->coupon_id,
                ]
            );

            return;
        }

        $usage = CouponUsage::query()
            ->where('order_id', $order->id)
            ->lockForUpdate()
            ->first();

        if ($usage === null) {
            return;
        }

        /*
         * CouponUsage is a historical record of the redemption.
         * Soft-deleting it keeps the audit trail while releasing
         * the usage for business calculations.
         */
        $usage->delete();

        $coupon->usage_count = max(
            0,
            (int) $coupon->usage_count - 1
        );

        $coupon->save();
    }
}
