
@extends('layouts.app')

@section('title', 'نجاح الطلب')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/order-success.css') }}">
@endpush

@section('content')

<div class="order-success-page">

    <div class="success-card">

        <div class="success-icon">
            <span>✓</span>
        </div>

        <div class="success-content">

            <span class="success-label">
                تم استلام الطلب
            </span>

            <h1>
                شكراً لطلبك
            </h1>

            <p class="success-description">
                تم تسجيل طلبك بنجاح.
                سيتم التواصل معك قريباً لتأكيد الطلب
                وتفاصيل التوصيل.
            </p>

            <div class="order-number">

                <span>
                    رقم الطلب
                </span>

                <strong>
                    #{{ $order->order_number }}
                </strong>

            </div>

            <div class="success-info">

                <div class="info-item">

                    <span>
                        حالة الطلب
                    </span>

                    <strong class="status">
                        قيد المعالجة
                    </strong>

                </div>

                <div class="info-item">

                    <span>
                        إجمالي الطلب
                    </span>

                    <strong>
                        {{ number_format($order->total) }}
                        <small>د.ع</small>
                    </strong>

                </div>

            </div>

            <div class="tracking-message">

                <div class="tracking-icon">
                    <span>↗</span>
                </div>

                <div>

                    <strong>
                        تقدر تتابع طلبك بسهولة
                    </strong>

                    <p>
                        من ملفك الشخصي تقدر تشوف تفاصيل الطلب
                        وحالته بأي وقت.
                    </p>

                </div>

            </div>

            <div class="success-actions">

                <a
                    href="{{ route('orders.show', $order) }}"
                    class="primary-button"
                >
                    <span>عرض تفاصيل الطلب</span>
                    <span class="button-arrow">←</span>
                </a>

                <a
                    href="{{ route('profile') }}"
                    class="secondary-button"
                >
                    الملف الشخصي
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
