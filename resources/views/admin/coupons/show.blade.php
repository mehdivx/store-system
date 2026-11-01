@extends('admin.layout')

@section('title', 'تفاصيل الكوبون')

@section('page-title', 'تفاصيل الكوبون')

@section(
    'page-description',
    'عرض معلومات الكوبون وسجل استخداماته'
)

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/coupon-show.css') }}">
@endpush

<div class="coupon-details-page">

    {{-- Top --}}

    <div class="coupon-details-top">

        <div>
            <h2 style="margin:0;">
                تفاصيل الكوبون
            </h2>

            <p style="margin:6px 0 0;color:#64748b;">
                سجل جميع عمليات استخدام هذا الكوبون
            </p>
        </div>

        <a
            href="{{ route('admin.coupons.index') }}"
            class="coupon-back"
        >
            ← العودة للكوبونات
        </a>

    </div>


    {{-- Coupon Information --}}

    <div class="coupon-detail-card">

        <div class="coupon-detail-main">

            <div>

                <div class="coupon-detail-code">
                    {{ $coupon->code }}
                </div>

                <div class="coupon-detail-description">
                    @if($coupon->type === 'percentage')
                        خصم {{ $coupon->value }}%
                    @else
                        خصم ثابت
                        {{ number_format($coupon->value) }}
                        د.ع
                    @endif
                </div>

            </div>


            <div>

                @php
                    $statusLabels = [
                        'active' => 'نشط',
                        'scheduled' => 'مجدول',
                        'expired' => 'منتهي',
                        'disabled' => 'معطل',
                        'exhausted' => 'مستنفد',
                    ];

                    $statusClasses = [
                        'active' => 'status-active',
                        'scheduled' => 'status-scheduled',
                        'expired' => 'status-expired',
                        'disabled' => 'status-disabled',
                        'exhausted' => 'status-exhausted',
                    ];
                @endphp

                <span
                    class="coupon-status {{ $statusClasses[$coupon->status] }}"
                >
                    {{ $statusLabels[$coupon->status] }}
                </span>


                @if($coupon->trashed())

                    <span class="coupon-deleted">
                        محذوف
                    </span>

                @endif

            </div>

        </div>


        <div class="coupon-detail-info">

            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    نوع الخصم
                </div>

                <div class="coupon-detail-info-value">
                    {{ $coupon->type === 'percentage'
                        ? 'نسبة مئوية'
                        : 'مبلغ ثابت'
                    }}
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    الحد الأدنى للطلب
                </div>

                <div class="coupon-detail-info-value">
                    {{ number_format($coupon->minimum_order) }}
                    د.ع
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    حد الاستخدام
                </div>

                <div class="coupon-detail-info-value">
                    {{ number_format($coupon->usage_limit) }}
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    استخدام العميل
                </div>

                <div class="coupon-detail-info-value">
                    {{ number_format(
                        $coupon->customer_usage_limit
                    ) }}
                    مرة
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    البداية
                </div>

                <div class="coupon-detail-info-value">
                    {{ $coupon->starts_at->format('Y-m-d') }}
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    الانتهاء
                </div>

                <div class="coupon-detail-info-value">
                    {{ $coupon->ends_at->format('Y-m-d') }}
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    المتبقي
                </div>

                <div class="coupon-detail-info-value">
                    {{ number_format(
                        max(
                            0,
                            (int) $coupon->usage_limit -
                            (int) $usageStats['count']
                        )
                    ) }}
                </div>

            </div>


            <div class="coupon-detail-info-item">

                <div class="coupon-detail-info-label">
                    الحالة
                </div>

                <div class="coupon-detail-info-value">
                    {{ $coupon->is_enabled
                        ? 'مفعل'
                        : 'معطل'
                    }}
                </div>

            </div>

        </div>

    </div>


    {{-- Usage Statistics --}}

    <div class="coupon-detail-stats">

        <div class="coupon-detail-stat">

            <div class="coupon-detail-stat-label">
                عدد الاستخدامات
            </div>

            <div class="coupon-detail-stat-value">
                {{ number_format(
                    $usageStats['count']
                ) }}
            </div>

        </div>


        <div class="coupon-detail-stat">

            <div class="coupon-detail-stat-label">
                إجمالي الخصومات الممنوحة
            </div>

            <div class="coupon-detail-stat-value">
                {{ number_format(
                    $usageStats['discount']
                ) }}
                د.ع
            </div>

        </div>


        <div class="coupon-detail-stat">

            <div class="coupon-detail-stat-label">
                عدد العملاء
            </div>

            <div class="coupon-detail-stat-value">
                {{ number_format(
                    $usageStats['customers']
                ) }}
            </div>

        </div>

    </div>


    {{-- Search Usage --}}

    <form
        method="GET"
        action="{{ route(
            'admin.coupons.show',
            $coupon
        ) }}"
        class="coupon-usage-toolbar"
    >

        <input
            type="text"
            name="search"
            class="coupon-usage-search"
            value="{{ $search }}"
            placeholder="ابحث باسم العميل أو الهاتف أو البريد أو رقم الطلب..."
            maxlength="255"
        >

        <button
            type="submit"
            class="coupon-usage-search-btn"
        >
            بحث
        </button>

        <a
            href="{{ route(
                'admin.coupons.show',
                $coupon
            ) }}"
            class="coupon-usage-reset"
        >
            إعادة ضبط
        </a>

    </form>


    {{-- Usage Table --}}

    <div class="coupon-usage-card">

        <div class="coupon-usage-wrapper">

            <table class="coupon-usage-table">

                <thead>

                    <tr>

                        <th>
                            العميل
                        </th>

                        <th>
                            الطلب
                        </th>

                        <th>
                            قيمة الطلب
                        </th>

                        <th>
                            الخصم
                        </th>

                        <th>
                            نوع الخصم
                        </th>

                        <th>
                            تاريخ الاستخدام
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($usages as $usage)

                        <tr>

                            {{-- Customer --}}

                            <td>

                                <div class="customer-name">
                                    {{ $usage->customer_name ?: 'غير معروف' }}
                                </div>

                                @if($usage->customer_phone)

                                    <div class="customer-contact">
                                        {{ $usage->customer_phone }}
                                    </div>

                                @endif

                                @if($usage->customer_email)

                                    <div class="customer-contact">
                                        {{ $usage->customer_email }}
                                    </div>

                                @endif

                            </td>


                            {{-- Order --}}

                            <td>

                                @if($usage->order)

                                    <span class="order-number">
                                        {{ $usage->order->order_number }}
                                    </span>

                                @else

                                    <span style="color:#64748b;">
                                        الطلب غير موجود
                                    </span>

                                @endif

                            </td>


                            {{-- Subtotal --}}

                            <td>
                                {{ number_format(
                                    $usage->order_subtotal
                                ) }}
                                د.ع
                            </td>


                            {{-- Discount --}}

                            <td>

                                <span class="discount-amount">
                                    -
                                    {{ number_format(
                                        $usage->discount_amount
                                    ) }}
                                    د.ع
                                </span>

                            </td>


                            {{-- Type --}}

                            <td>

                                @if($usage->discount_type === 'percentage')

                                    {{ $usage->discount_value }}%

                                @else

                                    {{ number_format(
                                        $usage->discount_value
                                    ) }}
                                    د.ع

                                @endif

                            </td>


                            {{-- Used At --}}

                            <td>

                                {{ $usage->used_at->format(
                                    'Y-m-d H:i'
                                ) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="coupon-empty"
                            >
                                هذا الكوبون لم يتم استخدامه بعد.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if($usages->hasPages())

            <div class="coupon-pagination">
                {{ $usages->links() }}
            </div>

        @endif

    </div>

</div>

@endsection