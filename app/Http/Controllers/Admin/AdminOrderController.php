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
use RuntimeException;
use Throwable;

class AdminOrderController extends Controller
{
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

    private const STATUS_LABELS = [
        'pending' => 'جديد',
        'processing' => 'قيد المعالجة',
        'shipping' => 'قيد الشحن',
        'delivered' => 'تم التوصيل',
        'cancelled' => 'ملغي',
    ];

    public function index(
        Request $request
    ): View|JsonResponse {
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

        if ($search !== null && $search !== '') {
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
            $baseQuery->where('status', $status);
        }

        if ($date !== null) {
            $now = now();

            if ($date === 'today') {
                $baseQuery->whereBetween('created_at', [
                    $now->copy()->startOfDay(),
                    $now->copy()->endOfDay(),
                ]);
            }

            if ($date === 'week') {
                $baseQuery->whereBetween('created_at', [
                    $now->copy()->subDays(6)->startOfDay(),
                    $now->copy()->endOfDay(),
                ]);
            }

            if ($date === 'month') {
                $baseQuery->whereBetween('created_at', [
                    $now->copy()->startOfMonth(),
                    $now->copy()->endOfMonth(),
                ]);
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
                            'order_number' => $order->order_number,
                            'customer_name' => $order->customer_name,
                            'customer_phone' => $order->customer_phone,

                            'customer_initial' => mb_substr(
                                trim($order->customer_name),
                                0,
                                1
                            ),

                            'items_count' => (int) $order->items_count,
                            'total' => (int) $order->total,

                            'created_at' => $order->created_at
                                ? $order->created_at->format('d-m-Y H:i')
                                : null,

                            'status' => $order->status,

                            'show_url' => route(
                                'admin.orders.show',
                                $order
                            ),

                            'status_url' => route(
                                'admin.orders.status',
                                $order
                            ),
                        ];
                    }
                ),

                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                ],
            ]);
        }

        return view('admin.orders', [
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'processingOrders' => $processingOrders,
            'shippingOrders' => $shippingOrders,
            'deliveredOrders' => $deliveredOrders,
            'search' => $search,
            'currentStatus' => $status,
            'currentDate' => $date,
        ]);
    }

    public function show(
        Request $request,
        Order $order
    ): JsonResponse {
        $order->load('items');

        return response()->json([
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'province' => $order->province,
            'city' => $order->city,
            'address' => $order->address,
            'notes' => $order->notes,
            'payment_method' => $order->payment_method,
            'status' => $order->status,
            'subtotal' => (int) $order->subtotal,
            'shipping_fee' => (int) $order->shipping_fee,
            'coupon_code' => $order->coupon_code,
            'coupon_discount' => (int) $order->coupon_discount,
            'total' => (int) $order->total,

            'created_at' => $order->created_at
                ? $order->created_at->format('Y-m-d H:i')
                : null,

            'items' => $order->items
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_name' => $item->product_name,
                        'product_sku' => $item->product_sku,
                        'product_image' => $item->product_image,
                        'unit_price' => (int) $item->unit_price,
                        'quantity' => (int) $item->quantity,
                        'line_total' => (int) $item->line_total,
                    ];
                })
                ->values(),
        ]);
    }
/**
 * Find the valid transition path between two order statuses.
 */
private function findStatusPath(
    string $from,
    string $to
): ?array {
    $queue = [[$from]];
    $visited = [$from => true];

    while ($queue !== []) {
        $path = array_shift($queue);
        $current = end($path);

        if ($current === $to) {
            return $path;
        }

        foreach (self::STATUS_TRANSITIONS[$current] ?? [] as $next) {
            if (isset($visited[$next])) {
                continue;
            }

            $visited[$next] = true;
            $queue[] = [...$path, $next];
        }
    }

    return null;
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
            $result = DB::transaction(
                function () use (
                    $order,
                    $requestedStatus
                ): array {
                    $lockedOrder = Order::query()
                        ->whereKey($order->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    $currentStatus = $lockedOrder->status;

                    if ($currentStatus === $requestedStatus) {
                        return [
                            'status' => $currentStatus,
                            'changed' => false,
                        ];
                    }

                    $allowedTransitions =
                        self::STATUS_TRANSITIONS[$currentStatus]
                        ?? [];

                    if (! in_array(
                        $requestedStatus,
                        $allowedTransitions,
                        true
                    )) {
                        return [
                            'invalid_transition' => true,
                            'current_status' => $currentStatus,
                        ];
                    }

                    if (
                        $currentStatus === 'pending' &&
                        $requestedStatus === 'processing'
                    ) {
                        $this->commitReservedInventory(
                            $lockedOrder
                        );
                    }

                    if ($requestedStatus === 'cancelled') {
                        if ($currentStatus === 'pending') {
                            $this->releaseReservedInventory(
                                $lockedOrder
                            );
                        } else {
                            $this->restoreOrderInventory(
                                $lockedOrder
                            );
                        }

                        $this->restoreCouponUsage(
                            $lockedOrder
                        );
                    }

                    $lockedOrder->update([
                        'status' => $requestedStatus,
                    ]);

                    return [
                        'status' => $requestedStatus,
                        'changed' => true,
                    ];
                },
                3
            );

           if ($result['invalid_transition'] ?? false) {
    $currentStatus = $result['current_status'];

    $currentLabel = self::STATUS_LABELS[$currentStatus]
        ?? $currentStatus;

    $requestedLabel = self::STATUS_LABELS[$requestedStatus]
        ?? $requestedStatus;

    $path = $this->findStatusPath(
        $currentStatus,
        $requestedStatus
    );

    if ($path !== null) {
        $pathLabels = array_map(
            fn (string $status): string =>
                self::STATUS_LABELS[$status] ?? $status,
            $path
        );

        $message = sprintf(
            'لا يمكن تغيير حالة الطلب من "%s" إلى "%s" مباشرة. المسار الصحيح: %s.',
            $currentLabel,
            $requestedLabel,
            implode(' ثم ', $pathLabels)
        );
    } else {
        $allowedTransitions =
            self::STATUS_TRANSITIONS[$currentStatus] ?? [];

        $allowedLabels = array_map(
            fn (string $status): string =>
                self::STATUS_LABELS[$status] ?? $status,
            $allowedTransitions
        );

        $message = sprintf(
            'لا يمكن تغيير حالة الطلب من "%s" إلى "%s".',
            $currentLabel,
            $requestedLabel
        );

        if ($allowedLabels !== []) {
            $message .= ' الحالات المتاحة التالية: '
                . implode('، ', $allowedLabels)
                . '.';
        } else {
            $message .= ' هذه الحالة نهائية ولا تسمح بانتقالات أخرى.';
        }
    }

    if ($request->expectsJson()) {
        return response()->json([
            'success' => false,
            'message' => $message,
            'status' => $currentStatus,
            'status_label' => $currentLabel,
            'requested_status' => $requestedStatus,
            'transition_path' => $path,
        ], 422);
    }

    return back()->withErrors([
        'order' => $message,
    ]);
}

            $status = $result['status'];

            $statusLabel =
                self::STATUS_LABELS[$status] ?? $status;

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,

                    'message' =>
                        'تم تغيير حالة الطلب إلى ' .
                        $statusLabel .
                        ' بنجاح.',

                    'status' => $status,
                    'status_label' => $statusLabel,
                ]);
            }

            return back()->with(
                'success',
                'تم تحديث حالة الطلب بنجاح.'
            );

        } catch (Throwable $e) {
            Log::error(
                'Admin order status update failed.',
                [
                    'order_id' => $order->id,
                    'user_id' => $request->user()?->id,
                    'requested_status' => $requestedStatus,
                    'exception' => $e,
                ]
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'تعذر تحديث حالة الطلب حالياً.',
                ], 500);
            }

            return back()->withErrors([
                'order' => 'تعذر تحديث حالة الطلب حالياً.',
            ]);
        }
    }

    /**
     * Aggregate order quantities by product.
     */
    private function orderQuantities(
        Order $order
    ) {
        return $order->items()
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('product_id')
            ->orderBy('product_id')
            ->get();
    }

    /**
     * Lock all existing products in ascending ID order.
     */
    private function lockProducts(
        $quantities,
        Order $order
    ) {
        if ($quantities->isEmpty()) {
            return collect();
        }

        if ($quantities->contains(
            fn ($item) => $item->product_id === null
        )) {
            throw new RuntimeException(
                "Order {$order->id} contains an item without a product."
            );
        }

        $productIds = $quantities
            ->pluck('product_id')
            ->unique()
            ->sort()
            ->values();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy(
                fn (Product $product) =>
                    (string) $product->getKey()
            );

        if ($products->count() !== $productIds->count()) {
            throw new RuntimeException(
                "One or more products for order {$order->id} no longer exist."
            );
        }

        return $products;
    }

    /**
     * Validate order quantities against a product collection.
     */
    private function validateProductQuantities(
        $quantities,
        $products,
        Order $order,
        bool $requireReservation
    ): void {
        foreach ($quantities as $item) {
            $product = $products->get(
                (string) $item->product_id
            );

            $quantity = (int) $item->total_quantity;

            if ($quantity < 1) {
                throw new RuntimeException(
                    "Invalid quantity in order {$order->id}."
                );
            }

            if ($requireReservation) {
                if (
                    (int) $product->reserved_stock < $quantity ||
                    (int) $product->stock < $quantity
                ) {
                    throw new RuntimeException(
                        "Insufficient stock or reservation for product {$product->id}."
                    );
                }

                continue;
            }

            if ((int) $product->reserved_stock < $quantity) {
                throw new RuntimeException(
                    "Insufficient reserved stock for product {$product->id}."
                );
            }
        }
    }

    /**
     * Convert a pending order's reservation into a stock deduction.
     */
    private function commitReservedInventory(
        Order $order
    ): void {
        $quantities = $this->orderQuantities($order);

        if ($quantities->isEmpty()) {
            return;
        }

        $products = $this->lockProducts(
            $quantities,
            $order
        );

        $this->validateProductQuantities(
            $quantities,
            $products,
            $order,
            true
        );

        foreach ($quantities as $item) {
            $product = $products->get(
                (string) $item->product_id
            );

            $quantity = (int) $item->total_quantity;

            $affectedRows = Product::query()
                ->whereKey($product->getKey())
                ->where('stock', '>=', $quantity)
                ->where('reserved_stock', '>=', $quantity)
                ->update([
                    'stock' => DB::raw(
                        'stock - ' . $quantity
                    ),

                    'reserved_stock' => DB::raw(
                        'reserved_stock - ' . $quantity
                    ),
                ]);

            if ($affectedRows !== 1) {
                throw new RuntimeException(
                    "Could not commit inventory for product {$product->id}."
                );
            }
        }
    }

    /**
     * Release a pending order's reservation without increasing stock.
     */
    private function releaseReservedInventory(
        Order $order
    ): void {
        $quantities = $this->orderQuantities($order);

        if ($quantities->isEmpty()) {
            return;
        }

        $products = $this->lockProducts(
            $quantities,
            $order
        );

        $this->validateProductQuantities(
            $quantities,
            $products,
            $order,
            false
        );

        foreach ($quantities as $item) {
            $product = $products->get(
                (string) $item->product_id
            );

            $quantity = (int) $item->total_quantity;

            $affectedRows = Product::query()
                ->whereKey($product->getKey())
                ->where('reserved_stock', '>=', $quantity)
                ->update([
                    'reserved_stock' => DB::raw(
                        'reserved_stock - ' . $quantity
                    ),
                ]);

            if ($affectedRows !== 1) {
                throw new RuntimeException(
                    "Could not release reservation for product {$product->id}."
                );
            }
        }
    }

    /**
     * Restore physical stock for processing/shipping orders.
     *
     * Note: this retains the existing policy that cancellation
     * at either status restores stock.
     */
    private function restoreOrderInventory(
        Order $order
    ): void {
        $quantities = $this->orderQuantities($order);

        if ($quantities->isEmpty()) {
            return;
        }

        $products = $this->lockProducts(
            $quantities,
            $order
        );

        foreach ($quantities as $item) {
            $product = $products->get(
                (string) $item->product_id
            );

            $quantity = (int) $item->total_quantity;

            if ($quantity < 1) {
                throw new RuntimeException(
                    "Invalid quantity in order {$order->id}."
                );
            }

            $product->increment(
                'stock',
                $quantity
            );
        }
    }

    
/**
 * Permanently delete coupon usage for a cancelled order.
 *
 * Must run inside the transaction in updateStatus().
 */
private function restoreCouponUsage(Order $order): void
{
    if ($order->coupon_id === null) {
        return;
    }

    $coupon = Coupon::query()
        ->whereKey($order->coupon_id)
        ->lockForUpdate()
        ->first();

    if ($coupon === null) {
        throw new RuntimeException(
            "Coupon {$order->coupon_id} for order {$order->id} does not exist."
        );
    }

    $usage = CouponUsage::query()
        ->where('order_id', $order->id)
        ->lockForUpdate()
        ->first();

    if ($usage === null) {
        return;
    }

    /*
     * Delete the usage record permanently.
     * CouponUsage does not use SoftDeletes.
     */
    $usage->delete();

    /*
     * Decrement only when the counter is positive.
     * A zero counter must not prevent cancellation.
     */
    if ((int) $coupon->usage_count > 0) {
        $affectedRows = Coupon::query()
            ->whereKey($coupon->getKey())
            ->where('usage_count', '>', 0)
            ->decrement('usage_count');

        if ($affectedRows !== 1) {
            throw new RuntimeException(
                "Could not decrement usage count for coupon {$coupon->id}."
            );
        }
    }
}

}