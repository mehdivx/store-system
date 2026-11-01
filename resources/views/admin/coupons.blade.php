
@extends('admin.layout')

@section('title', 'أكواد الخصم')
@section('page-title', 'أكواد الخصم')
@section('page-description', 'إدارة أكواد الخصم الخاصة بالمتجر')

@section('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/admin/coupons.css') }}"
    >
@endsection

@section('content')

<div
    class="coupon-page"
    id="couponPage"
    data-success-message="{{ session('success', '') }}"
    data-has-errors="{{ $errors->any() ? '1' : '0' }}"
    data-old-editing-id="{{ old('editing_coupon_id', '') }}"
>

    {{-- الإحصائيات --}}

    <div class="coupon-stats">

        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">إجمالي الأكواد</span>
                <div class="coupon-stat-icon">🏷️</div>
            </div>
            <div class="coupon-stat-value">
                {{ number_format($stats['total']) }}
            </div>
        </div>

        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">الأكواد الفعالة</span>
                <div class="coupon-stat-icon">✓</div>
            </div>
            <div class="coupon-stat-value">
                {{ number_format($stats['active']) }}
            </div>
        </div>

        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">الأكواد المجدولة</span>
                <div class="coupon-stat-icon">◷</div>
            </div>
            <div class="coupon-stat-value">
                {{ number_format($stats['scheduled']) }}
            </div>
        </div>

        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">إجمالي الاستخدام</span>
                <div class="coupon-stat-icon">↗</div>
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

        <select name="status" class="coupon-select">

            <option value="">كل الحالات</option>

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
            class="coupon-btn coupon-btn-secondary coupon-reset-btn"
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

                            {{-- الكود --}}

                            <td>
                                <span class="coupon-code">
                                    {{ $coupon->code }}
                                </span>
                            </td>

                            {{-- قيمة الخصم --}}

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

                            {{-- الحد الأدنى --}}

                            <td>
                                @if ((int) $coupon->minimum_order > 0)
                                    {{ number_format((int) $coupon->minimum_order) }}
                                    د.ع
                                @else
                                    بدون حد أدنى
                                @endif
                            </td>

                            {{-- الاستخدام --}}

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

                            {{-- الفترة --}}

                            <td>
                                <div class="coupon-period">
                                    {{ $startDisplay }}
                                    –
                                    {{ $endDisplay }}
                                </div>
                            </td>

                            {{-- الحالة --}}

                            <td>
                                <span
                                    class="status-badge {{ $statusClasses[$statusValue] ?? 'status-expired' }}"
                                >
                                    {{ $statusLabels[$statusValue] ?? 'غير معروف' }}
                                </span>
                            </td>

                            {{-- الإجراءات --}}

                            <td>
                                <div class="coupon-actions">

                                    {{-- عرض الاستخدامات --}}

                                    <a
                                        href="{{ route('admin.coupons.show', $coupon) }}"
                                        class="coupon-action view"
                                        title="عرض الاستخدامات"
                                    >
                                        👁
                                    </a>

                                    {{-- تعديل --}}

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

                                    {{-- تفعيل وتعطيل --}}

                                    <form
                                        method="POST"
                                        action="{{ route('admin.coupons.toggle', $coupon) }}"
                                        class="coupon-action-form"
                                        onsubmit="return confirmToggleCoupon(this, {{ Illuminate\Support\Js::from($coupon->code) }}, {{ $coupon->is_enabled ? 'true' : 'false' }})"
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

                                    {{-- حذف --}}

                                    <form
                                        method="POST"
                                        action="{{ route('admin.coupons.destroy', $coupon) }}"
                                        class="coupon-action-form"
                                        onsubmit="return confirmDeleteCoupon(this, {{ Illuminate\Support\Js::from($coupon->code) }})"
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
                                    <div class="coupon-empty-icon">🏷️</div>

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

        {{-- ترقيم الصفحات --}}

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

</div>

{{-- نافذة إضافة وتعديل الكود --}}

<div
    class="coupon-modal-overlay"
    id="couponModal"
>

    <div class="coupon-modal">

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
                aria-label="إغلاق"
            >
                ×
            </button>

        </div>

        <form
            method="POST"
            action="{{ route('admin.coupons.store') }}"
            data-update-url="{{ route('admin.coupons.update', ['coupon' => '__COUPON__']) }}"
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

                    {{-- الكود --}}

                    <div class="coupon-form-group full">

                        <label for="couponCode" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                        <div class="coupon-help">
                            استخدم الأحرف الإنجليزية والأرقام والشرطة والشرطة السفلية فقط
                        </div>

                    </div>

                    {{-- نوع الخصم --}}

                    <div class="coupon-form-group">

                        <label for="couponType" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- قيمة الخصم --}}

                    <div class="coupon-form-group">

                        <label for="couponValue" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- الحد الأدنى --}}

                    <div class="coupon-form-group">

                        <label for="couponMinOrder" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                        <div class="coupon-help">
                            أقل قيمة يجب أن يصل إليها الطلب حتى يمكن استخدام الكود
                        </div>

                    </div>

                    {{-- حد الاستخدام --}}

                    <div class="coupon-form-group">

                        <label for="couponUsageLimit" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                        <div class="coupon-help">
                            إجمالي عدد المرات التي يمكن لجميع العملاء استخدام الكود فيها
                        </div>

                    </div>

                    {{-- حد الاستخدام لكل عميل --}}

                    <div class="coupon-form-group">

                        <label for="couponCustomerLimit" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                        <div class="coupon-help">
                            عدد المرات التي يستطيع نفس العميل استخدام الكود فيها
                        </div>

                    </div>

                    {{-- تاريخ البداية --}}

                    <div class="coupon-form-group">

                        <label for="couponStartDate" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- تاريخ النهاية --}}

                    <div class="coupon-form-group">

                        <label for="couponEndDate" class="coupon-form-label">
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
                            <div class="coupon-form-error">{{ $message }}</div>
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

</div>

<div
    class="coupon-toast"
    id="couponToast"
    role="status"
    aria-live="polite"
></div>

@endsection

@section('scripts')
    <script src="{{ asset('js/admin/coupons.js') }}" defer></script>
@endsection
