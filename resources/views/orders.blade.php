
@extends('layouts.app')

@section('title', 'الطلبات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/orders.css') }}">
@endpush

@section('content')

<div class="orders-page">

    <!-- Header -->
    <div class="orders-header">

        <div>
            <span class="header-badge">
                حسابي
            </span>

            <h1>
                طلباتي
            </h1>

            <p>
                تابع جميع طلباتك وحالة كل طلب
            </p>
        </div>

        <a
            href="{{ route('profile') }}"
            class="back-link"
        >
            ← العودة إلى حسابي
        </a>

    </div>

    <!-- Orders Summary -->
    <div class="orders-summary">

        <div class="summary-card">
            <div class="summary-icon">
                📦
            </div>

            <div>
                <strong>{{ $ordersCount }}</strong>
                <span>إجمالي الطلبات</span>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                🚚
            </div>

            <div>
                <strong>{{ $shippingCount }}</strong>
                <span>قيد التوصيل</span>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                ✓
            </div>

            <div>
                <strong>{{ $deliveredCount }}</strong>
                <span>تم التسليم</span>
            </div>
        </div>

    </div>

    <!-- Toolbar -->
    <div class="orders-toolbar">

        <div>
            <h2>جميع الطلبات</h2>

            <span>
                @if ($orders->total() === 1)
                    طلب واحد
                @else
                    {{ number_format($orders->total()) }} طلب
                @endif
            </span>
        </div>

        <form
            method="GET"
            action="{{ route('orders.index') }}"
        >

            <select
                name="status"
                id="statusFilter"
                onchange="this.form.submit()"
            >

                <option
                    value=""
                    @selected(empty($currentStatus))
                >
                    كل الطلبات
                </option>

                <option
                    value="pending"
                    @selected($currentStatus === 'pending')
                >
                    قيد الانتظار
                </option>

                <option
                    value="processing"
                    @selected($currentStatus === 'processing')
                >
                    قيد التجهيز
                </option>

                <option
                    value="shipping"
                    @selected($currentStatus === 'shipping')
                >
                    قيد التوصيل
                </option>

                <option
                    value="delivered"
                    @selected($currentStatus === 'delivered')
                >
                    تم التسليم
                </option>

                <option
                    value="cancelled"
                    @selected($currentStatus === 'cancelled')
                >
                    ملغي
                </option>

            </select>

        </form>

    </div>

    @if ($orders->count())

        <!-- Orders List -->
        <div class="orders-list">

            @foreach ($orders as $order)

                @php
                    $statusData = match ($order->status) {

                        'pending' => [
                            'label' => 'قيد الانتظار',
                            'class' => 'pending',
                            'message' => 'بانتظار معالجة الطلب',
                        ],

                        'processing' => [
                            'label' => 'قيد التجهيز',
                            'class' => 'processing',
                            'message' => 'جاري تجهيز طلبك',
                        ],

                        'shipping' => [
                            'label' => 'قيد التوصيل',
                            'class' => 'shipping',
                            'message' => 'الطلب في طريقه إليك',
                        ],

                        'delivered' => [
                            'label' => 'تم التسليم',
                            'class' => 'delivered',
                            'message' => 'تم تسليم الطلب بنجاح',
                        ],

                        'cancelled' => [
                            'label' => 'ملغي',
                            'class' => 'cancelled',
                            'message' => 'تم إلغاء هذا الطلب',
                        ],

                        default => [
                            'label' => $order->status,
                            'class' => 'processing',
                            'message' => 'حالة الطلب',
                        ],
                    };
                @endphp

                <div class="order-card">

                    <div class="order-top">

                        <div>
                            <span class="order-label">
                                رقم الطلب
                            </span>

                            <h3>
                                #{{ $order->order_number }}
                            </h3>
                        </div>

                        <span class="status {{ $statusData['class'] }}">
                            {{ $statusData['label'] }}
                        </span>

                    </div>

                    <div class="order-info">

                        <div>
                            <span>تاريخ الطلب</span>

                            <strong>
                                {{ $order->created_at->format('d/m/Y') }}
                            </strong>
                        </div>

                        <div>
                            <span>المنتجات</span>

                            <strong>
                                {{ $order->items->sum('quantity') }}
                                {{ $order->items->sum('quantity') === 1 ? 'منتج' : 'منتجات' }}
                            </strong>
                        </div>

                        <div>
                            <span>المجموع</span>

                            <strong>
                                {{ number_format($order->total) }}
                                د.ع
                            </strong>
                        </div>

                    </div>

                    <div class="order-bottom">

                        <span>
                            {{ $statusData['message'] }}
                        </span>

                        <a href="{{ route('orders.show', $order) }}">
                            عرض التفاصيل
                            <b>←</b>
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- Pagination -->
        @if ($orders->hasPages())

            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>

        @endif

    @else

        <!-- Empty State -->
        <div class="empty-orders">

            <div class="empty-icon">
                📦
            </div>

            <h2>
                @if ($currentStatus)
                    لا توجد طلبات بهذه الحالة
                @else
                    لا توجد طلبات
                @endif
            </h2>

            <p>
                @if ($currentStatus)
                    لم نعثر على طلبات بالحالة المحددة
                @else
                    لم تقم بإنشاء أي طلب حتى الآن
                @endif
            </p>

            @if ($currentStatus)

                <a href="{{ route('orders.index') }}">
                    عرض جميع الطلبات
                </a>

            @else

                <a href="{{ route('products.index') }}">
                    تصفح المنتجات
                </a>

            @endif

        </div>

    @endif

</div>

@endsection
