@extends('admin.layout')

@section('title', 'لوحة التحكم')

@section('page-title', 'لوحة التحكم')

@section('page-description', 'نظرة سريعة على أداء متجرك')

@section('styles')

<style>

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        position: relative;
        overflow: hidden;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-title {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .stat-value {
        color: #111827;
        font-size: 26px;
        font-weight: 800;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .stat-change {
        margin-top: 12px;
        font-size: 12px;
        color: #16a34a;
    }

    .stat-change.neutral {
        color: #6b7280;
    }

    .dashboard-columns {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(300px, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
    }

    .panel-header {
        min-height: 68px;
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .panel-header h2 {
        font-size: 16px;
        color: #111827;
    }

    .panel-header p {
        margin-top: 5px;
        font-size: 12px;
        color: #6b7280;
    }

    .panel-link {
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .panel-body {
        padding: 20px;
    }

    /* Sales */

    .sales-summary {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .sales-total {
        font-size: 25px;
        font-weight: 800;
        color: #111827;
    }

    .sales-period {
        color: #6b7280;
        font-size: 12px;
        margin-top: 5px;
    }

    .chart {
        height: 230px;
        display: flex;
        align-items: flex-end;
        gap: 12px;
        padding: 15px 5px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .chart-column {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }

    .chart-bar {
        width: min(42px, 75%);
        min-height: 10px;
        background: #2563eb;
        border-radius: 7px 7px 0 0;
        transition: height 0.4s ease;
    }

    .chart-label {
        color: #6b7280;
        font-size: 11px;
        white-space: nowrap;
    }

    /* Orders */

    .order-list {
        display: flex;
        flex-direction: column;
    }

    .order-item {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid #f0f1f3;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .order-number {
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .order-customer {
        margin-top: 5px;
        color: #6b7280;
        font-size: 12px;
    }

    .order-price {
        text-align: left;
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .order-date {
        margin-top: 5px;
        color: #9ca3af;
        font-size: 11px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        margin-top: 8px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .status.new {
        background: #eff6ff;
        color: #2563eb;
    }

    .status.processing {
        background: #fff7ed;
        color: #ea580c;
    }

    .status.shipping {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .status.delivered {
        background: #f0fdf4;
        color: #16a34a;
    }

    .status.cancelled {
        background: #fef2f2;
        color: #dc2626;
    }

    .status.neutral {
        background: #f3f4f6;
        color: #6b7280;
    }

    /* Bottom */

    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    /* Products */

    .product-row {
        display: grid;
        grid-template-columns: 44px 1fr auto;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #f0f1f3;
    }

    .product-row:last-child {
        border-bottom: 0;
    }

    .product-image {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }

    .product-sales {
        margin-top: 4px;
        font-size: 11px;
        color: #6b7280;
    }

    .product-revenue {
        font-size: 12px;
        font-weight: 800;
        color: #111827;
        text-align: left;
        white-space: nowrap;
    }

    /* Inventory */

    .inventory-row {
        padding: 14px 0;
        border-bottom: 1px solid #f0f1f3;
    }

    .inventory-row:last-child {
        border-bottom: 0;
    }

    .inventory-top {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 9px;
    }

    .inventory-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }

    .inventory-count {
        font-size: 11px;
        font-weight: 700;
        color: #dc2626;
        white-space: nowrap;
    }

    .inventory-progress {
        height: 7px;
        background: #f3f4f6;
        border-radius: 99px;
        overflow: hidden;
    }

    .inventory-progress span {
        display: block;
        height: 100%;
        background: #dc2626;
        border-radius: inherit;
    }

    .inventory-note {
        margin-top: 7px;
        font-size: 11px;
        color: #9ca3af;
    }

    .dashboard-empty {
        padding: 30px 10px;
        text-align: center;
        color: #9ca3af;
        font-size: 13px;
    }

    /* Responsive */

    @media (max-width: 1150px) {

        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-columns {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 700px) {

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .chart {
            gap: 6px;
        }

        .chart-bar {
            width: 60%;
        }

        .chart-label {
            font-size: 10px;
        }

        .panel-header {
            padding: 16px;
        }

        .panel-body {
            padding: 16px;
        }

        .order-item {
            padding: 14px 16px;
        }

        .product-row {
            grid-template-columns: 44px 1fr;
        }

        .product-revenue {
            grid-column: 2;
            text-align: right;
        }

    }

</style>

@endsection


@section('content')

    @php

        $currency = $currency ?? 'د.ع';

    @endphp


    <!-- Statistics -->

    <div class="dashboard-grid">

        <!-- Total Sales -->

        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        إجمالي المبيعات
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalSales ?? 0) }}
                    </div>

                </div>

                <div class="stat-icon">
                    د.ع
                </div>

            </div>

            <div class="stat-change neutral">
                إجمالي الطلبات غير الملغاة
            </div>

        </div>


        <!-- Total Orders -->

        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        إجمالي الطلبات
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalOrders ?? 0) }}
                    </div>

                </div>

                <div class="stat-icon">
                    ▤
                </div>

            </div>

            <div class="stat-change neutral">
                الطلبات غير الملغاة
            </div>

        </div>


        <!-- Customers -->

        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        العملاء
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalCustomers ?? 0) }}
                    </div>

                </div>

                <div class="stat-icon">
                    ♙
                </div>

            </div>

            <div class="stat-change neutral">
                العملاء الذين لديهم طلبات
            </div>

        </div>


        <!-- Products -->

        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        المنتجات
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalProducts ?? 0) }}
                    </div>

                </div>

                <div class="stat-icon">
                    □
                </div>

            </div>

            <div class="stat-change neutral">
                {{ number_format($lowStockProducts ?? 0) }}
                منتجات منخفضة المخزون
            </div>

        </div>

    </div>


    <!-- Sales + Orders -->

    <div class="dashboard-columns">

        <!-- Sales -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        المبيعات
                    </h2>

                    <p>
                        أداء المبيعات خلال آخر 7 أيام
                    </p>

                </div>

                <a
                    href="{{ url('/admin/orders') }}"
                    class="panel-link"
                >
                    عرض الطلبات
                </a>

            </div>


            <div class="panel-body">

                <div class="sales-summary">

                    <div>

                        <div class="sales-total">
                            {{ number_format($weeklySales ?? 0) }}
                            {{ $currency }}
                        </div>

                        <div class="sales-period">
                            إجمالي المبيعات خلال آخر 7 أيام
                        </div>

                    </div>

                </div>


                <div class="chart">

                    @forelse ($salesByDay ?? [] as $day)

                        @php

                            $maxSales = $maxDailySales ?? 0;

                            $height = $maxSales > 0
                                ? ($day['sales'] / $maxSales) * 100
                                : 0;

                        @endphp

                        <div class="chart-column">

                            <div
                                class="chart-bar"
                                style="
                                    height: {{ $day['sales'] > 0 ? max($height, 5) : 2 }}%;
                                "
                                title="{{ number_format($day['sales']) }} {{ $currency }}"
                            ></div>

                            <div class="chart-label">
                                {{ $day['date']->translatedFormat('l') }}
                            </div>

                        </div>

                    @empty

                        <div class="dashboard-empty" style="width:100%;">
                            لا توجد بيانات مبيعات حتى الآن
                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        <!-- Latest Orders -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        آخر الطلبات
                    </h2>

                    <p>
                        أحدث الطلبات في المتجر
                    </p>

                </div>

                <a
                    href="{{ url('/admin/orders') }}"
                    class="panel-link"
                >
                    الكل
                </a>

            </div>


            <div class="order-list">

                @forelse ($latestOrders ?? [] as $order)

                    @php

                        $statusClass = match ($order->status) {

                            'new' => 'new',

                            'processing' => 'processing',

                            'shipping' => 'shipping',

                            'delivered' => 'delivered',

                            'cancelled' => 'cancelled',

                            default => 'neutral',

                        };


                        $statusText = match ($order->status) {

                            'new' => 'جديد',

                            'processing' => 'قيد التجهيز',

                            'shipping' => 'قيد التوصيل',

                            'delivered' => 'تم التسليم',

                            'cancelled' => 'ملغي',

                            default => $order->status,

                        };

                    @endphp


                    <div class="order-item">

                        <div>

                            <div class="order-number">
                                #{{ $order->order_number }}
                            </div>

                            <div class="order-customer">
                                {{ $order->user?->name ?? 'عميل' }}
                            </div>

                            <span class="status {{ $statusClass }}">
                                {{ $statusText }}
                            </span>

                        </div>


                        <div>

                            <div class="order-price">
                                {{ number_format($order->total) }}
                                {{ $currency }}
                            </div>

                            <div class="order-date">
                                {{ $order->created_at?->diffForHumans() }}
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        لا توجد طلبات حتى الآن
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    <!-- Products + Inventory -->

    <div class="bottom-grid">

        <!-- Best Selling -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        الأكثر مبيعًا
                    </h2>

                    <p>
                        المنتجات الأعلى مبيعًا
                    </p>

                </div>

                <a
                    href="{{ url('/admin/products') }}"
                    class="panel-link"
                >
                    المنتجات
                </a>

            </div>


            <div class="panel-body">

                @forelse ($bestSellingProducts ?? [] as $product)

                    <div class="product-row">

                        <div class="product-image">

                            @if ($product->image_path)

                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                >

                            @else

                                {{ $product->icon ?? '📦' }}

                            @endif

                        </div>


                        <div>

                            <div class="product-name">
                                {{ $product->name }}
                            </div>

                            <div class="product-sales">

                                {{ number_format($product->sold_quantity ?? 0) }}

                                عملية بيع

                            </div>

                        </div>


                        <div class="product-revenue">

                            {{ number_format($product->dashboard_revenue ?? 0) }}

                            {{ $currency }}

                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        لا توجد مبيعات حتى الآن
                    </div>

                @endforelse

            </div>

        </div>


        <!-- Low Inventory -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        مخزون منخفض
                    </h2>

                    <p>
                        منتجات تحتاج إلى إعادة تخزين
                    </p>

                </div>

                <a
                    href="{{ url('/admin/inventory') }}"
                    class="panel-link"
                >
                    إدارة المخزون
                </a>

            </div>


            <div class="panel-body">

                @forelse ($lowStock ?? [] as $product)

                    @php

                        /*
                         * 20 قطعة تعتبر الحد المرجعي
                         * لحساب عرض شريط المخزون.
                         */

                        $inventoryPercentage = min(
                            100,
                            max(
                                5,
                                (($product->stock ?? 0) / 20) * 100
                            )
                        );

                    @endphp


                    <div class="inventory-row">

                        <div class="inventory-top">

                            <div class="inventory-name">
                                {{ $product->name }}
                            </div>

                            <div class="inventory-count">
                                {{ number_format($product->stock ?? 0) }}
                                قطع
                            </div>

                        </div>


                        <div class="inventory-progress">

                            <span
                                style="
                                    width: {{ $inventoryPercentage }}%;
                                "
                            ></span>

                        </div>


                        <div class="inventory-note">

                            @if (($product->stock ?? 0) <= 3)

                                المخزون منخفض جدًا

                            @else

                                المخزون منخفض

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        لا توجد منتجات منخفضة المخزون
                    </div>

                @endforelse

            </div>

        </div>

    </div>

@endsection