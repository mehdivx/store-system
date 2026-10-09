@extends('admin.layout')

@section('title', 'الطلبات')
@section('page-title', 'الطلبات')
@section('page-description', 'إدارة ومتابعة جميع طلبات المتجر')

@section('styles')

<style>
    .orders-page {
        padding-bottom: 30px;
    }

    /* =========================================================
       TOAST
    ========================================================= */

    .order-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 10000;

        background: #171717;
        color: #fff;

        padding: 13px 18px;
        border-radius: 10px;

        font-size: 12px;
        font-weight: 700;

        box-shadow: 0 10px 30px rgba(0,0,0,.18);

        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;

        transition: .25s;
    }

    .order-toast.show {
        opacity: 1;
        transform: translateY(0);
    }


    /* =========================================================
       STATS
    ========================================================= */

    .orders-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .order-stat {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 18px;

        display: flex;
        align-items: center;
        gap: 14px;

        transition: .2s;
    }

    .order-stat-icon {
        width: 44px;
        height: 44px;

        border-radius: 12px;
        background: #f5f5f5;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 20px;
        flex-shrink: 0;
    }

    .order-stat-content {
        min-width: 0;
    }

    .order-stat-label {
        color: #777;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .order-stat-value {
        font-size: 23px;
        font-weight: 800;
        color: #171717;

        transition: .2s;
    }


    /* =========================================================
       TOOLBAR
    ========================================================= */

    .orders-toolbar {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;

        padding: 16px;
        margin-bottom: 16px;

        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .orders-search {
        position: relative;

        flex: 1;
        min-width: 230px;
    }

    .orders-search input {
        width: 100%;
        height: 44px;

        border: 1px solid #ddd;
        border-radius: 9px;

        padding: 0 40px 0 13px;

        font-family: inherit;
        font-size: 13px;

        outline: none;
        box-sizing: border-box;

        transition: .2s;
    }

    .orders-search input:focus {
        border-color: #999;
        box-shadow: 0 0 0 3px rgba(0,0,0,.04);
    }

    .orders-search-icon {
        position: absolute;

        right: 13px;
        top: 50%;

        transform: translateY(-50%);

        color: #888;
        font-size: 15px;

        pointer-events: none;
    }

    .orders-filter {
        height: 44px;
        min-width: 160px;

        border: 1px solid #ddd;
        border-radius: 9px;

        padding: 0 12px;

        font-family: inherit;
        font-size: 13px;

        background: #fff;
        outline: none;

        cursor: pointer;
    }

    .orders-filter:focus {
        border-color: #999;
    }

    .orders-reset {
        height: 44px;

        padding: 0 15px;

        border: 1px solid #ddd;
        background: #fff;

        border-radius: 9px;

        font-family: inherit;
        font-size: 12px;
        font-weight: 700;

        cursor: pointer;

        transition: .2s;
    }

    .orders-reset:hover {
        background: #f5f5f5;
    }


    /* =========================================================
       TABLE
    ========================================================= */

    .orders-table-card {
        background: #fff;

        border: 1px solid #e8e8e8;
        border-radius: 14px;

        overflow: hidden;
    }

    .orders-table-header {
        padding: 18px 20px;

        border-bottom: 1px solid #eee;

        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .orders-table-title {
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .orders-count {
        font-size: 12px;
        color: #777;
    }

    .orders-table-wrapper {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        min-width: 900px;

        border-collapse: collapse;
    }

    .orders-table th {
        background: #fafafa;

        color: #777;

        font-size: 11px;
        font-weight: 700;

        text-align: right;

        padding: 13px 16px;

        border-bottom: 1px solid #eee;

        white-space: nowrap;
    }

    .orders-table td {
        padding: 15px 16px;

        border-bottom: 1px solid #f0f0f0;

        font-size: 12px;
        color: #333;

        vertical-align: middle;
    }

    .orders-table tbody tr {
        transition: .15s;
    }

    .orders-table tbody tr:hover {
        background: #fcfcfc;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }


    /* =========================================================
       ORDER NUMBER
    ========================================================= */

    .order-number {
        font-size: 15px;
        font-weight: 900;

        color: #171717;

        white-space: nowrap;
    }


    /* =========================================================
       CUSTOMER
    ========================================================= */

    .customer-cell {
        display: flex;
        align-items: center;

        gap: 10px;

        min-width: 180px;
    }

    .customer-avatar {
        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: #f0f0f0;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 13px;
        font-weight: 800;

        color: #555;

        flex-shrink: 0;
    }

    .customer-name {
        font-size: 15px;
        font-weight: 800;

        color: #222;

        white-space: nowrap;
    }

    .customer-phone {
        color: #777;

        font-size: 12px;

        margin-top: 4px;

        direction: ltr;
        text-align: right;
    }


    /* =========================================================
       TOTAL
    ========================================================= */

    .order-total {
        font-size: 13px;

        font-weight: 800;

        color: #171717;

        white-space: nowrap;
    }

    .order-date {
        color: #666;

        white-space: nowrap;
    }


    /* =========================================================
       STATUS
    ========================================================= */

    .status-wrapper {
        position: relative;
        display: inline-block;
    }

    .status-badge {
        display: inline-flex;

        align-items: center;
        gap: 6px;

        height: 31px;

        padding: 0 11px;

        border-radius: 20px;

        font-size: 10px;
        font-weight: 800;

        white-space: nowrap;

        border: 0;

        cursor: pointer;

        font-family: inherit;

        transition: .15s;
    }

    .status-badge:hover {
        transform: translateY(-1px);
        filter: brightness(.97);
    }

    .status-badge::before {
        content: "";

        width: 6px;
        height: 6px;

        border-radius: 50%;

        background: currentColor;
    }

    .status-pending {
        background: #eef4ff;
        color: #4267b2;
    }

    .status-processing {
        background: #fff6df;
        color: #a36b00;
    }

    .status-shipping {
        background: #edf8f1;
        color: #26834b;
    }

    .status-delivered {
        background: #eaf7ed;
        color: #237a3b;
    }

    .status-cancelled {
        background: #fff0f0;
        color: #c33b3b;
    }


    /* =========================================================
       STATUS MENU
    ========================================================= */

    .status-menu {
        position: absolute;

        top: calc(100% + 7px);
        right: 0;

        min-width: 145px;

        background: #fff;

        border: 1px solid #e5e5e5;

        border-radius: 10px;

        padding: 5px;

        box-shadow: 0 12px 35px rgba(0,0,0,.14);

        z-index: 100;

        display: none;
    }

    .status-menu.open {
        display: block;
    }

    .status-menu button {
        width: 100%;

        border: 0;
        background: transparent;

        padding: 9px 10px;

        border-radius: 7px;

        text-align: right;

        font-family: inherit;
        font-size: 11px;
        font-weight: 700;

        cursor: pointer;

        color: #333;
    }

    .status-menu button:hover {
        background: #f5f5f5;
    }

    .status-menu button.current {
        background: #f3f3f3;
        font-weight: 800;
    }

    .status-menu button:disabled {
        opacity: .5;
        cursor: wait;
    }


    /* =========================================================
       ACTIONS
    ========================================================= */

    .order-actions {
        display: flex;
        gap: 6px;
    }

    .order-action {
        height: 31px;

        min-width: 34px;

        padding: 0 9px;

        border: 1px solid #ddd;

        border-radius: 7px;

        background: #fff;

        font-family: inherit;

        font-size: 11px;
        font-weight: 700;

        cursor: pointer;

        transition: .2s;

        white-space: nowrap;
    }

    .order-action:hover {
        background: #f5f5f5;
    }

    .order-action.primary {
        background: #171717;
        color: #fff;
        border-color: #171717;
    }

    .order-action.primary:hover {
        background: #333;
    }


    /* =========================================================
       EMPTY
    ========================================================= */

    .orders-empty {
        text-align: center;

        padding: 60px 20px;

        color: #777;
    }

    .orders-empty-icon {
        font-size: 36px;

        margin-bottom: 12px;
    }

    .orders-empty-title {
        font-size: 15px;

        font-weight: 800;

        color: #333;

        margin-bottom: 6px;
    }

    .orders-empty-text {
        font-size: 12px;
    }


    /* =========================================================
       LOADING
    ========================================================= */

    .orders-loading {
        opacity: .55;

        pointer-events: none;

        transition: opacity .15s;
    }


    /* =========================================================
       PAGINATION
    ========================================================= */

    .orders-pagination {
        padding: 18px 20px;

        border-top: 1px solid #eee;

        display: flex;

        justify-content: center;

        gap: 6px;
    }

    .ajax-page-button {
        min-width: 34px;
        height: 34px;

        border: 1px solid #ddd;

        background: #fff;

        border-radius: 7px;

        padding: 0 10px;

        font-family: inherit;

        font-size: 11px;

        font-weight: 700;

        cursor: pointer;
    }

    .ajax-page-button:hover {
        background: #f5f5f5;
    }

    .ajax-page-button.active {
        background: #171717;
        border-color: #171717;
        color: #fff;
    }

    .ajax-page-button:disabled {
        opacity: .4;
        cursor: default;
    }


    /* =========================================================
       MODAL
    ========================================================= */

    .order-modal-overlay {
        position: fixed;
        inset: 0;

        background: rgba(0, 0, 0, .45);

        display: none;

        align-items: center;
        justify-content: center;

        z-index: 9999;

        padding: 20px;
    }

    .order-modal {
        width: min(700px, 100%);

        max-height: 90vh;

        overflow-y: auto;

        background: #fff;

        border-radius: 16px;

        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .order-modal-header {
        padding: 18px 20px;

        border-bottom: 1px solid #eee;

        display: flex;

        align-items: center;

        justify-content: space-between;
    }

    .order-modal-title {
        font-size: 16px;

        font-weight: 800;

        color: #171717;
    }

    .order-modal-close {
        width: 34px;
        height: 34px;

        border: 1px solid #ddd;

        background: #fff;

        border-radius: 8px;

        cursor: pointer;

        font-size: 18px;

        display: flex;

        align-items: center;

        justify-content: center;
    }

    .order-modal-close:hover {
        background: #f5f5f5;
    }

    .order-modal-body {
        padding: 20px;
    }

    .detail-grid {
        display: grid;

        grid-template-columns: repeat(2, 1fr);

        gap: 12px;

        margin-bottom: 20px;
    }

    .detail-box {
        border: 1px solid #eee;

        border-radius: 10px;

        padding: 13px;
    }

    .detail-label {
        color: #888;

        font-size: 10px;

        margin-bottom: 6px;
    }

    .detail-value {
        color: #222;

        font-size: 12px;

        font-weight: 700;

        word-break: break-word;
    }

    .detail-section-title {
        font-size: 13px;

        font-weight: 800;

        margin-bottom: 10px;
    }

    .order-products {
        border: 1px solid #eee;

        border-radius: 10px;

        overflow: hidden;

        margin-bottom: 20px;
    }

    .order-product {
        display: flex;

        align-items: center;

        gap: 12px;

        padding: 12px;

        border-bottom: 1px solid #eee;
    }

    .order-product:last-child {
        border-bottom: none;
    }

    .order-product-icon {
        width: 42px;
        height: 42px;

        border-radius: 9px;

        background: #f5f5f5;

        display: flex;

        align-items: center;
        justify-content: center;

        font-size: 20px;

        flex-shrink: 0;

        overflow: hidden;
    }

    .order-product-icon img {
        width: 100%;
        height: 100%;

        object-fit: cover;
    }

    .order-product-info {
        flex: 1;

        min-width: 0;
    }

    .order-product-name {
        font-size: 12px;

        font-weight: 700;

        margin-bottom: 4px;
    }

    .order-product-meta {
        font-size: 10px;

        color: #888;
    }

    .order-product-price {
        font-size: 12px;

        font-weight: 800;

        white-space: nowrap;
    }

    .order-summary {
        border-top: 1px solid #eee;

        padding-top: 15px;
    }

    .summary-row {
        display: flex;

        justify-content: space-between;

        gap: 20px;

        font-size: 12px;

        margin-bottom: 9px;

        color: #666;
    }

    .summary-row.discount {
        color: #26834b;
    }

    .summary-row.total {
        color: #171717;

        font-size: 14px;

        font-weight: 800;

        margin-top: 12px;

        padding-top: 12px;

        border-top: 1px solid #eee;
    }

    .modal-loading {
        text-align: center;

        padding: 45px 20px;

        color: #777;

        font-size: 12px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1000px) {

        .orders-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {

        .orders-stats {
            grid-template-columns: 1fr;
        }

        .orders-toolbar {
            align-items: stretch;
        }

        .orders-search {
            width: 100%;
            min-width: 100%;
        }

        .orders-filter {
            width: 100%;
        }

        .orders-reset {
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .order-modal-overlay {
            padding: 10px;
        }

        .order-modal-body {
            padding: 15px;
        }
    }
</style>

@endsection

@section('content')

<div class="orders-page">

```
{{-- =====================================================
     STATS
====================================================== --}}

<div class="orders-stats">

    <div class="order-stat">

        <div class="order-stat-icon">
            🛒
        </div>

        <div class="order-stat-content">

            <div class="order-stat-label">
                إجمالي الطلبات
            </div>

            <div
                class="order-stat-value"
                id="statTotal"
            >
                {{ number_format($totalOrders) }}
            </div>

        </div>

    </div>


    <div class="order-stat">

        <div class="order-stat-icon">
            🧾
        </div>

        <div class="order-stat-content">

            <div class="order-stat-label">
                قيد المعالجة
            </div>

            <div
                class="order-stat-value"
                id="statProcessing"
            >
                {{ number_format($processingOrders) }}
            </div>

        </div>

    </div>


    <div class="order-stat">

        <div class="order-stat-icon">
            🚚
        </div>

        <div class="order-stat-content">

            <div class="order-stat-label">
                قيد الشحن
            </div>

            <div
                class="order-stat-value"
                id="statShipping"
            >
                {{ number_format($shippingOrders) }}
            </div>

        </div>

    </div>


    <div class="order-stat">

        <div class="order-stat-icon">
            ✓
        </div>

        <div class="order-stat-content">

            <div class="order-stat-label">
                تم التوصيل
            </div>

            <div
                class="order-stat-value"
                id="statDelivered"
            >
                {{ number_format($deliveredOrders) }}
            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     TOOLBAR
====================================================== --}}

<form
    method="GET"
    action="{{ route('admin.orders.index') }}"
    class="orders-toolbar"
    id="ordersFilters"
>

    <div class="orders-search">

        <span class="orders-search-icon">
            ⌕
        </span>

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


    <select
        class="orders-filter"
        name="status"
        id="ordersStatusFilter"
    >

        <option value="">
            كل الحالات
        </option>

        <option
            value="pending"
            @selected(($currentStatus ?? '') === 'pending')
        >
            جديد
        </option>

        <option
            value="processing"
            @selected(($currentStatus ?? '') === 'processing')
        >
            قيد المعالجة
        </option>

        <option
            value="shipping"
            @selected(($currentStatus ?? '') === 'shipping')
        >
            قيد الشحن
        </option>

        <option
            value="delivered"
            @selected(($currentStatus ?? '') === 'delivered')
        >
            تم التوصيل
        </option>

        <option
            value="cancelled"
            @selected(($currentStatus ?? '') === 'cancelled')
        >
            ملغي
        </option>

    </select>


    <select
        class="orders-filter"
        name="date"
        id="ordersDateFilter"
    >

        <option value="">
            كل التواريخ
        </option>

        <option
            value="today"
            @selected(($currentDate ?? '') === 'today')
        >
            اليوم
        </option>

        <option
            value="week"
            @selected(($currentDate ?? '') === 'week')
        >
            آخر 7 أيام
        </option>

        <option
            value="month"
            @selected(($currentDate ?? '') === 'month')
        >
            هذا الشهر
        </option>

    </select>


    <button
        type="button"
        class="orders-reset"
        id="ordersReset"
    >
        إعادة ضبط
    </button>

</form>


{{-- =====================================================
     TABLE
====================================================== --}}

<div
    class="orders-table-card"
    id="ordersTableCard"
>

    <div class="orders-table-header">

        <div class="orders-table-title">
            جميع الطلبات
        </div>

        <div
            class="orders-count"
            id="ordersCount"
        >
            عدد النتائج:
            {{ number_format($orders->total()) }}
        </div>

    </div>


    <div
        class="orders-table-wrapper"
        id="ordersTableWrapper"
    >

        @if($orders->isNotEmpty())

            <table class="orders-table">

                <thead>

                    <tr>

                        <th>
                            رقم الطلب
                        </th>

                        <th>
                            العميل
                        </th>

                        <th>
                            المنتجات
                        </th>

                        <th>
                            المجموع
                        </th>

                        <th>
                            التاريخ
                        </th>

                        <th>
                            الحالة
                        </th>

                        <th>
                            الإجراء
                        </th>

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

                            $statusLabel =
                                $statusLabels[$order->status]
                                ?? $order->status;

                            $firstCharacter =
                                mb_substr(
                                    trim($order->customer_name),
                                    0,
                                    1
                                );
                        @endphp

                        <tr>

                            <td>

                                <div class="order-number">
                                    #{{ $order->order_number }}
                                </div>

                            </td>


                            <td>

                                <div class="customer-cell">

                                    <div class="customer-avatar">
                                        {{ $firstCharacter }}
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            {{ $order->customer_name }}
                                        </div>

                                        <div class="customer-phone">
                                            {{ $order->customer_phone }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            <td>

                                {{ number_format($order->items_count) }}

                                @if($order->items_count === 1)
                                    منتج
                                @else
                                    منتجات
                                @endif

                            </td>


                            <td>

                                <div class="order-total">
                                    {{ number_format($order->total) }}
                                    د.ع
                                </div>

                            </td>


                            <td>

                                <div class="order-date">
                                    {{ $order->created_at->format('d-m-Y H:i') }}
                                </div>

                            </td>


                            <td>

                                <div class="status-wrapper">

                                    <button
                                        type="button"
                                        class="status-badge status-{{ $order->status }}"
                                        data-status-button="{{ $order->id }}"
                                        data-current-status="{{ $order->status }}"
                                        data-status-url="{{ route('admin.orders.status', $order) }}"
                                        onclick="toggleStatusMenu(this, event)"
                                    >
                                        {{ $statusLabel }}
                                    </button>

                                    <div
                                        class="status-menu"
                                        data-status-menu="{{ $order->id }}"
                                    >

                                        @foreach($statusLabels as $statusKey => $label)

                                            <button
                                                type="button"
                                                class="{{ $order->status === $statusKey ? 'current' : '' }}"
                                                onclick="changeOrderStatus(
                                                    '{{ $order->id }}',
                                                    '{{ route('admin.orders.status', $order) }}',
                                                    '{{ $statusKey }}',
                                                    this
                                                )"
                                                @disabled($order->status === $statusKey)
                                            >
                                                {{ $label }}
                                            </button>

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
                                    >
                                        التفاصيل
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="orders-empty">

                <div class="orders-empty-icon">
                    📭
                </div>

                <div class="orders-empty-title">
                    لا توجد طلبات
                </div>

                <div class="orders-empty-text">
                    لم يتم العثور على طلبات مطابقة للبحث أو الفلترة
                </div>

            </div>

        @endif

    </div>


    <div
        class="orders-pagination"
        id="ordersPagination"
    >

        @if($orders->hasPages())

            @for(
                $page = 1;
                $page <= $orders->lastPage();
                $page++
            )

                <button
                    type="button"
                    class="ajax-page-button {{ $page === $orders->currentPage() ? 'active' : '' }}"
                    onclick="loadOrders({{ $page }})"
                >
                    {{ $page }}
                </button>

            @endfor

        @endif

    </div>

</div>
```

</div>

{{-- =========================================================
ORDER DETAILS MODAL
========================================================= --}}

<div
    class="order-modal-overlay"
    id="orderModal"
>

```
<div class="order-modal">

    <div class="order-modal-header">

        <div
            class="order-modal-title"
            id="modalOrderNumber"
        >
            تفاصيل الطلب
        </div>

        <button
            type="button"
            class="order-modal-close"
            onclick="closeOrderModal()"
        >
            ×
        </button>

    </div>


    <div
        class="order-modal-body"
        id="orderModalBody"
    >

        <div class="modal-loading">
            جاري تحميل تفاصيل الطلب...
        </div>

    </div>

</div>
```

</div>

<div
    class="order-toast"
    id="orderToast"
></div>

@endsection

@section('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const ordersFilters =
        document.getElementById('ordersFilters');

    const ordersSearch =
        document.getElementById('ordersSearch');

    const ordersStatusFilter =
        document.getElementById('ordersStatusFilter');

    const ordersDateFilter =
        document.getElementById('ordersDateFilter');

    const ordersReset =
        document.getElementById('ordersReset');

    const ordersTableCard =
        document.getElementById('ordersTableCard');

    const ordersTableWrapper =
        document.getElementById('ordersTableWrapper');

    const ordersTableBody =
        document.getElementById('ordersTableBody');

    const ordersPagination =
        document.getElementById('ordersPagination');

    const ordersCount =
        document.getElementById('ordersCount');

    const statTotal =
        document.getElementById('statTotal');

    const statProcessing =
        document.getElementById('statProcessing');

    const statShipping =
        document.getElementById('statShipping');

    const statDelivered =
        document.getElementById('statDelivered');


    /*
    |--------------------------------------------------------------------------
    | Modal
    |--------------------------------------------------------------------------
    */

    const orderModal =
        document.getElementById('orderModal');

    const orderModalBody =
        document.getElementById('orderModalBody');

    const modalOrderNumber =
        document.getElementById('modalOrderNumber');

    const orderToast =
        document.getElementById('orderToast');


    /*
    |--------------------------------------------------------------------------
    | State
    |--------------------------------------------------------------------------
    */

    let searchTimer = null;

    let currentOrder = null;

    let currentStatusUrl = null;

    let currentPage = 1;

    let activeRequest = null;


    /*
    |--------------------------------------------------------------------------
    | Status Labels
    |--------------------------------------------------------------------------
    */

    const statusLabels = {
        pending: 'جديد',
        processing: 'قيد المعالجة',
        shipping: 'قيد الشحن',
        delivered: 'تم التوصيل',
        cancelled: 'ملغي'
    };


    /*
    |--------------------------------------------------------------------------
    | Format Money
    |--------------------------------------------------------------------------
    */

    function formatMoney(value) {

        return new Intl.NumberFormat('en-US')
            .format(Number(value || 0))
            + ' د.ع';
    }


    /*
    |--------------------------------------------------------------------------
    | Escape HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        if (
            value === null ||
            value === undefined
        ) {
            return '—';
        }

        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }


    /*
    |--------------------------------------------------------------------------
    | Toast
    |--------------------------------------------------------------------------
    */

    function showToast(message) {

        orderToast.textContent =
            message;

        orderToast.classList.add(
            'show'
        );

        setTimeout(() => {

            orderToast.classList.remove(
                'show'
            );

        }, 2500);
    }


    /*
    |--------------------------------------------------------------------------
    | Build URL
    |--------------------------------------------------------------------------
    */

    function buildOrdersUrl(page = 1) {

        const url =
            new URL(
                ordersFilters.action,
                window.location.origin
            );


        const search =
            ordersSearch.value.trim();

        const status =
            ordersStatusFilter.value;

        const date =
            ordersDateFilter.value;


        if (search !== '') {

            url.searchParams.set(
                'search',
                search
            );
        }


        if (status !== '') {

            url.searchParams.set(
                'status',
                status
            );
        }


        if (date !== '') {

            url.searchParams.set(
                'date',
                date
            );
        }


        if (page > 1) {

            url.searchParams.set(
                'page',
                page
            );
        }


        return url;
    }


    /*
    |--------------------------------------------------------------------------
    | Update Browser URL
    |--------------------------------------------------------------------------
    */

    function updateBrowserUrl(page = 1) {

        const url =
            buildOrdersUrl(page);

        window.history.replaceState(
            {},
            '',
            url.toString()
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Loading State
    |--------------------------------------------------------------------------
    */

    function setOrdersLoading(
        loading
    ) {

        if (loading) {

            ordersTableCard.classList.add(
                'orders-loading'
            );

        } else {

            ordersTableCard.classList.remove(
                'orders-loading'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Render Stats
    |--------------------------------------------------------------------------
    */

    function renderStats(stats) {

        statTotal.textContent =
            Number(stats.total || 0)
                .toLocaleString('en-US');

        statProcessing.textContent =
            Number(stats.processing || 0)
                .toLocaleString('en-US');

        statShipping.textContent =
            Number(stats.shipping || 0)
                .toLocaleString('en-US');

        statDelivered.textContent =
            Number(stats.delivered || 0)
                .toLocaleString('en-US');
    }


    /*
    |--------------------------------------------------------------------------
    | Render Empty
    |--------------------------------------------------------------------------
    */

    function renderEmpty() {

        ordersTableWrapper.innerHTML = `

            <div class="orders-empty">

                <div class="orders-empty-icon">
                    📭
                </div>

                <div class="orders-empty-title">
                    لا توجد طلبات
                </div>

                <div class="orders-empty-text">
                    لم يتم العثور على طلبات مطابقة للبحث أو الفلترة
                </div>

            </div>
        `;
    }


    /*
    |--------------------------------------------------------------------------
    | Render Orders
    |--------------------------------------------------------------------------
    */

    function renderOrders(orders) {

        if (
            !orders ||
            orders.length === 0
        ) {

            renderEmpty();

            return;
        }


        const rows =
            orders.map(order => {

                const label =
                    statusLabels[order.status]
                    ?? order.status;


                const itemText =
                    Number(order.items_count) === 1
                        ? 'منتج'
                        : 'منتجات';


                const menuButtons =
                    Object.entries(statusLabels)
                        .map(
                            ([statusKey, statusLabel]) => {

                                const isCurrent =
                                    order.status ===
                                    statusKey;


                                return `
                                    <button
                                        type="button"
                                        class="${isCurrent ? 'current' : ''}"
                                        onclick="changeOrderStatus(
                                            '${escapeHtml(order.id)}',
                                            '${escapeHtml(order.status_url)}',
                                            '${statusKey}',
                                            this
                                        )"
                                        ${isCurrent ? 'disabled' : ''}
                                    >
                                        ${statusLabel}
                                    </button>
                                `;
                            }
                        )
                        .join('');


                return `

                    <tr>

                        <td>

                            <div class="order-number">
                                #${escapeHtml(
                                    order.order_number
                                )}
                            </div>

                        </td>


                        <td>

                            <div class="customer-cell">

                                <div class="customer-avatar">
                                    ${escapeHtml(
                                        order.customer_initial
                                    )}
                                </div>

                                <div>

                                    <div class="customer-name">
                                        ${escapeHtml(
                                            order.customer_name
                                        )}
                                    </div>

                                    <div class="customer-phone">
                                        ${escapeHtml(
                                            order.customer_phone
                                        )}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            ${Number(
                                order.items_count
                            ).toLocaleString('en-US')}

                            ${itemText}

                        </td>


                        <td>

                            <div class="order-total">
                                ${formatMoney(order.total)}
                            </div>

                        </td>


                        <td>

                            <div class="order-date">
                                ${escapeHtml(
                                    order.created_at
                                )}
                            </div>

                        </td>


                        <td>

                            <div class="status-wrapper">

                                <button
                                    type="button"
                                    class="status-badge status-${escapeHtml(order.status)}"
                                    data-status-button="${escapeHtml(order.id)}"
                                    data-current-status="${escapeHtml(order.status)}"
                                    data-status-url="${escapeHtml(order.status_url)}"
                                    onclick="toggleStatusMenu(this, event)"
                                >
                                    ${escapeHtml(label)}
                                </button>


                                <div
                                    class="status-menu"
                                    data-status-menu="${escapeHtml(order.id)}"
                                >
                                    ${menuButtons}
                                </div>

                            </div>

                        </td>


                        <td>

                            <div class="order-actions">

                                <button
                                    type="button"
                                    class="order-action primary"
                                    data-show-url="${escapeHtml(order.show_url)}"
                                    data-status-url="${escapeHtml(order.status_url)}"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>

                            </div>

                        </td>

                    </tr>
                `;
            })
            .join('');


        ordersTableWrapper.innerHTML = `

            <table class="orders-table">

                <thead>

                    <tr>

                        <th>
                            رقم الطلب
                        </th>

                        <th>
                            العميل
                        </th>

                        <th>
                            المنتجات
                        </th>

                        <th>
                            المجموع
                        </th>

                        <th>
                            التاريخ
                        </th>

                        <th>
                            الحالة
                        </th>

                        <th>
                            الإجراء
                        </th>

                    </tr>

                </thead>

                <tbody id="ordersTableBody">
                    ${rows}
                </tbody>

            </table>
        `;
    }


    /*
    |--------------------------------------------------------------------------
    | Render Pagination
    |--------------------------------------------------------------------------
    */

    function renderPagination(
        pagination
    ) {

        if (
            !pagination ||
            pagination.last_page <= 1
        ) {

            ordersPagination.innerHTML = '';

            return;
        }


        let html = '';


        if (
            pagination.current_page > 1
        ) {

            html += `
                <button
                    type="button"
                    class="ajax-page-button"
                    onclick="loadOrders(
                        ${pagination.current_page - 1}
                    )"
                >
                    السابق
                </button>
            `;
        }


        for (
            let page = 1;
            page <= pagination.last_page;
            page++
        ) {

            html += `

                <button
                    type="button"
                    class="ajax-page-button ${
                        page === pagination.current_page
                            ? 'active'
                            : ''
                    }"
                    onclick="loadOrders(${page})"
                >
                    ${page}
                </button>
            `;
        }


        if (
            pagination.current_page <
            pagination.last_page
        ) {

            html += `
                <button
                    type="button"
                    class="ajax-page-button"
                    onclick="loadOrders(
                        ${pagination.current_page + 1}
                    )"
                >
                    التالي
                </button>
            `;
        }


        ordersPagination.innerHTML =
            html;
    }


    /*
    |--------------------------------------------------------------------------
    | Load Orders
    |--------------------------------------------------------------------------
    */

    async function loadOrders(
        page = 1
    ) {

        currentPage = page;


        if (activeRequest) {

            activeRequest.abort();
        }


        const url =
            buildOrdersUrl(page);


        updateBrowserUrl(page);

        setOrdersLoading(true);


        const controller =
            new AbortController();


        activeRequest =
            controller;


        try {

            const response =
                await fetch(
                    url.toString(),
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        credentials:
                            'same-origin',

                        signal:
                            controller.signal
                    }
                );


            if (!response.ok) {

                throw new Error(
                    'تعذر تحميل الطلبات.'
                );
            }


            const data =
                await response.json();


            renderStats(
                data.stats
            );


            renderOrders(
                data.orders.data
            );


            renderPagination(
                data.pagination
            );


            ordersCount.textContent =
                'عدد النتائج: ' +
                Number(
                    data.pagination.total || 0
                ).toLocaleString('en-US');


        } catch (error) {

            if (
                error.name ===
                'AbortError'
            ) {
                return;
            }


            console.error(error);


            showToast(
                'تعذر تحميل الطلبات حالياً.'
            );

        } finally {

            if (
                activeRequest ===
                controller
            ) {

                activeRequest =
                    null;

                setOrdersLoading(false);
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Live Search
    |--------------------------------------------------------------------------
    */

    ordersSearch.addEventListener(
        'input',
        function () {

            clearTimeout(
                searchTimer
            );


            searchTimer =
                setTimeout(
                    function () {

                        loadOrders(1);

                    },
                    350
                );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    ordersStatusFilter.addEventListener(
        'change',
        function () {

            loadOrders(1);
        }
    );


    ordersDateFilter.addEventListener(
        'change',
        function () {

            loadOrders(1);
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    ordersReset.addEventListener(
        'click',
        function () {

            ordersSearch.value =
                '';

            ordersStatusFilter.value =
                '';

            ordersDateFilter.value =
                '';


            /*
             * نخلي المؤشر داخل حقل البحث
             * بعد إعادة الضبط.
             */

            ordersSearch.focus();


            loadOrders(1);
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Status Menu
    |--------------------------------------------------------------------------
    */

    function toggleStatusMenu(
        button,
        event
    ) {

        event.stopPropagation();


        const orderId =
            button.dataset.statusButton;


        const menu =
            document.querySelector(
                `[data-status-menu="${CSS.escape(orderId)}"]`
            );


        if (!menu) {
            return;
        }


        document
            .querySelectorAll('.status-menu.open')
            .forEach(openMenu => {

                if (openMenu !== menu) {

                    openMenu.classList.remove(
                        'open'
                    );
                }
            });


        menu.classList.toggle(
            'open'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Change Status Directly
    |--------------------------------------------------------------------------
    */

    async function changeOrderStatus(
        orderId,
        statusUrl,
        newStatus,
        clickedButton
    ) {

        const menu =
            document.querySelector(
                `[data-status-menu="${CSS.escape(orderId)}"]`
            );


        const statusButton =
            document.querySelector(
                `[data-status-button="${CSS.escape(orderId)}"]`
            );


        if (!statusButton) {
            return;
        }


        const oldStatus =
            statusButton.dataset.currentStatus;


        if (
            oldStatus ===
            newStatus
        ) {

            return;
        }


        if (menu) {

            menu.querySelectorAll(
                'button'
            ).forEach(button => {

                button.disabled =
                    true;
            });
        }


        statusButton.disabled =
            true;


        try {

            const response =
                await fetch(
                    statusUrl,
                    {
                        method: 'PATCH',

                        headers: {
                            'Content-Type':
                                'application/json',

                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest',

                            'X-CSRF-TOKEN':
                                '{{ csrf_token() }}'
                        },

                        credentials:
                            'same-origin',

                        body:
                            JSON.stringify({
                                status:
                                    newStatus
                            })
                    }
                );


            const data =
                await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'تعذر تحديث حالة الطلب.'
                );
            }


            /*
             * إذا عندنا فلتر حالة حالياً
             * نعيد تحميل النتائج حتى يختفي
             * الطلب إذا لم يعد يطابق الفلتر.
             */

            if (
                ordersStatusFilter.value !== ''
            ) {

                showToast(
                    data.message ||
                    'تم تحديث حالة الطلب.'
                );

                await loadOrders(
                    currentPage
                );

                return;
            }


            /*
             * تحديث الحالة مباشرة بدون تحميل
             * البيانات من جديد.
             */

            statusButton.textContent =
                data.status_label;


            statusButton.className =
                'status-badge status-' +
                newStatus;


            statusButton.dataset.currentStatus =
                newStatus;


            if (menu) {

                menu.querySelectorAll(
                    'button'
                ).forEach(button => {

                    button.disabled =
                        false;

                    button.classList.remove(
                        'current'
                    );
                });


                const currentButton =
                    menu.querySelector(
                        `button[onclick*="'${newStatus}'"]`
                    );


                if (currentButton) {

                    currentButton.disabled =
                        true;

                    currentButton.classList.add(
                        'current'
                    );
                }


                menu.classList.remove(
                    'open'
                );
            }


            /*
             * الإحصائيات تتحدث مباشرة.
             *
             * نعيد طلب البيانات حتى تكون الأرقام
             * دقيقة تماماً بعد تغيير الحالة.
             */

            await loadOrders(
                currentPage
            );


            showToast(
                data.message ||
                'تم تحديث حالة الطلب بنجاح.'
            );


        } catch (error) {

            console.error(error);


            statusButton.dataset.currentStatus =
                oldStatus;


            showToast(
                error.message ||
                'تعذر تحديث حالة الطلب.'
            );


            if (menu) {

                menu.querySelectorAll(
                    'button'
                ).forEach(button => {

                    button.disabled =
                        false;
                });
            }


        } finally {

            statusButton.disabled =
                false;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Close Status Menus
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function () {

            document
                .querySelectorAll(
                    '.status-menu.open'
                )
                .forEach(menu => {

                    menu.classList.remove(
                        'open'
                    );
                });
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Modal
    |--------------------------------------------------------------------------
    */

    async function openOrderModal(
        button
    ) {

        const showUrl =
            button.dataset.showUrl;

        const statusUrl =
            button.dataset.statusUrl;


        currentStatusUrl =
            statusUrl;


        modalOrderNumber.textContent =
            'تفاصيل الطلب';


        orderModalBody.innerHTML = `

            <div class="modal-loading">
                جاري تحميل تفاصيل الطلب...
            </div>
        `;


        orderModal.style.display =
            'flex';

        document.body.style.overflow =
            'hidden';


        try {

            const response =
                await fetch(
                    showUrl,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        credentials:
                            'same-origin'
                    }
                );


            if (!response.ok) {

                throw new Error(
                    'تعذر تحميل تفاصيل الطلب.'
                );
            }


            const order =
                await response.json();


            currentOrder =
                order;


            renderOrderModal(
                order
            );


        } catch (error) {

            console.error(error);


            orderModalBody.innerHTML = `

                <div class="modal-loading">
                    تعذر تحميل تفاصيل الطلب حالياً.
                </div>
            `;


            showToast(
                'تعذر تحميل تفاصيل الطلب.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Render Modal
    |--------------------------------------------------------------------------
    */

    function renderOrderModal(
        order
    ) {

        const status =
            statusLabels[order.status]
            ?? order.status;


        modalOrderNumber.textContent =
            'تفاصيل الطلب #' +
            order.order_number;


        const paymentMethod =
            order.payment_method ===
            'cash_on_delivery'
                ? 'الدفع عند الاستلام'
                : order.payment_method;


        const notes =
            order.notes
                ? order.notes
                : 'لا توجد ملاحظات';


        const coupon =
            order.coupon_code
                ? escapeHtml(
                    order.coupon_code
                )
                : 'لا يوجد';


        const productsHtml =
            order.items.length
                ? order.items.map(
                    item => {

                        const imageHtml =
                            item.product_image
                                ? `
                                    <img
                                        src="${escapeHtml(
                                            '/storage/' +
                                            item.product_image
                                        )}"
                                        alt=""
                                        onerror="this.style.display='none'"
                                    >
                                `
                                : '📦';


                        return `

                            <div class="order-product">

                                <div class="order-product-icon">
                                    ${imageHtml}
                                </div>


                                <div class="order-product-info">

                                    <div class="order-product-name">
                                        ${escapeHtml(
                                            item.product_name
                                        )}
                                    </div>

                                    <div class="order-product-meta">

                                        الكمية:
                                        ${Number(
                                            item.quantity
                                        )}

                                        ×

                                        ${formatMoney(
                                            item.unit_price
                                        )}

                                        ${
                                            item.product_sku
                                                ? `
                                                    <br>
                                                    SKU:
                                                    ${escapeHtml(
                                                        item.product_sku
                                                    )}
                                                `
                                                : ''
                                        }

                                    </div>

                                </div>


                                <div class="order-product-price">

                                    ${formatMoney(
                                        item.line_total
                                    )}

                                </div>

                            </div>
                        `;

                    }
                ).join('')
                : `

                    <div class="modal-loading">
                        لا توجد منتجات مرتبطة بهذا الطلب.
                    </div>
                `;


        orderModalBody.innerHTML = `

            <div class="detail-grid">

                <div class="detail-box">

                    <div class="detail-label">
                        العميل
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            order.customer_name
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        رقم الهاتف
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            order.customer_phone
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        البريد الإلكتروني
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            order.customer_email
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        طريقة الدفع
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            paymentMethod
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        المحافظة / المدينة
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            [
                                order.province,
                                order.city
                            ]
                                .filter(Boolean)
                                .join(' - ')
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        العنوان
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            order.address
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        تاريخ الطلب
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            order.created_at
                        )}
                    </div>

                </div>


                <div class="detail-box">

                    <div class="detail-label">
                        الحالة
                    </div>

                    <div class="detail-value">
                        ${escapeHtml(
                            status
                        )}
                    </div>

                </div>

            </div>


            <div class="detail-section-title">
                المنتجات
            </div>


            <div class="order-products">

                ${productsHtml}

            </div>


            <div class="order-summary">

                <div class="summary-row">

                    <span>
                        المجموع الفرعي
                    </span>

                    <span>
                        ${formatMoney(
                            order.subtotal
                        )}
                    </span>

                </div>


                <div class="summary-row">

                    <span>
                        التوصيل
                    </span>

                    <span>
                        ${formatMoney(
                            order.shipping_fee
                        )}
                    </span>

                </div>


                <div class="summary-row discount">

                    <span>
                        الخصم
                        ${
                            order.coupon_code
                                ? `(${coupon})`
                                : ''
                        }
                    </span>

                    <span>
                        - ${formatMoney(
                            order.coupon_discount
                        )}
                    </span>

                </div>


                <div class="summary-row total">

                    <span>
                        الإجمالي
                    </span>

                    <span>
                        ${formatMoney(
                            order.total
                        )}
                    </span>

                </div>

            </div>


            <div
                class="detail-box"
                style="margin-top:20px;"
            >

                <div class="detail-label">
                    الملاحظات
                </div>

                <div class="detail-value">
                    ${escapeHtml(notes)}
                </div>

            </div>

        `;
    }


    /*
    |--------------------------------------------------------------------------
    | Close Modal
    |--------------------------------------------------------------------------
    */

    function closeOrderModal() {

        orderModal.style.display =
            'none';

        document.body.style.overflow =
            '';

        currentOrder =
            null;

        currentStatusUrl =
            null;
    }


    /*
    |--------------------------------------------------------------------------
    | ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key ===
                'Escape'
            ) {

                closeOrderModal();
            }
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Initial Search Focus
    |--------------------------------------------------------------------------
    */

    ordersSearch.focus();

</script>

@endsection
