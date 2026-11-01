
@extends('layouts.app')

@section('title', 'تفاصيل الطلب')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/order-details.css') }}">
@endpush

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

@endsection
