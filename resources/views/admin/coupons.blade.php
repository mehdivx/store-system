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
        min-width: 950px;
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

    .coupon-actions {
        display: flex;
        align-items: center;
        gap: 6px;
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
    }

    .coupon-action:hover {
        background: #f6f6f6;
    }

    .coupon-action.delete:hover {
        color: #b42318;
        border-color: #f0caca;
        background: #fff7f7;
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
    }

    .coupon-input:focus,
    .coupon-form-select:focus {
        border-color: #999;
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
    }

    .coupon-toast.show {
        opacity: 1;
        transform: translateY(0);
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
    }
</style>
@endsection


@section('content')

<div class="coupon-page">

    <!-- الإحصائيات -->

    <div class="coupon-stats">

        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">إجمالي الأكواد</span>
                <div class="coupon-stat-icon">🏷️</div>
            </div>

            <div class="coupon-stat-value" id="totalCoupons">
                6
            </div>
        </div>


        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">الأكواد الفعالة</span>
                <div class="coupon-stat-icon">✓</div>
            </div>

            <div class="coupon-stat-value" id="activeCoupons">
                3
            </div>
        </div>


        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">الأكواد المجدولة</span>
                <div class="coupon-stat-icon">◷</div>
            </div>

            <div class="coupon-stat-value" id="scheduledCoupons">
                1
            </div>
        </div>


        <div class="coupon-stat">
            <div class="coupon-stat-top">
                <span class="coupon-stat-label">إجمالي الاستخدام</span>
                <div class="coupon-stat-icon">↗</div>
            </div>

            <div class="coupon-stat-value" id="totalUsage">
                218
            </div>
        </div>

    </div>


    <!-- شريط الأدوات -->

    <div class="coupon-toolbar">

        <div class="coupon-search">
            <span>⌕</span>

            <input
                type="text"
                id="couponSearch"
                placeholder="ابحث عن كود الخصم..."
            >
        </div>


        <select id="couponStatusFilter" class="coupon-select">

            <option value="">كل الحالات</option>
            <option value="active">فعال</option>
            <option value="scheduled">مجدول</option>
            <option value="expired">منتهي</option>
            <option value="disabled">معطل</option>

        </select>


        <button
            type="button"
            class="coupon-btn coupon-btn-secondary"
            onclick="resetCouponFilters()"
        >
            إعادة ضبط
        </button>


        <button
            type="button"
            class="coupon-btn coupon-btn-primary"
            onclick="openCouponModal()"
        >
            + إضافة كود خصم
        </button>

    </div>


    <!-- الجدول -->

    <div class="coupon-table-wrap">

        <div class="coupon-table-header">

            <div class="coupon-table-title">
                أكواد الخصم
            </div>

            <div class="coupon-table-count">
                <span id="visibleCouponCount">6</span>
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


                <tbody id="couponTableBody">

                    <tr
                        data-id="1"
                        data-code="WELCOME10"
                        data-type="percentage"
                        data-value="10"
                        data-min="50000"
                        data-limit="100"
                        data-customer-limit="1"
                        data-start="2026-09-10"
                        data-end="2026-09-30"
                        data-used="42"
                        data-status="active"
                    >

                        <td>
                            <span class="coupon-code">
                                WELCOME10
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                10%
                            </span>
                        </td>

                        <td>
                            50,000 د.ع
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    42 / 100
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: 1 مرة
                                </div>

                            </div>

                        </td>

                        <td>
                            10 سبتمبر – 30 سبتمبر
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                فعال
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="2"
                        data-code="SAVE20"
                        data-type="percentage"
                        data-value="20"
                        data-min="100000"
                        data-limit="50"
                        data-customer-limit="2"
                        data-start="2026-09-05"
                        data-end="2026-09-25"
                        data-used="18"
                        data-status="active"
                    >

                        <td>
                            <span class="coupon-code">
                                SAVE20
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                20%
                            </span>
                        </td>

                        <td>
                            100,000 د.ع
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    18 / 50
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: مرتان
                                </div>

                            </div>

                        </td>

                        <td>
                            5 سبتمبر – 25 سبتمبر
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                فعال
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="3"
                        data-code="BASRA5000"
                        data-type="fixed"
                        data-value="5000"
                        data-min="75000"
                        data-limit="100"
                        data-customer-limit="1"
                        data-start="2026-09-01"
                        data-end="2026-09-20"
                        data-used="67"
                        data-status="active"
                    >

                        <td>
                            <span class="coupon-code">
                                BASRA5000
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                5,000 د.ع
                            </span>
                        </td>

                        <td>
                            75,000 د.ع
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    67 / 100
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: 1 مرة
                                </div>

                            </div>

                        </td>

                        <td>
                            1 سبتمبر – 20 سبتمبر
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                فعال
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="4"
                        data-code="NEWSTORE15"
                        data-type="percentage"
                        data-value="15"
                        data-min="0"
                        data-limit="200"
                        data-customer-limit="1"
                        data-start="2026-09-20"
                        data-end="2026-10-20"
                        data-used="0"
                        data-status="scheduled"
                    >

                        <td>
                            <span class="coupon-code">
                                NEWSTORE15
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                15%
                            </span>
                        </td>

                        <td>
                            بدون حد أدنى
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    0 / 200
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: 1 مرة
                                </div>

                            </div>

                        </td>

                        <td>
                            20 سبتمبر – 20 أكتوبر
                        </td>

                        <td>
                            <span class="status-badge status-scheduled">
                                مجدول
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="5"
                        data-code="SUMMER25"
                        data-type="percentage"
                        data-value="25"
                        data-min="100000"
                        data-limit="80"
                        data-customer-limit="1"
                        data-start="2026-08-01"
                        data-end="2026-08-31"
                        data-used="80"
                        data-status="expired"
                    >

                        <td>
                            <span class="coupon-code">
                                SUMMER25
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                25%
                            </span>
                        </td>

                        <td>
                            100,000 د.ع
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    80 / 80
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: 1 مرة
                                </div>

                            </div>

                        </td>

                        <td>
                            1 أغسطس – 31 أغسطس
                        </td>

                        <td>
                            <span class="status-badge status-expired">
                                منتهي
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="6"
                        data-code="VIP10"
                        data-type="percentage"
                        data-value="10"
                        data-min="150000"
                        data-limit="50"
                        data-customer-limit="3"
                        data-start="2026-09-01"
                        data-end="2026-09-30"
                        data-used="11"
                        data-status="disabled"
                    >

                        <td>
                            <span class="coupon-code">
                                VIP10
                            </span>
                        </td>

                        <td>
                            <span class="discount-value">
                                10%
                            </span>
                        </td>

                        <td>
                            150,000 د.ع
                        </td>

                        <td>

                            <div class="usage-info">

                                <div class="usage-main">
                                    11 / 50
                                </div>

                                <div class="usage-sub">
                                    لكل عميل: 3 مرات
                                </div>

                            </div>

                        </td>

                        <td>
                            1 سبتمبر – 30 سبتمبر
                        </td>

                        <td>
                            <span class="status-badge status-disabled">
                                معطل
                            </span>
                        </td>

                        <td>

                            <div class="coupon-actions">

                                <button
                                    type="button"
                                    class="coupon-action"
                                    onclick="editCoupon(this)"
                                >
                                    ✎
                                </button>

                                <button
                                    type="button"
                                    class="coupon-action delete"
                                    onclick="deleteCoupon(this)"
                                >
                                    ×
                                </button>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Modal -->

<div
    class="coupon-modal-overlay"
    id="couponModal"
>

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


        <div class="coupon-modal-body">

            <div class="coupon-form-grid">

                <!-- الكود -->

                <div class="coupon-form-group full">

                    <label class="coupon-form-label">
                        كود الخصم
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="couponCode"
                        class="coupon-input"
                        placeholder="مثال: WELCOME10"
                        maxlength="30"
                        autocomplete="off"
                    >

                    <div class="coupon-help">
                        استخدم الأحرف الإنجليزية والأرقام والشرطة والشرطة السفلية فقط
                    </div>

                </div>


                <!-- نوع الخصم -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        نوع الخصم
                        <span>*</span>
                    </label>

                    <select
                        id="couponType"
                        class="coupon-form-select"
                    >

                        <option value="percentage">
                            نسبة مئوية
                        </option>

                        <option value="fixed">
                            مبلغ ثابت
                        </option>

                    </select>

                </div>


                <!-- قيمة الخصم -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        قيمة الخصم
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="couponValue"
                        class="coupon-input"
                        min="0"
                        step="1"
                        placeholder="مثال: 10"
                    >

                </div>


                <!-- الحد الأدنى -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        الحد الأدنى للطلب
                    </label>

                    <input
                        type="number"
                        id="couponMinOrder"
                        class="coupon-input"
                        min="0"
                        step="1000"
                        value="0"
                        placeholder="0"
                    >

                    <div class="coupon-help">
                        أقل قيمة يجب أن يصل إليها الطلب حتى يمكن استخدام الكود
                    </div>

                </div>


                <!-- حد الاستخدام -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        حد الاستخدام
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="couponUsageLimit"
                        class="coupon-input"
                        min="1"
                        step="1"
                        value="100"
                        placeholder="مثال: 100"
                    >

                    <div class="coupon-help">
                        إجمالي عدد المرات التي يمكن لجميع العملاء استخدام الكود فيها
                    </div>

                </div>


                <!-- حد الاستخدام لكل عميل -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        حد الاستخدام لكل عميل
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="couponCustomerLimit"
                        class="coupon-input"
                        min="1"
                        step="1"
                        value="1"
                        placeholder="مثال: 1"
                    >

                    <div class="coupon-help">
                        عدد المرات التي يستطيع نفس العميل استخدام الكود فيها
                    </div>

                </div>


                <!-- تاريخ البداية -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        تاريخ البداية
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="couponStartDate"
                        class="coupon-input"
                    >

                </div>


                <!-- تاريخ النهاية -->

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        تاريخ النهاية
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="couponEndDate"
                        class="coupon-input"
                    >

                </div>

            </div>

        </div>


        <div class="coupon-modal-footer">

            <button
                type="button"
                class="coupon-save-btn"
                id="couponSaveBtn"
                onclick="saveCoupon()"
            >
                حفظ الكود
            </button>

        </div>

    </div>

</div>


<div
    class="coupon-toast"
    id="couponToast"
></div>


@endsection


@section('scripts')

<script>

    let editingCouponId = null;


    const couponModal =
        document.getElementById('couponModal');

    const couponCode =
        document.getElementById('couponCode');

    const couponType =
        document.getElementById('couponType');

    const couponValue =
        document.getElementById('couponValue');

    const couponMinOrder =
        document.getElementById('couponMinOrder');

    const couponUsageLimit =
        document.getElementById('couponUsageLimit');

    const couponCustomerLimit =
        document.getElementById('couponCustomerLimit');

    const couponStartDate =
        document.getElementById('couponStartDate');

    const couponEndDate =
        document.getElementById('couponEndDate');

    const couponSearch =
        document.getElementById('couponSearch');

    const couponStatusFilter =
        document.getElementById('couponStatusFilter');


    /*
    |--------------------------------------------------------------------------
    | فتح النافذة
    |--------------------------------------------------------------------------
    */

    function openCouponModal() {

        editingCouponId = null;

        document.getElementById('couponModalTitle').textContent =
            'إضافة كود خصم';

        resetCouponForm();

        couponModal.classList.add('show');

        setTimeout(() => {
            couponCode.focus();
        }, 100);

    }


    /*
    |--------------------------------------------------------------------------
    | إغلاق النافذة
    |--------------------------------------------------------------------------
    */

    function closeCouponModal() {

        couponModal.classList.remove('show');

        editingCouponId = null;

    }


    /*
    |--------------------------------------------------------------------------
    | منع الإغلاق عند الضغط خارج النافذة
    |--------------------------------------------------------------------------
    */

    couponModal.addEventListener('click', function (event) {

        if (event.target === couponModal) {

            event.preventDefault();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | منع ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            couponModal.classList.contains('show')
        ) {

            event.preventDefault();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | إعادة ضبط النموذج
    |--------------------------------------------------------------------------
    */

    function resetCouponForm() {

        couponCode.value = '';

        couponType.value = 'percentage';

        couponValue.value = '';

        couponMinOrder.value = 0;

        couponUsageLimit.value = 100;

        couponCustomerLimit.value = 1;

        couponStartDate.value = '';

        couponEndDate.value = '';

    }


    /*
    |--------------------------------------------------------------------------
    | تحويل الكود إلى أحرف كبيرة
    |--------------------------------------------------------------------------
    */

    couponCode.addEventListener('input', function () {

        this.value = this.value
            .toUpperCase()
            .replace(/[^A-Z0-9_-]/g, '');

    });


    /*
    |--------------------------------------------------------------------------
    | إضافة / تعديل
    |--------------------------------------------------------------------------
    */

    function saveCoupon() {

        const code =
            couponCode.value.trim();

        const type =
            couponType.value;

        const value =
            Number(couponValue.value);

        const minOrder =
            Number(couponMinOrder.value);

        const usageLimit =
            Number(couponUsageLimit.value);

        const customerLimit =
            Number(couponCustomerLimit.value);

        const startDate =
            couponStartDate.value;

        const endDate =
            couponEndDate.value;


        /*
        |--------------------------------------------------------------------------
        | التحقق
        |--------------------------------------------------------------------------
        */

        if (!code) {

            showCouponToast(
                'يرجى إدخال كود الخصم'
            );

            couponCode.focus();

            return;

        }


        if (!/^[A-Z0-9_-]+$/.test(code)) {

            showCouponToast(
                'كود الخصم يحتوي على أحرف غير مسموحة'
            );

            couponCode.focus();

            return;

        }


        if (!value || value <= 0) {

            showCouponToast(
                'يرجى إدخال قيمة صحيحة للخصم'
            );

            couponValue.focus();

            return;

        }


        if (
            type === 'percentage' &&
            value > 100
        ) {

            showCouponToast(
                'نسبة الخصم لا يمكن أن تتجاوز 100%'
            );

            couponValue.focus();

            return;

        }


        if (minOrder < 0) {

            showCouponToast(
                'الحد الأدنى للطلب غير صحيح'
            );

            couponMinOrder.focus();

            return;

        }


        if (!usageLimit || usageLimit <= 0) {

            showCouponToast(
                'يرجى تحديد حد الاستخدام'
            );

            couponUsageLimit.focus();

            return;

        }


        if (
            !customerLimit ||
            customerLimit <= 0
        ) {

            showCouponToast(
                'يرجى تحديد حد الاستخدام لكل عميل'
            );

            couponCustomerLimit.focus();

            return;

        }


        if (!startDate) {

            showCouponToast(
                'يرجى تحديد تاريخ البداية'
            );

            couponStartDate.focus();

            return;

        }


        if (!endDate) {

            showCouponToast(
                'يرجى تحديد تاريخ النهاية'
            );

            couponEndDate.focus();

            return;

        }


        if (endDate < startDate) {

            showCouponToast(
                'تاريخ النهاية يجب أن يكون بعد تاريخ البداية'
            );

            couponEndDate.focus();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | التحقق من الخصم الثابت
        |--------------------------------------------------------------------------
        */

        if (
            type === 'fixed' &&
            minOrder > 0 &&
            value >= minOrder
        ) {

            showCouponToast(
                'قيمة الخصم يجب أن تكون أقل من الحد الأدنى للطلب'
            );

            couponValue.focus();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | حالة زر الحفظ
        |--------------------------------------------------------------------------
        */

        const saveButton =
            document.getElementById('couponSaveBtn');

        saveButton.disabled = true;

        saveButton.textContent =
            'جاري الحفظ...';


        setTimeout(() => {

            saveButton.disabled = false;

            saveButton.textContent =
                'حفظ الكود';


            /*
            |--------------------------------------------------------------------------
            | حاليا Frontend فقط
            |--------------------------------------------------------------------------
            */

            if (editingCouponId) {

                showCouponToast(
                    'تم تعديل كود الخصم بنجاح'
                );

            } else {

                showCouponToast(
                    'تم إنشاء كود الخصم بنجاح'
                );

            }


            closeCouponModal();

        }, 700);

    }


    /*
    |--------------------------------------------------------------------------
    | تعديل كود
    |--------------------------------------------------------------------------
    */

    function editCoupon(button) {

        const row =
            button.closest('tr');

        editingCouponId =
            row.dataset.id;


        document.getElementById('couponModalTitle').textContent =
            'تعديل كود الخصم';


        couponCode.value =
            row.dataset.code || '';

        couponType.value =
            row.dataset.type || 'percentage';

        couponValue.value =
            row.dataset.value || '';

        couponMinOrder.value =
            row.dataset.min || 0;

        couponUsageLimit.value =
            row.dataset.limit || 100;

        couponCustomerLimit.value =
            row.dataset.customerLimit || 1;

        couponStartDate.value =
            row.dataset.start || '';

        couponEndDate.value =
            row.dataset.end || '';


        couponModal.classList.add('show');

    }


    /*
    |--------------------------------------------------------------------------
    | حذف كود
    |--------------------------------------------------------------------------
    */

    function deleteCoupon(button) {

        const row =
            button.closest('tr');

        const code =
            row.dataset.code;


        const confirmed =
            confirm(
                'هل أنت متأكد من حذف الكود ' +
                code +
                ' ؟'
            );


        if (!confirmed) {

            return;

        }


        row.remove();

        updateCouponStats();

        filterCoupons();

        showCouponToast(
            'تم حذف كود الخصم بنجاح'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | البحث
    |--------------------------------------------------------------------------
    */

    couponSearch.addEventListener(
        'input',
        filterCoupons
    );


    /*
    |--------------------------------------------------------------------------
    | فلترة الحالة
    |--------------------------------------------------------------------------
    */

    couponStatusFilter.addEventListener(
        'change',
        filterCoupons
    );


    /*
    |--------------------------------------------------------------------------
    | فلترة الأكواد
    |--------------------------------------------------------------------------
    */

    function filterCoupons() {

        const search =
            couponSearch.value
                .trim()
                .toLowerCase();

        const status =
            couponStatusFilter.value;

        const rows =
            document.querySelectorAll(
                '#couponTableBody tr'
            );


        let visible = 0;


        rows.forEach(row => {

            const code =
                (row.dataset.code || '')
                    .toLowerCase();

            const rowStatus =
                row.dataset.status || '';


            const matchesSearch =
                !search ||
                code.includes(search);


            const matchesStatus =
                !status ||
                rowStatus === status;


            if (
                matchesSearch &&
                matchesStatus
            ) {

                row.style.display = '';

                visible++;

            } else {

                row.style.display = 'none';

            }

        });


        document.getElementById(
            'visibleCouponCount'
        ).textContent = visible;

    }


    /*
    |--------------------------------------------------------------------------
    | إعادة ضبط البحث
    |--------------------------------------------------------------------------
    */

    function resetCouponFilters() {

        couponSearch.value = '';

        couponStatusFilter.value = '';

        filterCoupons();

    }


    /*
    |--------------------------------------------------------------------------
    | تحديث الإحصائيات
    |--------------------------------------------------------------------------
    */

    function updateCouponStats() {

        const rows =
            document.querySelectorAll(
                '#couponTableBody tr'
            );


        let total = 0;
        let active = 0;
        let scheduled = 0;
        let usage = 0;


        rows.forEach(row => {

            total++;


            const status =
                row.dataset.status;


            const used =
                Number(
                    row.dataset.used || 0
                );


            usage += used;


            if (status === 'active') {

                active++;

            }


            if (status === 'scheduled') {

                scheduled++;

            }

        });


        document.getElementById(
            'totalCoupons'
        ).textContent = total;


        document.getElementById(
            'activeCoupons'
        ).textContent = active;


        document.getElementById(
            'scheduledCoupons'
        ).textContent = scheduled;


        document.getElementById(
            'totalUsage'
        ).textContent = usage;

    }


    /*
    |--------------------------------------------------------------------------
    | Toast
    |--------------------------------------------------------------------------
    */

    function showCouponToast(message) {

        const toast =
            document.getElementById(
                'couponToast'
            );


        toast.textContent =
            message;


        toast.classList.add('show');


        clearTimeout(
            window.couponToastTimer
        );


        window.couponToastTimer =
            setTimeout(() => {

                toast.classList.remove('show');

            }, 2500);

    }


    /*
    |--------------------------------------------------------------------------
    | تشغيل أولي
    |--------------------------------------------------------------------------
    */

    filterCoupons();

    updateCouponStats();

</script>

@endsection
