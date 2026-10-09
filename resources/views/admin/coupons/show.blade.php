@extends('admin.layout')

@section('title', 'تفاصيل الكوبون')

@section('page-title', 'تفاصيل الكوبون')

@section(
    'page-description',
    'عرض معلومات الكوبون وسجل استخداماته'
)

@section('content')

<style>
    .coupon-details-page {
        direction: rtl;
    }

    .coupon-details-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .coupon-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #334155;
        text-decoration: none;
        font-weight: 700;
    }

    .coupon-back:hover {
        opacity: .85;
    }

    .coupon-detail-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .coupon-detail-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .coupon-detail-code {
        display: inline-flex;
        background: #f1f5f9;
        border-radius: 10px;
        padding: 9px 13px;
        font-family: monospace;
        font-size: 20px;
        font-weight: 900;
        letter-spacing: 1px;
    }

    .coupon-detail-description {
        margin-top: 9px;
        color: #64748b;
    }

    .coupon-detail-info {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-top: 22px;
    }

    .coupon-detail-info-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px;
    }

    .coupon-detail-info-label {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .coupon-detail-info-value {
        color: #111827;
        font-weight: 800;
    }

    .coupon-detail-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .coupon-detail-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
    }

    .coupon-detail-stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .coupon-detail-stat-value {
        font-size: 24px;
        font-weight: 900;
        color: #111827;
    }

    .coupon-status {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
    }

    .status-scheduled {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-expired {
        background: #f1f5f9;
        color: #475569;
    }

    .status-disabled {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-exhausted {
        background: #fef3c7;
        color: #92400e;
    }

    .coupon-deleted {
        display: inline-flex;
        margin-right: 7px;
        border-radius: 999px;
        padding: 6px 10px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 12px;
        font-weight: 800;
    }

    .coupon-usage-toolbar {
        display: flex;
        gap: 10px;
        margin-bottom: 16px;
    }

    .coupon-usage-search {
        flex: 1;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 11px 13px;
        outline: none;
    }

    .coupon-usage-search:focus {
        border-color: #111827;
    }

    .coupon-usage-search-btn,
    .coupon-usage-reset {
        border: 0;
        border-radius: 10px;
        padding: 11px 16px;
        cursor: pointer;
        font-weight: 800;
        text-decoration: none;
    }

    .coupon-usage-search-btn {
        background: #111827;
        color: #fff;
    }

    .coupon-usage-reset {
        background: #f1f5f9;
        color: #334155;
    }

    .coupon-usage-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
    }

    .coupon-usage-wrapper {
        overflow-x: auto;
    }

    .coupon-usage-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .coupon-usage-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 800;
        padding: 15px;
        text-align: right;
        white-space: nowrap;
    }

    .coupon-usage-table td {
        padding: 15px;
        border-top: 1px solid #eef2f7;
        vertical-align: middle;
    }

    .customer-name {
        font-weight: 800;
        color: #111827;
    }

    .customer-contact {
        margin-top: 4px;
        color: #64748b;
        font-size: 13px;
    }

    .order-number {
        display: inline-flex;
        background: #f1f5f9;
        border-radius: 8px;
        padding: 7px 9px;
        font-family: monospace;
        font-weight: 800;
    }

    .discount-amount {
        font-weight: 900;
    }

    .coupon-empty {
        text-align: center;
        padding: 55px 20px;
        color: #64748b;
    }

    .coupon-pagination {
        padding: 18px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 900px) {
        .coupon-detail-info {
            grid-template-columns: repeat(2, 1fr);
        }

        .coupon-detail-stats {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .coupon-detail-info {
            grid-template-columns: 1fr;
        }

        .coupon-details-top {
            align-items: stretch;
            flex-direction: column;
        }

        .coupon-usage-toolbar {
            flex-wrap: wrap;
        }

        .coupon-usage-search {
            min-width: 100%;
        }
    }
</style>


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