@extends('layouts.app')

@section('title', 'الطلبات')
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

                <strong>
                    {{ $ordersCount }}
                </strong>

                <span>
                    إجمالي الطلبات
                </span>

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                🚚
            </div>

            <div>

                <strong>
                    {{ $shippingCount }}
                </strong>

                <span>
                    قيد التوصيل
                </span>

            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                ✓
            </div>

            <div>

                <strong>
                    {{ $deliveredCount }}
                </strong>

                <span>
                    تم التسليم
                </span>

            </div>

        </div>

    </div>


    <!-- Toolbar -->
    <div class="orders-toolbar">

        <div>

            <h2>
                جميع الطلبات
            </h2>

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


                        <span
                            class="status {{ $statusData['class'] }}"
                        >
                            {{ $statusData['label'] }}
                        </span>

                    </div>


                    <div class="order-info">

                        <div>

                            <span>
                                تاريخ الطلب
                            </span>

                            <strong>
                                {{ $order->created_at->format('d/m/Y') }}
                            </strong>

                        </div>


                        <div>

                            <span>
                                المنتجات
                            </span>

                            <strong>
                                {{ $order->items->sum('quantity') }}
                                {{ $order->items->sum('quantity') === 1 ? 'منتج' : 'منتجات' }}
                            </strong>

                        </div>


                        <div>

                            <span>
                                المجموع
                            </span>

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


                        <a
                            href="{{ route('orders.show', $order) }}"
                        >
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


<style>

    * {
        box-sizing: border-box;
    }


    .orders-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        direction: rtl;
    }


    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 35px;
    }


    .header-badge {
        display: inline-flex;
        padding: 7px 14px;
        border-radius: 50px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }


    .orders-header h1 {
        margin: 0 0 8px;
        font-size: 32px;
        color: #111827;
        font-weight: 800;
    }


    .orders-header p {
        margin: 0;
        color: #6b7280;
        font-size: 15px;
    }


    .back-link {
        text-decoration: none;
        color: #4f46e5;
        font-weight: 700;
        white-space: nowrap;
    }


    .orders-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 35px;
    }


    .summary-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        box-shadow: 0 7px 25px rgba(15, 23, 42, 0.04);
    }


    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }


    .summary-card div:last-child {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }


    .summary-card strong {
        font-size: 21px;
        color: #111827;
    }


    .summary-card span {
        font-size: 12px;
        color: #6b7280;
    }


    .orders-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
    }


    .orders-toolbar h2 {
        margin: 0 0 4px;
        font-size: 21px;
        color: #111827;
    }


    .orders-toolbar span {
        font-size: 13px;
        color: #9ca3af;
    }


    .orders-toolbar select {
        min-width: 180px;
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 11px;
        background: white;
        color: #374151;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        cursor: pointer;
    }


    .orders-toolbar select:focus {
        border-color: #6366f1;
    }


    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }


    .order-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 7px 25px rgba(15, 23, 42, 0.035);
        transition: 0.2s;
    }


    .order-card:hover {
        border-color: #c7d2fe;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
    }


    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f0f0f0;
    }


    .order-label {
        display: block;
        color: #9ca3af;
        font-size: 11px;
        margin-bottom: 4px;
    }


    .order-top h3 {
        margin: 0;
        color: #111827;
        font-size: 17px;
        direction: ltr;
        text-align: right;
    }


    .status {
        display: inline-flex;
        align-items: center;
        padding: 7px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
    }


    .status.pending {
        background: #f3f4f6;
        color: #4b5563;
    }


    .status.processing {
        background: #fff7ed;
        color: #ea580c;
    }


    .status.shipping {
        background: #eff6ff;
        color: #2563eb;
    }


    .status.delivered {
        background: #ecfdf5;
        color: #059669;
    }


    .status.cancelled {
        background: #fef2f2;
        color: #dc2626;
    }


    .order-info {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding: 20px 0;
    }


    .order-info div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }


    .order-info span {
        color: #9ca3af;
        font-size: 12px;
    }


    .order-info strong {
        color: #374151;
        font-size: 14px;
    }


    .order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-top: 17px;
        border-top: 1px solid #f0f0f0;
    }


    .order-bottom > span {
        color: #6b7280;
        font-size: 13px;
    }


    .order-bottom a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #4f46e5;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }


    .order-bottom a b {
        font-size: 17px;
    }


    .empty-orders {
        text-align: center;
        padding: 70px 20px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
    }


    .empty-icon {
        font-size: 45px;
        margin-bottom: 15px;
    }


    .empty-orders h2 {
        margin: 0 0 8px;
        color: #111827;
    }


    .empty-orders p {
        margin: 0 0 20px;
        color: #6b7280;
    }


    .empty-orders a {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 11px;
        background: #4f46e5;
        color: white;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
    }


    .orders-pagination {
        margin-top: 25px;
    }


    @media (max-width: 700px) {

        .orders-page {
            padding: 30px 15px 60px;
        }


        .orders-header {
            align-items: flex-start;
            flex-direction: column;
        }


        .orders-header h1 {
            font-size: 27px;
        }


        .orders-summary {
            grid-template-columns: 1fr;
        }


        .orders-toolbar {
            align-items: stretch;
            flex-direction: column;
        }


        .orders-toolbar select {
            width: 100%;
        }


        .order-info {
            grid-template-columns: 1fr 1fr;
        }

    }


    @media (max-width: 480px) {

        .order-card {
            padding: 17px;
        }


        .order-top {
            align-items: flex-start;
            flex-direction: column;
        }


        .order-info {
            grid-template-columns: 1fr;
            gap: 13px;
        }


        .order-bottom {
            align-items: flex-start;
            flex-direction: column;
        }


        .order-bottom a {
            width: 100%;
            justify-content: space-between;
        }

    }

</style>

@endsection