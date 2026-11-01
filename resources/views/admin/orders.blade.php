@extends('admin.layout')

@section('title', 'الطلبات')
@section('page-title', 'الطلبات')
@section('page-description', 'إدارة ومتابعة جميع طلبات المتجر')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/orders.css') }}">
@endsection

@section('content')
<div class="orders-page">

    <div class="orders-stats">
        <div class="order-stat">
            <div class="order-stat-icon">🛒</div>
            <div class="order-stat-content">
                <div class="order-stat-label">إجمالي الطلبات</div>
                <div class="order-stat-value" id="statTotal">{{ number_format($totalOrders) }}</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">🧾</div>
            <div class="order-stat-content">
                <div class="order-stat-label">قيد المعالجة</div>
                <div class="order-stat-value" id="statProcessing">{{ number_format($processingOrders) }}</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">🚚</div>
            <div class="order-stat-content">
                <div class="order-stat-label">قيد الشحن</div>
                <div class="order-stat-value" id="statShipping">{{ number_format($shippingOrders) }}</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">✓</div>
            <div class="order-stat-content">
                <div class="order-stat-label">تم التوصيل</div>
                <div class="order-stat-value" id="statDelivered">{{ number_format($deliveredOrders) }}</div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}"
          class="orders-toolbar" id="ordersFilters">

        <div class="orders-search">
            <span class="orders-search-icon">⌕</span>
            <input
                type="text"
                name="search"
                id="ordersSearch"
                value="{{ $search ?? '' }}"
                placeholder="ابحث برقم الطلب أو اسم العميل أو الهاتف..."
                maxlength="100"
                autocomplete="off"
            >
        </div>

        <select class="orders-filter" name="status" id="ordersStatusFilter">
            <option value="">كل الحالات</option>
            <option value="pending" @selected(($currentStatus ?? '') === 'pending')>جديد</option>
            <option value="processing" @selected(($currentStatus ?? '') === 'processing')>قيد المعالجة</option>
            <option value="shipping" @selected(($currentStatus ?? '') === 'shipping')>قيد الشحن</option>
            <option value="delivered" @selected(($currentStatus ?? '') === 'delivered')>تم التوصيل</option>
            <option value="cancelled" @selected(($currentStatus ?? '') === 'cancelled')>ملغي</option>
        </select>

        <select class="orders-filter" name="date" id="ordersDateFilter">
            <option value="">كل التواريخ</option>
            <option value="today" @selected(($currentDate ?? '') === 'today')>اليوم</option>
            <option value="week" @selected(($currentDate ?? '') === 'week')>آخر 7 أيام</option>
            <option value="month" @selected(($currentDate ?? '') === 'month')>هذا الشهر</option>
        </select>

        <button type="button" class="orders-reset" id="ordersReset">
            إعادة ضبط
        </button>
    </form>

    <div class="orders-table-card" id="ordersTableCard">

        <div class="orders-table-header">
            <div class="orders-table-title">جميع الطلبات</div>
            <div class="orders-count" id="ordersCount">
                عدد النتائج: {{ number_format($orders->total()) }}
            </div>
        </div>

        <div class="orders-table-wrapper" id="ordersTableWrapper">

            @if($orders->isNotEmpty())
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>العميل</th>
                            <th>المنتجات</th>
                            <th>المجموع</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>

                    <tbody id="ordersTableBody">
                        @foreach($orders as $order)
                            @php
                                $statusLabels = [
                                    'pending' => 'جديد',
                                    'processing' => 'قيد المعالجة',
                                    'shipping' => 'قيد الشحن',
                                    'delivered' => 'تم التوصيل',
                                    'cancelled' => 'ملغي',
                                ];

                                $statusLabel = $statusLabels[$order->status] ?? $order->status;
                                $firstCharacter = mb_substr(trim($order->customer_name), 0, 1);
                            @endphp

                            <tr>
                                <td>
                                    <div class="order-number">#{{ $order->order_number }}</div>
                                </td>

                                <td>
                                    <div class="customer-cell">
                                        <div class="customer-avatar">{{ $firstCharacter }}</div>
                                        <div>
                                            <div class="customer-name">{{ $order->customer_name }}</div>
                                            <div class="customer-phone">{{ $order->customer_phone }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ number_format($order->items_count) }}
                                    {{ $order->items_count === 1 ? 'منتج' : 'منتجات' }}
                                </td>

                                <td>
                                    <div class="order-total">{{ number_format($order->total) }} د.ع</div>
                                </td>

                                <td>
                                    <div class="order-date">{{ $order->created_at->format('d-m-Y H:i') }}</div>
                                </td>

                                <td>
                                    <div class="status-wrapper">
                                        <button
                                            type="button"
                                            class="status-badge status-{{ $order->status }}"
                                            data-status-button="{{ $order->id }}"
                                            data-current-status="{{ $order->status }}"
                                            data-status-url="{{ route('admin.orders.status', $order) }}"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            aria-label="حالة الطلب {{ $order->order_number }}: {{ $statusLabel }}. اضغط لتغيير الحالة"
                                            onclick="toggleStatusMenu(this, event)"
                                        >
                                            <span class="status-main-label">{{ $statusLabel }}</span>
                                            <span class="status-action-hint">تغيير</span>
                                            <span class="status-chevron" aria-hidden="true">⌄</span>
                                        </button>

                                        <div class="status-menu" data-status-menu="{{ $order->id }}">
                                            @foreach($statusLabels as $statusKey => $label)
                                                <button
                                                    type="button"
                                                    data-status-option="{{ $statusKey }}"
                                                    class="{{ $order->status === $statusKey ? 'current' : '' }}"
                                                    onclick="changeOrderStatus(
                                                        '{{ $order->id }}',
                                                        '{{ route('admin.orders.status', $order) }}',
                                                        '{{ $statusKey }}',
                                                        this
                                                    )"
                                                    @disabled($order->status === $statusKey)
                                                >{{ $label }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="order-actions">
                                        <button
                                            type="button"
                                            class="order-action primary"
                                            data-show-url="{{ route('admin.orders.show', $order) }}"
                                            data-status-url="{{ route('admin.orders.status', $order) }}"
                                            onclick="openOrderModal(this)"
                                        >التفاصيل</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="orders-empty">
                    <div class="orders-empty-icon">📭</div>
                    <div class="orders-empty-title">لا توجد طلبات</div>
                    <div class="orders-empty-text">
                        لم يتم العثور على طلبات مطابقة للبحث أو الفلترة
                    </div>
                </div>
            @endif

        </div>

        <div class="orders-pagination" id="ordersPagination">
            @if($orders->hasPages())
                @for($page = 1; $page <= $orders->lastPage(); $page++)
                    <button
                        type="button"
                        class="ajax-page-button {{ $page === $orders->currentPage() ? 'active' : '' }}"
                        onclick="loadOrders({{ $page }})"
                    >{{ $page }}</button>
                @endfor
            @endif
        </div>

    </div>
</div>

<div class="order-modal-overlay" id="orderModal">
    <div class="order-modal">

        <div class="order-modal-header">
            <div class="order-modal-title" id="modalOrderNumber">تفاصيل الطلب</div>
            <button
                type="button"
                class="order-modal-close"
                aria-label="إغلاق"
                onclick="closeOrderModal()"
            >×</button>
        </div>

        <div class="order-modal-body" id="orderModalBody">
            <div class="modal-loading">جاري تحميل تفاصيل الطلب...</div>
        </div>

    </div>
</div>

<div class="order-toast" id="orderToast" role="status" aria-live="polite"></div>
@endsection

@section('scripts')
    <script src="{{ asset('js/admin/order.js') }}" defer></script>
@endsection