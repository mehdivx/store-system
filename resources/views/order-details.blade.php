@extends('layouts.app')

@section('title', 'تفاصيل الطلب')
@section('content')

@php

    $statusData = match ($order->status) {

        'pending' => [
            'label' => 'قيد الانتظار',
            'class' => 'pending',
            'icon' => '⏳',
        ],

        'processing' => [
            'label' => 'قيد التجهيز',
            'class' => 'processing',
            'icon' => '📦',
        ],

        'shipping' => [
            'label' => 'قيد التوصيل',
            'class' => 'shipping',
            'icon' => '🚚',
        ],

        'delivered' => [
            'label' => 'تم التسليم',
            'class' => 'delivered',
            'icon' => '✓',
        ],

        'cancelled' => [
            'label' => 'ملغي',
            'class' => 'cancelled',
            'icon' => '✕',
        ],

        default => [
            'label' => $order->status,
            'class' => 'processing',
            'icon' => '📦',
        ],

    };


    $isCancelled = $order->status === 'cancelled';

    $isDelivered = $order->status === 'delivered';

    $isShipping = $order->status === 'shipping';

    $isProcessing = $order->status === 'processing';

    $isPending = $order->status === 'pending';

@endphp


<div class="order-details-page">

    <!-- Header -->
    <div class="page-header">

        <div>

            <span class="header-badge">
                طلباتي
            </span>

            <h1>
                تفاصيل الطلب
            </h1>

            <p>

                تفاصيل الطلب

                <strong>
                    #{{ $order->order_number }}
                </strong>

            </p>

        </div>


        <a
            href="{{ route('orders.index') }}"
            class="back-link"
        >
            ← العودة إلى طلباتي
        </a>

    </div>


    <!-- Order Status -->
    <div class="status-card">

        <div class="status-header">

            <div>

                <span>
                    حالة الطلب
                </span>

                <h2 class="{{ $statusData['class'] }}">
                    {{ $statusData['label'] }}
                </h2>

            </div>


            <div class="status-icon {{ $statusData['class'] }}">
                {{ $statusData['icon'] }}
            </div>

        </div>


        @if ($isCancelled)

            <div class="cancelled-message">

                <strong>
                    تم إلغاء هذا الطلب
                </strong>

                <span>
                    حالة الطلب الحالية: ملغي
                </span>

            </div>

        @else

            <div class="timeline">

                <div class="timeline-item completed">

                    <div class="timeline-dot">
                        ✓
                    </div>

                    <div>

                        <strong>
                            تم تأكيد الطلب
                        </strong>

                        <span>
                            {{ $order->created_at->format('d/m/Y - h:i A') }}
                        </span>

                    </div>

                </div>


                <div class="timeline-item {{ $isProcessing || $isShipping || $isDelivered ? 'completed' : '' }}">

                    <div class="timeline-dot">

                        @if ($isProcessing || $isShipping || $isDelivered)
                            ✓
                        @else
                            2
                        @endif

                    </div>

                    <div>

                        <strong>
                            قيد التجهيز
                        </strong>

                        <span>

                            @if ($isProcessing)
                                جاري تجهيز طلبك
                            @elseif ($isShipping || $isDelivered)
                                تم تجهيز الطلب
                            @else
                                بانتظار التجهيز
                            @endif

                        </span>

                    </div>

                </div>


                <div class="timeline-item {{ $isShipping || $isDelivered ? 'active' : '' }}">

                    <div class="timeline-dot">

                        @if ($isDelivered)
                            ✓
                        @elseif ($isShipping)
                            ●
                        @else
                            3
                        @endif

                    </div>

                    <div>

                        <strong>
                            قيد التوصيل
                        </strong>

                        <span>

                            @if ($isDelivered)
                                تم إكمال التوصيل
                            @elseif ($isShipping)
                                الطلب في طريقه إليك
                            @else
                                بانتظار التوصيل
                            @endif

                        </span>

                    </div>

                </div>


                <div class="timeline-item {{ $isDelivered ? 'active' : '' }}">

                    <div class="timeline-dot">

                        @if ($isDelivered)
                            ✓
                        @else
                            4
                        @endif

                    </div>

                    <div>

                        <strong>
                            تم التسليم
                        </strong>

                        <span>

                            @if ($isDelivered)
                                تم تسليم الطلب بنجاح
                            @else
                                بانتظار التسليم
                            @endif

                        </span>

                    </div>

                </div>

            </div>

        @endif

    </div>


    <!-- Products -->
    <section class="details-section">

        <div class="section-title">

            <h2>
                المنتجات
            </h2>

            <span>
                {{ $order->items->sum('quantity') }}
                {{ $order->items->sum('quantity') === 1 ? 'منتج' : 'منتجات' }}
            </span>

        </div>


        <div class="products-card">

            @foreach ($order->items as $item)

                <div class="product-row">

                    <div class="product-image">

                        @if ($item->product_image)

                            <img
                                src="{{ asset('storage/' . ltrim($item->product_image, '/')) }}"
                                alt="{{ $item->product_name }}"
                                loading="lazy"
                            >

                        @else

                            <span>
                                📦
                            </span>

                        @endif

                    </div>


                    <div class="product-info">

                        <h3>
                            {{ $item->product_name }}
                        </h3>


                        @if ($item->product_sku)

                            <span>
                                SKU: {{ $item->product_sku }}
                            </span>

                        @endif


                        <span>
                            الكمية: {{ $item->quantity }}
                        </span>

                        <span>
                            سعر الوحدة:
                            {{ number_format($item->unit_price) }}
                            د.ع
                        </span>

                    </div>


                    <strong class="product-price">

                        {{ number_format($item->line_total) }}
                        د.ع

                    </strong>

                </div>

            @endforeach

        </div>

    </section>


<!-- Order Summary -->
<section class="details-section">

    <div class="section-title">

        <h2>
            ملخص الطلب
        </h2>

    </div>


    <div class="summary-card">

        {{-- Subtotal --}}
        <div class="summary-row">

            <span>
                المجموع الفرعي
            </span>

            <strong>
                {{ number_format($order->subtotal) }}
                د.ع
            </strong>

        </div>


        {{-- Coupon Discount --}}
        @if ($order->coupon_discount > 0)

            <div class="summary-row discount-row">

                <span>
                    الخصم

                    @if ($order->coupon_code)
                        <small>
                            ({{ $order->coupon_code }})
                        </small>
                    @endif

                </span>

                <strong>
                    -{{ number_format($order->coupon_discount) }}
                    د.ع
                </strong>

            </div>

        @endif


        {{-- Delivery --}}
        <div class="summary-row">

            <span>
                التوصيل
            </span>

            <strong>
                {{ number_format($order->shipping_fee) }}
                د.ع
            </strong>

        </div>


        <div class="summary-divider"></div>


        {{-- Total --}}
        <div class="summary-row total">

            <span>
                الإجمالي
            </span>

            <strong>
                {{ number_format($order->total) }}
                د.ع
            </strong>

        </div>

    </div>

</section>


    <!-- Delivery Information -->
    <section class="details-section">

        <div class="section-title">

            <h2>
                معلومات التوصيل
            </h2>

        </div>


        <div class="delivery-grid">

            <div class="info-card">

                <div class="info-icon">
                    📍
                </div>


                <div>

                    <span>
                        عنوان التوصيل
                    </span>

                    <strong>
                        {{ $order->province }} - {{ $order->city }}
                    </strong>

                    <p>
                        {{ $order->address }}
                    </p>

                    @if ($order->notes)

                        <p>
                            ملاحظات: {{ $order->notes }}
                        </p>

                    @endif

                </div>

            </div>


            <div class="info-card">

                <div class="info-icon">
                    💵
                </div>


                <div>

                    <span>
                        طريقة الدفع
                    </span>

                    <strong>
                        {{ $order->payment_method }}
                    </strong>

                </div>

            </div>

        </div>

    </section>


    <!-- Customer Information -->
    <section class="details-section">

        <div class="section-title">

            <h2>
                معلومات العميل
            </h2>

        </div>


        <div class="customer-card">

            <div>

                <span>
                    الاسم
                </span>

                <strong>
                    {{ $order->customer_name }}
                </strong>

            </div>


            <div>

                <span>
                    رقم الهاتف
                </span>

                <strong dir="ltr">
                    {{ $order->customer_phone }}
                </strong>

            </div>


            @if ($order->customer_email)

                <div>

                    <span>
                        البريد الإلكتروني
                    </span>

                    <strong dir="ltr">
                        {{ $order->customer_email }}
                    </strong>

                </div>

            @endif


            <div>

                <span>
                    تاريخ الطلب
                </span>

                <strong>
                    {{ $order->created_at->format('d/m/Y - h:i A') }}
                </strong>

            </div>

        </div>

    </section>


    <!-- Actions -->
    <div class="order-actions">

        <a
            href="{{ route('orders.index') }}"
            class="secondary-btn"
        >
            العودة إلى الطلبات
        </a>

    </div>

</div>


<style>

    * {
        box-sizing: border-box;
    }


    .order-details-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        direction: rtl;
    }


    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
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


    .page-header h1 {
        margin: 0 0 7px;
        color: #111827;
        font-size: 31px;
        font-weight: 800;
    }


    .page-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }


    .page-header p strong {
        color: #374151;
        direction: ltr;
        display: inline-block;
    }


    .back-link {
        color: #4f46e5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }


    .status-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 35px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04);
    }


    .status-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 25px;
        border-bottom: 1px solid #f0f0f0;
    }


    .status-header span {
        color: #9ca3af;
        font-size: 12px;
    }


    .status-header h2 {
        margin: 5px 0 0;
        font-size: 21px;
    }


    .status-header h2.pending {
        color: #4b5563;
    }


    .status-header h2.processing {
        color: #ea580c;
    }


    .status-header h2.shipping {
        color: #2563eb;
    }


    .status-header h2.delivered {
        color: #059669;
    }


    .status-header h2.cancelled {
        color: #dc2626;
    }


    .status-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }


    .status-icon.pending {
        background: #f3f4f6;
    }


    .status-icon.processing {
        background: #fff7ed;
    }


    .status-icon.shipping {
        background: #eff6ff;
    }


    .status-icon.delivered {
        background: #ecfdf5;
    }


    .status-icon.cancelled {
        background: #fef2f2;
    }


    .timeline {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding-top: 28px;
    }


    .timeline-item {
        position: relative;
        flex: 1;
        text-align: center;
    }


    .timeline-item:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 15px;
        right: calc(50% + 22px);
        width: calc(100% - 44px);
        height: 2px;
        background: #e5e7eb;
    }


    .timeline-item.completed:not(:last-child)::after {
        background: #6366f1;
    }


    .timeline-item.active:not(:last-child)::after {
        background: #6366f1;
    }


    .timeline-dot {
        width: 31px;
        height: 31px;
        border-radius: 50%;
        background: #f3f4f6;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 12px;
        font-weight: 800;
        position: relative;
        z-index: 2;
    }


    .timeline-item.completed .timeline-dot {
        background: #6366f1;
        color: white;
    }


    .timeline-item.active .timeline-dot {
        background: #2563eb;
        color: white;
        box-shadow: 0 0 0 6px #dbeafe;
    }


    .timeline-item strong {
        display: block;
        color: #374151;
        font-size: 12px;
        margin-bottom: 5px;
    }


    .timeline-item.active strong {
        color: #2563eb;
    }


    .timeline-item span {
        display: block;
        color: #9ca3af;
        font-size: 10px;
        line-height: 1.5;
    }


    .cancelled-message {
        margin-top: 25px;
        padding: 17px;
        border-radius: 13px;
        background: #fef2f2;
        color: #991b1b;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }


    .cancelled-message strong {
        font-size: 14px;
    }


    .cancelled-message span {
        font-size: 12px;
    }


    .details-section {
        margin-bottom: 32px;
    }


    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }


    .section-title h2 {
        margin: 0;
        color: #111827;
        font-size: 20px;
    }


    .section-title span {
        color: #9ca3af;
        font-size: 13px;
    }


    .products-card,
    .summary-card,
    .customer-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 0 22px;
        box-shadow: 0 7px 25px rgba(15, 23, 42, 0.03);
    }


    .product-row {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 18px 0;
        border-bottom: 1px solid #f0f0f0;
    }


    .product-row:last-child {
        border-bottom: none;
    }


    .product-image {
        width: 62px;
        height: 62px;
        border-radius: 15px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 27px;
        flex-shrink: 0;
    }


    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }


    .product-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }


    .product-info h3 {
        margin: 0 0 3px;
        color: #111827;
        font-size: 15px;
    }


    .product-info span {
        color: #9ca3af;
        font-size: 12px;
    }


    .product-price {
        color: #374151;
        font-size: 14px;
        white-space: nowrap;
    }


    .summary-card {
        padding: 22px;
    }


    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 9px 0;
        color: #6b7280;
        font-size: 14px;
    }


    .summary-row strong {
        color: #374151;
    }


    .summary-divider {
        height: 1px;
        background: #e5e7eb;
        margin: 10px 0;
    }


    .summary-row.total {
        padding-top: 15px;
        color: #111827;
        font-size: 16px;
    }


    .summary-row.total strong {
        color: #4f46e5;
        font-size: 19px;
    }


    .delivery-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }


    .info-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 17px;
        padding: 20px;
    }


    .info-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }


    .info-card div:last-child {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }


    .info-card span {
        color: #9ca3af;
        font-size: 11px;
    }


    .info-card strong {
        color: #374151;
        font-size: 14px;
    }


    .info-card p {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.6;
    }


    .customer-card {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding: 22px;
    }


    .customer-card div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }


    .customer-card span {
        color: #9ca3af;
        font-size: 11px;
    }


    .customer-card strong {
        color: #374151;
        font-size: 14px;
        word-break: break-word;
    }


    .order-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 35px;
    }


    .secondary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        border-radius: 11px;
        border: 1px solid #d1d5db;
        color: #374151;
        background: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s;
    }


    .secondary-btn:hover {
        border-color: #6366f1;
        color: #4f46e5;
    }


    @media (max-width: 700px) {

        .order-details-page {
            padding: 30px 15px 60px;
        }


        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }


        .page-header h1 {
            font-size: 27px;
        }


        .timeline {
            flex-direction: column;
            gap: 18px;
            padding-right: 5px;
        }


        .timeline-item {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: right;
        }


        .timeline-item:not(:last-child)::after {
            top: 31px;
            right: 15px;
            width: 2px;
            height: calc(100% + 18px);
        }


        .timeline-dot {
            margin: 0;
            flex-shrink: 0;
        }


        .timeline-item span {
            text-align: right;
        }


        .delivery-grid {
            grid-template-columns: 1fr;
        }


        .customer-card {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 480px) {

        .status-card {
            padding: 18px;
        }


        .products-card {
            padding: 0 15px;
        }


        .product-row {
            gap: 12px;
            align-items: flex-start;
        }


        .product-image {
            width: 52px;
            height: 52px;
        }


        .product-price {
            font-size: 12px;
        }

    }

</style>

@endsection