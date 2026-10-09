@extends('admin.layout')

@section('title', 'أكواد الخصم')
@section('page-title', 'أكواد الخصم')
@section('page-description', 'إدارة أكواد الخصم الخاصة بالمتجر')

@section('styles')

<style>
    .coupon-page {
        direction: rtl;
    }

    .coupon-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .coupon-stat {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 18px;
    }

    .coupon-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .coupon-stat-label {
        font-size: 12px;
        color: #777;
        font-weight: 600;
    }

    .coupon-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        font-size: 17px;
    }

    .coupon-stat-value {
        font-size: 24px;
        font-weight: 800;
        color: #171717;
    }

    .coupon-toolbar {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .coupon-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .coupon-search input {
        width: 100%;
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 0 40px 0 12px;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .coupon-search input:focus {
        border-color: #999;
    }

    .coupon-search span {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 15px;
    }

    .coupon-select {
        height: 42px;
        min-width: 150px;
        border: 1px solid #ddd;
        border-radius: 9px;
        background: #fff;
        padding: 0 12px;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .coupon-btn {
        height: 42px;
        border: 0;
        border-radius: 9px;
        padding: 0 16px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .coupon-btn-primary {
        background: #171717;
        color: #fff;
    }

    .coupon-btn-secondary {
        background: #f5f5f5;
        color: #333;
    }

    .coupon-table-wrap {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
    }

    .coupon-table-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .coupon-table-title {
        font-size: 14px;
        font-weight: 800;
        color: #171717;
    }

    .coupon-table-count {
        font-size: 11px;
        color: #888;
    }

    .coupon-table-scroll {
        overflow-x: auto;
    }

    .coupon-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .coupon-table th {
        background: #fafafa;
        padding: 13px 16px;
        text-align: right;
        font-size: 10px;
        font-weight: 800;
        color: #777;
        white-space: nowrap;
        border-bottom: 1px solid #eee;
    }

    .coupon-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 11px;
        color: #333;
        vertical-align: middle;
    }

    .coupon-table tbody tr:hover {
        background: #fcfcfc;
    }

    .coupon-code {
        display: inline-flex;
        align-items: center;
        background: #f5f5f5;
        border: 1px dashed #ccc;
        border-radius: 7px;
        padding: 7px 10px;
        font-family: monospace;
        font-size: 11px;
        font-weight: 800;
        color: #222;
        direction: ltr;
    }

    .discount-value {
        font-weight: 800;
        color: #171717;
    }

    .usage-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .usage-main {
        font-size: 11px;
        font-weight: 700;
    }

    .usage-sub {
        font-size: 9px;
        color: #888;
    }

    .coupon-period {
        direction: rtl;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-active {
        background: #eaf8ef;
        color: #168043;
    }

    .status-scheduled {
        background: #fff5df;
        color: #a66b00;
    }

    .status-expired {
        background: #f2f2f2;
        color: #777;
    }

    .status-disabled {
        background: #fdecec;
        color: #b42318;
    }

    .status-exhausted {
        background: #f1ecff;
        color: #6842c2;
    }

    .coupon-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .coupon-action,
    .coupon-action-form {
        margin: 0;
        padding: 0;
    }

    .coupon-action {
        width: 32px;
        height: 32px;
        border: 1px solid #e2e2e2;
        background: #fff;
        border-radius: 8px;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .coupon-action:hover {
        background: #f6f6f6;
    }

    .coupon-action.delete:hover {
        color: #b42318;
        border-color: #f0caca;
        background: #fff7f7;
    }

    .coupon-action.toggle:hover {
        color: #168043;
        border-color: #ccebd8;
        background: #f4fff7;
    }

    .coupon-action.view:hover {
        color: #555;
    }

    /* Pagination */

    .coupon-pagination {
        padding: 16px 20px;
        border-top: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .coupon-pagination-info {
        font-size: 10px;
        color: #888;
    }

    .coupon-pagination-links {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .coupon-pagination-links a,
    .coupon-pagination-links span {
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        border: 1px solid #e2e2e2;
        border-radius: 8px;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        text-decoration: none;
        color: #333;
    }

    .coupon-pagination-links span[aria-current="page"] {
        background: #171717;
        border-color: #171717;
        color: #fff;
    }

    .coupon-pagination-links span[aria-disabled="true"] {
        opacity: .45;
    }

    /* Empty */

    .coupon-empty {
        text-align: center;
        padding: 55px 20px;
        color: #888;
    }

    .coupon-empty-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .coupon-empty-title {
        font-size: 13px;
        font-weight: 800;
        color: #333;
        margin-bottom: 5px;
    }

    .coupon-empty-text {
        font-size: 10px;
    }

    /* Validation */

    .coupon-form-error {
        color: #b42318;
        font-size: 9px;
        line-height: 1.5;
    }

    .coupon-input.has-error,
    .coupon-form-select.has-error {
        border-color: #d92d20;
        background: #fffafa;
    }

    .coupon-general-error {
        margin-bottom: 16px;
        padding: 11px 13px;
        border-radius: 9px;
        background: #fff1f1;
        border: 1px solid #f3caca;
        color: #b42318;
        font-size: 10px;
        line-height: 1.7;
    }

    /* Modal */

    .coupon-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .coupon-modal-overlay.show {
        display: flex;
    }

    .coupon-modal {
        width: 100%;
        max-width: 620px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 25px 80px rgba(0,0,0,.22);
    }

    .coupon-modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .coupon-modal-title {
        font-size: 15px;
        font-weight: 800;
    }

    .coupon-modal-close {
        width: 34px;
        height: 34px;
        border: 1px solid #e4e4e4;
        background: #fff;
        border-radius: 9px;
        cursor: pointer;
        font-size: 17px;
        line-height: 1;
    }

    .coupon-modal-close:hover {
        background: #f5f5f5;
    }

    .coupon-modal-body {
        padding: 20px;
    }

    .coupon-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .coupon-form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .coupon-form-group.full {
        grid-column: 1 / -1;
    }

    .coupon-form-label {
        font-size: 11px;
        font-weight: 800;
        color: #333;
    }

    .coupon-form-label span {
        color: #d22;
    }

    .coupon-input,
    .coupon-form-select {
        width: 100%;
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 0 12px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        background: #fff;
        box-sizing: border-box;
    }

    .coupon-input:focus,
    .coupon-form-select:focus {
        border-color: #999;
    }

    .coupon-input:disabled,
    .coupon-form-select:disabled {
        background: #f5f5f5;
        color: #888;
        cursor: not-allowed;
    }

    .coupon-help {
        font-size: 9px;
        color: #888;
        line-height: 1.6;
    }

    .coupon-modal-footer {
        padding: 16px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-start;
        gap: 8px;
    }

    .coupon-save-btn {
        height: 40px;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: #171717;
        color: #fff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .coupon-save-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .coupon-cancel-btn {
        height: 40px;
        padding: 0 18px;
        border: 0;
        border-radius: 9px;
        background: #f5f5f5;
        color: #333;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    /* Toast */

    .coupon-toast {
        position: fixed;
        left: 24px;
        bottom: 24px;
        z-index: 10000;
        background: #171717;
        color: #fff;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0,0,0,.18);
        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;
        transition: .25s;
        max-width: 350px;
    }

    .coupon-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .coupon-toast.error {
        background: #b42318;
    }

    .coupon-toast.success {
        background: #171717;
    }

    @media (max-width: 900px) {
        .coupon-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .coupon-stats {
            grid-template-columns: 1fr;
        }

        .coupon-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .coupon-search {
            min-width: 100%;
        }

        .coupon-select,
        .coupon-btn {
            width: 100%;
        }

        .coupon-form-grid {
            grid-template-columns: 1fr;
        }

        .coupon-form-group.full {
            grid-column: auto;
        }

        .coupon-modal-overlay {
            padding: 10px;
        }

        .coupon-modal {
            max-height: 95vh;
        }

        .coupon-pagination {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>

@endsection

@section('content')

<div class="coupon-page">

```
{{-- الإحصائيات --}}

<div class="coupon-stats">

    <div class="coupon-stat">
        <div class="coupon-stat-top">
            <span class="coupon-stat-label">
                إجمالي الأكواد
            </span>

            <div class="coupon-stat-icon">
                🏷️
            </div>
        </div>

        <div class="coupon-stat-value">
            {{ number_format($stats['total']) }}
        </div>
    </div>


    <div class="coupon-stat">
        <div class="coupon-stat-top">
            <span class="coupon-stat-label">
                الأكواد الفعالة
            </span>

            <div class="coupon-stat-icon">
                ✓
            </div>
        </div>

        <div class="coupon-stat-value">
            {{ number_format($stats['active']) }}
        </div>
    </div>


    <div class="coupon-stat">
        <div class="coupon-stat-top">
            <span class="coupon-stat-label">
                الأكواد المجدولة
            </span>

            <div class="coupon-stat-icon">
                ◷
            </div>
        </div>

        <div class="coupon-stat-value">
            {{ number_format($stats['scheduled']) }}
        </div>
    </div>


    <div class="coupon-stat">
        <div class="coupon-stat-top">
            <span class="coupon-stat-label">
                إجمالي الاستخدام
            </span>

            <div class="coupon-stat-icon">
                ↗
            </div>
        </div>

        <div class="coupon-stat-value">
            {{ number_format($stats['usages']) }}
        </div>
    </div>

</div>


{{-- شريط الأدوات --}}

<form
    method="GET"
    action="{{ route('admin.coupons.index') }}"
    class="coupon-toolbar"
>

    <div class="coupon-search">

        <span>⌕</span>

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="ابحث عن كود الخصم..."
            maxlength="30"
            autocomplete="off"
        >

    </div>


    <select
        name="status"
        class="coupon-select"
    >

        <option value="">
            كل الحالات
        </option>

        <option
            value="active"
            @selected($status === 'active')
        >
            فعال
        </option>

        <option
            value="scheduled"
            @selected($status === 'scheduled')
        >
            مجدول
        </option>

        <option
            value="expired"
            @selected($status === 'expired')
        >
            منتهي
        </option>

        <option
            value="disabled"
            @selected($status === 'disabled')
        >
            معطل
        </option>

        <option
            value="exhausted"
            @selected($status === 'exhausted')
        >
            مستنفد
        </option>

    </select>


    <a
        href="{{ route('admin.coupons.index') }}"
        class="coupon-btn coupon-btn-secondary"
        style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;"
    >
        إعادة ضبط
    </a>


    <button
        type="submit"
        class="coupon-btn coupon-btn-secondary"
    >
        بحث
    </button>


    <button
        type="button"
        class="coupon-btn coupon-btn-primary"
        onclick="openCouponModal()"
    >
        + إضافة كود خصم
    </button>

</form>


{{-- الجدول --}}

<div class="coupon-table-wrap">

    <div class="coupon-table-header">

        <div class="coupon-table-title">
            أكواد الخصم
        </div>

        <div class="coupon-table-count">
            {{ number_format($coupons->total()) }}
            كود
        </div>

    </div>


    <div class="coupon-table-scroll">

        <table class="coupon-table">

            <thead>

                <tr>
                    <th>الكود</th>
                    <th>الخصم</th>
                    <th>الحد الأدنى</th>
                    <th>الاستخدام</th>
                    <th>الفترة</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>

            </thead>


            <tbody>

                @forelse ($coupons as $coupon)

                    @php
                        $statusValue = $coupon->status;

                        $statusLabels = [
                            'active' => 'فعال',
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

                        $usageCount = (int) $coupon->usages_count;

                        $startDate = $coupon->starts_at
                            ->timezone(config('app.timezone'))
                            ->format('Y-m-d');

                        $endDate = $coupon->ends_at
                            ->timezone(config('app.timezone'))
                            ->format('Y-m-d');

                        $startDisplay = $coupon->starts_at
                            ->timezone(config('app.timezone'))
                            ->translatedFormat('j F Y');

                        $endDisplay = $coupon->ends_at
                            ->timezone(config('app.timezone'))
                            ->translatedFormat('j F Y');
                    @endphp


                    <tr>

                        {{-- Code --}}

                        <td>

                            <span class="coupon-code">
                                {{ $coupon->code }}
                            </span>

                        </td>


                        {{-- Discount --}}

                        <td>

                            <span class="discount-value">

                                @if ($coupon->type === 'percentage')
                                    {{ number_format((int) $coupon->value) }}%
                                @else
                                    {{ number_format((int) $coupon->value) }}
                                    د.ع
                                @endif

                            </span>

                        </td>


                        {{-- Minimum order --}}

                        <td>

                            @if ((int) $coupon->minimum_order > 0)

                                {{ number_format((int) $coupon->minimum_order) }}
                                د.ع

                            @else

                                بدون حد أدنى

                            @endif

                        </td>


                        {{-- Usage --}}

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    {{ number_format($usageCount) }}
                                    /
                                    {{ number_format((int) $coupon->usage_limit) }}
                                </div>

                                <div class="usage-sub">
                                    لكل عميل:
                                    {{ number_format((int) $coupon->customer_usage_limit) }}
                                    مرة
                                </div>

                            </div>

                        </td>


                        {{-- Period --}}

                        <td>

                            <div class="coupon-period">
                                {{ $startDisplay }}
                                –
                                {{ $endDisplay }}
                            </div>

                        </td>


                        {{-- Status --}}

                        <td>

                            <span
                                class="status-badge {{ $statusClasses[$statusValue] ?? 'status-expired' }}"
                            >
                                {{ $statusLabels[$statusValue] ?? 'غير معروف' }}
                            </span>

                        </td>


                        {{-- Actions --}}

                        <td>

                            <div class="coupon-actions">

                                {{-- View --}}

                                <a
                                    href="{{ route('admin.coupons.show', $coupon) }}"
                                    class="coupon-action view"
                                    title="عرض الاستخدامات"
                                >
                                    👁
                                </a>


                                {{-- Edit --}}

                                <button
                                    type="button"
                                    class="coupon-action"
                                    title="تعديل"
                                    data-id="{{ $coupon->getKey() }}"
                                    data-code="{{ $coupon->code }}"
                                    data-type="{{ $coupon->type }}"
                                    data-value="{{ $coupon->value }}"
                                    data-minimum-order="{{ $coupon->minimum_order }}"
                                    data-usage-limit="{{ $coupon->usage_limit }}"
                                    data-customer-limit="{{ $coupon->customer_usage_limit }}"
                                    data-start="{{ $startDate }}"
                                    data-end="{{ $endDate }}"
                                    data-used="{{ $usageCount }}"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>


                                {{-- Toggle --}}

                                <form
                                    method="POST"
                                    action="{{ route('admin.coupons.toggle', $coupon) }}"
                                    class="coupon-action-form"
                                    onsubmit="return confirmToggleCoupon(this, '{{ $coupon->code }}', {{ $coupon->is_enabled ? 'true' : 'false' }})"
                                >

                                    @csrf

                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="coupon-action toggle"
                                        title="{{ $coupon->is_enabled ? 'تعطيل' : 'تفعيل' }}"
                                    >
                                        {{ $coupon->is_enabled ? '⏸' : '▶' }}
                                    </button>

                                </form>


                                {{-- Delete --}}

                                <form
                                    method="POST"
                                    action="{{ route('admin.coupons.destroy', $coupon) }}"
                                    class="coupon-action-form"
                                    onsubmit="return confirmDeleteCoupon(this, '{{ $coupon->code }}')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="coupon-action delete"
                                        title="حذف"
                                    >
                                        ×
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7">

                            <div class="coupon-empty">

                                <div class="coupon-empty-icon">
                                    🏷️
                                </div>

                                <div class="coupon-empty-title">
                                    لا توجد أكواد خصم
                                </div>

                                <div class="coupon-empty-text">
                                    لا توجد نتائج مطابقة للبحث أو الفلترة الحالية.
                                </div>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}

    @if ($coupons->hasPages())

        <div class="coupon-pagination">

            <div class="coupon-pagination-info">

                عرض
                {{ $coupons->firstItem() }}
                -
                {{ $coupons->lastItem() }}
                من
                {{ $coupons->total() }}

            </div>


            <div class="coupon-pagination-links">

                {{ $coupons->onEachSide(1)->links() }}

            </div>

        </div>

    @endif

</div>
```

</div>

{{-- Modal --}}

<div
    class="coupon-modal-overlay"
    id="couponModal"
>

```
<div
    class="coupon-modal"
    onclick="event.stopPropagation()"
>

    <div class="coupon-modal-header">

        <div
            class="coupon-modal-title"
            id="couponModalTitle"
        >
            إضافة كود خصم
        </div>

        <button
            type="button"
            class="coupon-modal-close"
            onclick="closeCouponModal()"
        >
            ×
        </button>

    </div>


    <form
        method="POST"
        action="{{ route('admin.coupons.store') }}"
        id="couponForm"
    >

        @csrf

        <input
            type="hidden"
            name="_method"
            id="couponMethod"
            value="POST"
        >

        <input
            type="hidden"
            name="editing_coupon_id"
            id="editingCouponId"
            value="{{ old('editing_coupon_id') }}"
        >


        <div class="coupon-modal-body">

            @if ($errors->any())

                <div class="coupon-general-error">

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif


            <div class="coupon-form-grid">

                {{-- Code --}}

                <div class="coupon-form-group full">

                    <label class="coupon-form-label">
                        كود الخصم
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="code"
                        id="couponCode"
                        class="coupon-input @error('code') has-error @enderror"
                        value="{{ old('code') }}"
                        placeholder="مثال: WELCOME10"
                        maxlength="30"
                        autocomplete="off"
                        required
                    >

                    @error('code')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="coupon-help">
                        استخدم الأحرف الإنجليزية والأرقام والشرطة والشرطة السفلية فقط
                    </div>

                </div>


                {{-- Type --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        نوع الخصم
                        <span>*</span>
                    </label>

                    <select
                        name="type"
                        id="couponType"
                        class="coupon-form-select @error('type') has-error @enderror"
                        required
                    >

                        <option
                            value="percentage"
                            @selected(old('type', 'percentage') === 'percentage')
                        >
                            نسبة مئوية
                        </option>

                        <option
                            value="fixed"
                            @selected(old('type') === 'fixed')
                        >
                            مبلغ ثابت
                        </option>

                    </select>

                    @error('type')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Value --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        قيمة الخصم
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        name="value"
                        id="couponValue"
                        class="coupon-input @error('value') has-error @enderror"
                        value="{{ old('value') }}"
                        min="1"
                        step="1"
                        placeholder="مثال: 10"
                        required
                    >

                    @error('value')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Minimum --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        الحد الأدنى للطلب
                    </label>

                    <input
                        type="number"
                        name="minimum_order"
                        id="couponMinOrder"
                        class="coupon-input @error('minimum_order') has-error @enderror"
                        value="{{ old('minimum_order', 0) }}"
                        min="0"
                        step="1000"
                        placeholder="0"
                    >

                    @error('minimum_order')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="coupon-help">
                        أقل قيمة يجب أن يصل إليها الطلب حتى يمكن استخدام الكود
                    </div>

                </div>


                {{-- Usage limit --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        حد الاستخدام
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        name="usage_limit"
                        id="couponUsageLimit"
                        class="coupon-input @error('usage_limit') has-error @enderror"
                        value="{{ old('usage_limit', 100) }}"
                        min="1"
                        step="1"
                        placeholder="مثال: 100"
                        required
                    >

                    @error('usage_limit')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="coupon-help">
                        إجمالي عدد المرات التي يمكن لجميع العملاء استخدام الكود فيها
                    </div>

                </div>


                {{-- Customer limit --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        حد الاستخدام لكل عميل
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        name="customer_usage_limit"
                        id="couponCustomerLimit"
                        class="coupon-input @error('customer_usage_limit') has-error @enderror"
                        value="{{ old('customer_usage_limit', 1) }}"
                        min="1"
                        step="1"
                        placeholder="مثال: 1"
                        required
                    >

                    @error('customer_usage_limit')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="coupon-help">
                        عدد المرات التي يستطيع نفس العميل استخدام الكود فيها
                    </div>

                </div>


                {{-- Start --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        تاريخ البداية
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="starts_at"
                        id="couponStartDate"
                        class="coupon-input @error('starts_at') has-error @enderror"
                        value="{{ old('starts_at') }}"
                        required
                    >

                    @error('starts_at')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- End --}}

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        تاريخ النهاية
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="ends_at"
                        id="couponEndDate"
                        class="coupon-input @error('ends_at') has-error @enderror"
                        value="{{ old('ends_at') }}"
                        required
                    >

                    @error('ends_at')
                        <div class="coupon-form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

        </div>


        <div class="coupon-modal-footer">

            <button
                type="button"
                class="coupon-cancel-btn"
                onclick="closeCouponModal()"
            >
                إلغاء
            </button>

            <button
                type="submit"
                class="coupon-save-btn"
                id="couponSaveBtn"
            >
                حفظ الكود
            </button>

        </div>

    </form>

</div>
```

</div>

<div
    class="coupon-toast"
    id="couponToast"
></div>

@endsection

@section('scripts')

<script>
    (() => {

        'use strict';


        /*
        |--------------------------------------------------------------------------
        | Elements
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById('couponModal');

        const form =
            document.getElementById('couponForm');

        const methodInput =
            document.getElementById('couponMethod');

        const editingIdInput =
            document.getElementById('editingCouponId');

        const modalTitle =
            document.getElementById('couponModalTitle');

        const saveButton =
            document.getElementById('couponSaveBtn');

        const codeInput =
            document.getElementById('couponCode');

        const typeInput =
            document.getElementById('couponType');

        const valueInput =
            document.getElementById('couponValue');

        const minOrderInput =
            document.getElementById('couponMinOrder');

        const usageLimitInput =
            document.getElementById('couponUsageLimit');

        const customerLimitInput =
            document.getElementById('couponCustomerLimit');

        const startDateInput =
            document.getElementById('couponStartDate');

        const endDateInput =
            document.getElementById('couponEndDate');


        /*
        |--------------------------------------------------------------------------
        | Routes
        |--------------------------------------------------------------------------
        */

        const storeUrl =
            @json(route('admin.coupons.store'));

        const updateUrlTemplate =
            @json(route('admin.coupons.update', ['coupon' => '__COUPON__']));


        /*
        |--------------------------------------------------------------------------
        | Existing validation state
        |--------------------------------------------------------------------------
        */

        const hasServerErrors =
            @json($errors->any());

        const oldEditingId =
            @json(old('editing_coupon_id'));


        /*
        |--------------------------------------------------------------------------
        | Open modal
        |--------------------------------------------------------------------------
        */

        window.openCouponModal = function () {

            editingIdInput.value = '';

            methodInput.value = 'POST';

            form.action = storeUrl;

            modalTitle.textContent =
                'إضافة كود خصم';

            saveButton.textContent =
                'حفظ الكود';

            resetForm();

            clearDisabledFields();

            modal.classList.add('show');

            setTimeout(() => {
                codeInput.focus();
            }, 100);

        };


        /*
        |--------------------------------------------------------------------------
        | Close modal
        |--------------------------------------------------------------------------
        */

        window.closeCouponModal = function () {

            modal.classList.remove('show');

        };


        /*
        |--------------------------------------------------------------------------
        | Reset form
        |--------------------------------------------------------------------------
        */

        function resetForm() {

            codeInput.value = '';

            typeInput.value = 'percentage';

            valueInput.value = '';

            minOrderInput.value = '0';

            usageLimitInput.value = '100';

            customerLimitInput.value = '1';

            startDateInput.value = '';

            endDateInput.value = '';

        }


        /*
        |--------------------------------------------------------------------------
        | Edit coupon
        |--------------------------------------------------------------------------
        */

        window.editCoupon = function (button) {

            const id =
                button.dataset.id;

            if (!id) {
                return;
            }

            editingIdInput.value = id;

            methodInput.value = 'PUT';

            form.action =
                updateUrlTemplate.replace(
                    '__COUPON__',
                    encodeURIComponent(id)
                );

            modalTitle.textContent =
                'تعديل كود الخصم';

            saveButton.textContent =
                'حفظ التعديلات';


            codeInput.value =
                button.dataset.code || '';

            typeInput.value =
                button.dataset.type || 'percentage';

            valueInput.value =
                button.dataset.value || '';

            minOrderInput.value =
                button.dataset.minimumOrder || '0';

            usageLimitInput.value =
                button.dataset.usageLimit || '100';

            customerLimitInput.value =
                button.dataset.customerLimit || '1';

            startDateInput.value =
                button.dataset.start || '';

            endDateInput.value =
                button.dataset.end || '';


            const used =
                Number(button.dataset.used || 0);


            /*
            |--------------------------------------------------------------------------
            | If already used:
            | Backend will reject changes to the protected fields.
            | Disable them visually too.
            |--------------------------------------------------------------------------
            */

            if (used > 0) {

                codeInput.disabled = true;
                typeInput.disabled = true;
                valueInput.disabled = true;
                minOrderInput.disabled = true;
                usageLimitInput.disabled = true;
                customerLimitInput.disabled = true;

                /*
                 * Disabled inputs are not submitted.
                 * Therefore create hidden values so the backend
                 * still receives the unchanged protected values.
                 */

                ensureHiddenProtectedValues(button);

            } else {

                clearDisabledFields();

            }


            modal.classList.add('show');

        };


        /*
        |--------------------------------------------------------------------------
        | Hidden protected values for used coupons
        |--------------------------------------------------------------------------
        */

        function ensureHiddenProtectedValues(button) {

            removeProtectedHiddenInputs();


            const values = {
                code: button.dataset.code || '',
                type: button.dataset.type || 'percentage',
                value: button.dataset.value || '',
                minimum_order: button.dataset.minimumOrder || '0',
                usage_limit: button.dataset.usageLimit || '100',
                customer_usage_limit: button.dataset.customerLimit || '1',
            };


            Object.entries(values).forEach(
                ([name, value]) => {

                    const input =
                        document.createElement('input');

                    input.type = 'hidden';
                    input.name = name;
                    input.value = value;
                    input.dataset.protectedCouponField = 'true';

                    form.appendChild(input);

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Remove hidden protected values
        |--------------------------------------------------------------------------
        */

        function removeProtectedHiddenInputs() {

            form.querySelectorAll(
                '[data-protected-coupon-field="true"]'
            ).forEach(input => {
                input.remove();
            });

        }


        /*
        |--------------------------------------------------------------------------
        | Clear disabled fields
        |--------------------------------------------------------------------------
        */

        function clearDisabledFields() {

            removeProtectedHiddenInputs();

            codeInput.disabled = false;
            typeInput.disabled = false;
            valueInput.disabled = false;
            minOrderInput.disabled = false;
            usageLimitInput.disabled = false;
            customerLimitInput.disabled = false;

        }


        /*
        |--------------------------------------------------------------------------
        | Code normalization
        |--------------------------------------------------------------------------
        */

        codeInput.addEventListener(
            'input',
            function () {

                this.value =
                    this.value
                        .toUpperCase()
                        .replace(/[^A-Z0-9_-]/g, '');

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Submit protection
        |--------------------------------------------------------------------------
        */

        form.addEventListener(
            'submit',
            function () {

                saveButton.disabled = true;

                saveButton.textContent =
                    methodInput.value === 'PUT'
                        ? 'جاري التعديل...'
                        : 'جاري الإنشاء...';

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Overlay click
        |--------------------------------------------------------------------------
        */

        modal.addEventListener(
            'click',
            function (event) {

                if (event.target === modal) {
                    return;
                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | ESC
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key === 'Escape' &&
                    modal.classList.contains('show')
                ) {

                    event.preventDefault();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Delete confirmation
        |--------------------------------------------------------------------------
        */

        window.confirmDeleteCoupon =
            function (formElement, code) {

                return window.confirm(
                    'هل أنت متأكد من حذف الكود ' +
                    code +
                    ' ؟'
                );

            };


        /*
        |--------------------------------------------------------------------------
        | Toggle confirmation
        |--------------------------------------------------------------------------
        */

        window.confirmToggleCoupon =
            function (
                formElement,
                code,
                currentlyEnabled
            ) {

                const action =
                    currentlyEnabled
                        ? 'تعطيل'
                        : 'تفعيل';

                return window.confirm(
                    'هل تريد ' +
                    action +
                    ' الكود ' +
                    code +
                    ' ؟'
                );

            };


        /*
        |--------------------------------------------------------------------------
        | Show toast
        |--------------------------------------------------------------------------
        */

        function showToast(
            message,
            type = 'success'
        ) {

            const toast =
                document.getElementById(
                    'couponToast'
                );

            toast.textContent =
                message;

            toast.classList.remove(
                'show',
                'error',
                'success'
            );

            toast.classList.add(
                'show',
                type
            );


            clearTimeout(
                window.couponToastTimer
            );


            window.couponToastTimer =
                setTimeout(() => {

                    toast.classList.remove(
                        'show'
                    );

                }, 3000);

        }


        /*
        |--------------------------------------------------------------------------
        | Server success message
        |--------------------------------------------------------------------------
        */

        @if (session('success'))

            showToast(
                @json(session('success')),
                'success'
            );

        @endif


        /*
        |--------------------------------------------------------------------------
        | Server validation errors
        |--------------------------------------------------------------------------
        */

        if (
            hasServerErrors &&
            oldEditingId
        ) {

            /*
             * Validation failed during update.
             * Re-open update modal automatically.
             */

            editingIdInput.value =
                oldEditingId;

            methodInput.value =
                'PUT';

            form.action =
                updateUrlTemplate.replace(
                    '__COUPON__',
                    encodeURIComponent(
                        oldEditingId
                    )
                );

            modalTitle.textContent =
                'تعديل كود الخصم';

            saveButton.textContent =
                'حفظ التعديلات';

            modal.classList.add('show');

        } else if (hasServerErrors) {

            /*
             * Validation failed during create.
             */

            modalTitle.textContent =
                'إضافة كود خصم';

            methodInput.value =
                'POST';

            form.action =
                storeUrl;

            modal.classList.add('show');

        }


        /*
        |--------------------------------------------------------------------------
        | Re-enable button if server validation happened
        |--------------------------------------------------------------------------
        */

        if (hasServerErrors) {

            saveButton.disabled = false;

        }

    })();
</script>

@endsection
