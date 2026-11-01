
@extends('admin.layout')

@section('title', 'لوحة التحكم')

@section('page-title', 'لوحة التحكم')

@section('page-description', 'نظرة سريعة على أداء متجرك')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endsection

@section('content')

@php
    $currency = $currency ?? 'د.ع';
@endphp

{{-- Statistics --}}
<div class="dashboard-grid">

    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-title">إجمالي المبيعات</div>
                <div class="stat-value">
                    {{ number_format($totalSales ?? 0) }}
                </div>
            </div>
            <div class="stat-icon">د.ع</div>
        </div>
        <div class="stat-change neutral">
            إجمالي الطلبات غير الملغاة
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-title">إجمالي الطلبات</div>
                <div class="stat-value">
                    {{ number_format($totalOrders ?? 0) }}
                </div>
            </div>
            <div class="stat-icon">▤</div>
        </div>
        <div class="stat-change neutral">
            الطلبات غير الملغاة
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-title">العملاء</div>
                <div class="stat-value">
                    {{ number_format($totalCustomers ?? 0) }}
                </div>
            </div>
            <div class="stat-icon">♙</div>
        </div>
        <div class="stat-change neutral">
            العملاء الذين لديهم طلبات
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-title">المنتجات</div>
                <div class="stat-value">
                    {{ number_format($totalProducts ?? 0) }}
                </div>
            </div>
            <div class="stat-icon">□</div>
        </div>
        <div class="stat-change neutral">
            {{ number_format($lowStockProducts ?? 0) }}
            منتجات منخفضة المخزون
        </div>
    </div>

</div>

{{-- Sales and Latest Orders --}}
<div class="dashboard-columns">

    {{-- Sales --}}
    <div class="panel">

        <div class="panel-header">
            <div>
                <h2>المبيعات</h2>
                <p>أداء المبيعات خلال آخر 7 أيام</p>
            </div>

            <a
                href="{{ route('admin.orders.index') }}"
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

                        $barHeight = $day['sales'] > 0
                            ? max($height, 5)
                            : 2;
                    @endphp

                    <div class="chart-column">

                        <div
                            class="chart-bar"
                            style="height: {{ $barHeight }}%;"
                            title="{{ number_format($day['sales']) }} {{ $currency }}"
                        ></div>

                        <div class="chart-label">
                            {{ $day['date']->translatedFormat('l') }}
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty" style="width: 100%;">
                        لا توجد بيانات مبيعات حتى الآن
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Latest Orders --}}
    <div class="panel">

        <div class="panel-header">
            <div>
                <h2>آخر الطلبات</h2>
                <p>أحدث الطلبات في المتجر</p>
            </div>

            <a
                href="{{ route('admin.orders.index') }}"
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

{{-- Best Selling Products and Low Inventory --}}
<div class="bottom-grid">

    {{-- Best Selling --}}
    <div class="panel">

        <div class="panel-header">
            <div>
                <h2>الأكثر مبيعًا</h2>
                <p>المنتجات الأعلى مبيعًا</p>
            </div>

            <a
                href="{{ route('admin.products.index') }}"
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
                                loading="lazy"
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

    {{-- Low Inventory --}}
    <div class="panel">

        <div class="panel-header">
            <div>
                <h2>مخزون منخفض</h2>
                <p>منتجات تحتاج إلى إعادة تخزين</p>
            </div>

            <a
                href="{{ route('admin.inventory.index') }}"
                class="panel-link"
            >
                إدارة المخزون
            </a>
        </div>

        <div class="panel-body">

            @forelse ($lowStock ?? [] as $product)

                @php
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
                        <span style="width: {{ $inventoryPercentage }}%;"></span>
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
