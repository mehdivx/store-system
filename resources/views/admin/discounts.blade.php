@extends('admin.layout')

@section('title', 'الخصومات')
@section('page-title', 'الخصومات')
@section('page-description', 'إدارة الخصومات المطبقة على منتجات المتجر')

@section('styles')
<style>

    .page-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .primary-btn {
        height: 38px;
        padding: 0 16px;
        border: 0;
        border-radius: 9px;
        background: #171717;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .primary-btn:hover {
        background: #000;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 12px;
        padding: 18px;
    }

    .stat-label {
        font-size: 11px;
        color: #888;
        margin-bottom: 9px;
    }

    .stat-value {
        font-size: 23px;
        font-weight: 800;
        color: #171717;
    }

    .stat-note {
        margin-top: 6px;
        font-size: 10px;
        color: #999;
    }

    .toolbar {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        flex: 1;
        min-width: 230px;
    }

    .search-box input {
        width: 100%;
        height: 38px;
        border: 1px solid #e2e2e2;
        border-radius: 8px;
        padding: 0 13px;
        font-size: 12px;
        outline: none;
    }

    .search-box input:focus,
    .filter-select:focus,
    .form-input:focus {
        border-color: #aaa;
    }

    .filter-select {
        height: 38px;
        min-width: 150px;
        border: 1px solid #e2e2e2;
        border-radius: 8px;
        background: #fff;
        padding: 0 11px;
        font-size: 12px;
        outline: none;
    }

    .reset-btn {
        height: 38px;
        padding: 0 13px;
        border: 1px solid #e2e2e2;
        border-radius: 8px;
        background: #fff;
        color: #555;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .table-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .discount-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .discount-table th {
        background: #fafafa;
        padding: 13px 15px;
        text-align: right;
        font-size: 10px;
        font-weight: 800;
        color: #777;
        border-bottom: 1px solid #ededed;
        white-space: nowrap;
    }

    .discount-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 11px;
        color: #444;
        vertical-align: middle;
    }

    .discount-table tbody tr:hover {
        background: #fcfcfc;
    }

    .discount-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .product-name {
        font-size: 12px;
        font-weight: 800;
        color: #222;
        margin-bottom: 3px;
    }

    .product-sku {
        font-size: 10px;
        color: #999;
    }

    .discount-value {
        font-size: 13px;
        font-weight: 800;
        color: #222;
    }

    .price-old {
        text-decoration: line-through;
        color: #999;
        font-size: 10px;
        margin-bottom: 3px;
    }

    .price-new {
        font-size: 12px;
        font-weight: 800;
        color: #222;
    }

    .date-range {
        font-size: 10px;
        line-height: 1.7;
        color: #777;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        height: 25px;
        padding: 0 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-active {
        background: #eef8f0;
        color: #28733a;
    }

    .status-scheduled {
        background: #fff7e8;
        color: #9a6811;
    }

    .status-expired {
        background: #f5f5f5;
        color: #888;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        height: 31px;
        padding: 0 10px;
        border: 1px solid #e3e3e3;
        border-radius: 7px;
        background: #fff;
        color: #555;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .action-btn:hover {
        background: #f7f7f7;
    }

    .action-btn.delete {
        color: #b33a3a;
        border-color: #efdada;
    }

    /* Modal */

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.42);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal {
        width: 100%;
        max-width: 620px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }

    .modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #ededed;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .modal-title {
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .modal-close {
        width: 31px;
        height: 31px;
        border: 0;
        border-radius: 7px;
        background: #f5f5f5;
        color: #555;
        font-size: 19px;
        line-height: 1;
        cursor: pointer;
    }

    .modal-close:hover {
        background: #ededed;
    }

    .modal-body {
        padding: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 11px;
        font-weight: 800;
        color: #444;
    }

    .form-input {
        width: 100%;
        height: 39px;
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        padding: 0 11px;
        outline: none;
        font-size: 12px;
        background: #fff;
    }

    textarea.form-input {
        height: 90px;
        padding-top: 10px;
        resize: vertical;
    }

    /* Product search */

    .product-search-box {
        position: relative;
    }

    .product-search-results {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        left: 0;
        background: #fff;
        border: 1px solid #e3e3e3;
        border-radius: 9px;
        box-shadow: 0 12px 30px rgba(0,0,0,.10);
        max-height: 240px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    }

    .product-search-results.show {
        display: block;
    }

    .product-search-result {
        width: 100%;
        border: 0;
        border-bottom: 1px solid #f0f0f0;
        background: #fff;
        padding: 11px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-align: right;
        cursor: pointer;
    }

    .product-search-result:last-child {
        border-bottom: 0;
    }

    .product-search-result:hover {
        background: #f8f8f8;
    }

    .product-result-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .product-result-name {
        font-size: 12px;
        font-weight: 800;
        color: #222;
    }

    .product-result-sku {
        font-size: 10px;
        color: #999;
    }

    .product-result-price {
        font-size: 11px;
        font-weight: 800;
        color: #555;
        white-space: nowrap;
    }

    .no-product-results {
        padding: 18px;
        text-align: center;
        color: #888;
        font-size: 11px;
    }

    .selected-product {
        margin-top: 9px;
        padding: 10px 12px;
        border: 1px solid #e5e5e5;
        border-radius: 9px;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .selected-product-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .selected-product-name {
        font-size: 12px;
        font-weight: 800;
        color: #222;
    }

    .selected-product-sku {
        font-size: 10px;
        color: #999;
    }

    .remove-selected-product {
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 7px;
        background: #ededed;
        color: #555;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
    }

    .discount-type {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .discount-type label {
        cursor: pointer;
    }

    .discount-type input {
        display: none;
    }

    .discount-type span {
        height: 39px;
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #666;
    }

    .discount-type input:checked + span {
        border-color: #171717;
        background: #171717;
        color: #fff;
    }

    .price-preview {
        margin-top: 15px;
        padding: 13px;
        border-radius: 9px;
        background: #fafafa;
        border: 1px solid #ededed;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .preview-label {
        font-size: 10px;
        color: #888;
    }

    .preview-prices {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .preview-old {
        font-size: 11px;
        color: #999;
        text-decoration: line-through;
    }

    .preview-new {
        font-size: 14px;
        font-weight: 800;
        color: #222;
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #ededed;
        display: flex;
        justify-content: flex-end;
        gap: 9px;
    }

    .save-btn {
        height: 38px;
        padding: 0 18px;
        border: 0;
        border-radius: 8px;
        background: #171717;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .toast {
        position: fixed;
        left: 24px;
        bottom: 24px;
        z-index: 10000;
        background: #171717;
        color: #fff;
        padding: 12px 17px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0,0,0,.18);
        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;
        transition: .25s;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .page-actions {
            width: 100%;
        }

        .primary-btn {
            width: 100%;
        }

        .toolbar {
            align-items: stretch;
        }

        .search-box,
        .filter-select,
        .reset-btn {
            width: 100%;
            min-width: 0;
        }

        .modal {
            max-height: 94vh;
        }
    }

</style>
@endsection


@section('content')

@php

$discounts = [
    [
        'id' => 1,
        'product' => 'سماعات لاسلكية',
        'sku' => 'WH-001',
        'icon' => '🎧',
        'old_price' => 44000,
        'discount' => 20,
        'type' => 'percentage',
        'start' => '10 سبتمبر 2026',
        'end' => '30 سبتمبر 2026',
        'status' => 'active',
    ],
    [
        'id' => 2,
        'product' => 'حذاء رياضي',
        'sku' => 'SH-002',
        'icon' => '👟',
        'old_price' => 53000,
        'discount' => 15,
        'type' => 'percentage',
        'start' => '1 سبتمبر 2026',
        'end' => '25 سبتمبر 2026',
        'status' => 'active',
    ],
    [
        'id' => 3,
        'product' => 'ساعة ذكية',
        'sku' => 'WT-003',
        'icon' => '⌚',
        'old_price' => 100000,
        'discount' => 25,
        'type' => 'percentage',
        'start' => '5 سبتمبر 2026',
        'end' => '20 سبتمبر 2026',
        'status' => 'active',
    ],
    [
        'id' => 4,
        'product' => 'شاشة مكتبية',
        'sku' => 'MN-007',
        'icon' => '🖥️',
        'old_price' => 220000,
        'discount' => 18,
        'type' => 'percentage',
        'start' => '8 سبتمبر 2026',
        'end' => '28 سبتمبر 2026',
        'status' => 'active',
    ],
    [
        'id' => 5,
        'product' => 'تيشيرت عصري',
        'sku' => 'TS-008',
        'icon' => '👕',
        'old_price' => 30000,
        'discount' => 10,
        'type' => 'percentage',
        'start' => '20 سبتمبر 2026',
        'end' => '5 أكتوبر 2026',
        'status' => 'scheduled',
    ],
    [
        'id' => 6,
        'product' => 'حقيبة عملية',
        'sku' => 'BG-004',
        'icon' => '🎒',
        'old_price' => 35000,
        'discount' => 20,
        'type' => 'percentage',
        'start' => '1 أغسطس 2026',
        'end' => '31 أغسطس 2026',
        'status' => 'expired',
    ],
];

@endphp


<div class="page-actions" style="margin-bottom:20px;">
    <button
        type="button"
        class="primary-btn"
        onclick="openDiscountModal()"
    >
        + إضافة خصم
    </button>
</div>


<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-label">إجمالي الخصومات</div>
        <div class="stat-value" id="totalDiscounts">6</div>
        <div class="stat-note">خصومات مسجلة</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">الخصومات الفعالة</div>
        <div class="stat-value" id="activeDiscounts">4</div>
        <div class="stat-note">تعمل حاليا</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">المجدولة</div>
        <div class="stat-value" id="scheduledDiscounts">1</div>
        <div class="stat-note">تبدأ لاحقا</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">المنتهية</div>
        <div class="stat-value" id="expiredDiscounts">1</div>
        <div class="stat-note">انتهت مدتها</div>
    </div>

</div>


<div class="toolbar">

    <div class="search-box">
        <input
            type="text"
            id="tableSearch"
            placeholder="ابحث باسم المنتج أو SKU..."
        >
    </div>

    <select
        class="filter-select"
        id="statusFilter"
    >
        <option value="">كل الحالات</option>
        <option value="active">فعالة</option>
        <option value="scheduled">مجدولة</option>
        <option value="expired">منتهية</option>
    </select>

    <button
        type="button"
        class="reset-btn"
        onclick="resetFilters()"
    >
        إعادة ضبط
    </button>

</div>


<div class="table-card">

    <div class="table-wrapper">

        <table class="discount-table">

            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الخصم</th>
                    <th>السعر</th>
                    <th>المدة</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody id="discountTableBody">

                @foreach($discounts as $discount)

                    @php

                        if ($discount['type'] === 'percentage') {
                            $newPrice = $discount['old_price']
                                - ($discount['old_price'] * $discount['discount'] / 100);
                        } else {
                            $newPrice = $discount['old_price']
                                - $discount['discount'];
                        }

                    @endphp

                    <tr
                        data-product="{{ strtolower($discount['product']) }}"
                        data-sku="{{ strtolower($discount['sku']) }}"
                        data-status="{{ $discount['status'] }}"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-icon">
                                    {{ $discount['icon'] }}
                                </div>

                                <div>

                                    <div class="product-name">
                                        {{ $discount['product'] }}
                                    </div>

                                    <div class="product-sku">
                                        SKU: {{ $discount['sku'] }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            <div class="discount-value">

                                @if($discount['type'] === 'percentage')
                                    {{ $discount['discount'] }}%
                                @else
                                    {{ number_format($discount['discount']) }} د.ع
                                @endif

                            </div>

                        </td>


                        <td>

                            <div class="price-old">
                                {{ number_format($discount['old_price']) }} د.ع
                            </div>

                            <div class="price-new">
                                {{ number_format($newPrice) }} د.ع
                            </div>

                        </td>


                        <td>

                            <div class="date-range">
                                من {{ $discount['start'] }}<br>
                                إلى {{ $discount['end'] }}
                            </div>

                        </td>


                        <td>

                            @if($discount['status'] === 'active')

                                <span class="status-badge status-active">
                                    فعالة
                                </span>

                            @elseif($discount['status'] === 'scheduled')

                                <span class="status-badge status-scheduled">
                                    مجدولة
                                </span>

                            @else

                                <span class="status-badge status-expired">
                                    منتهية
                                </span>

                            @endif

                        </td>


                        <td>

                            <div class="actions">

                                <button
                                    type="button"
                                    class="action-btn"
                                    onclick="editDiscount(this)"
                                >
                                    تعديل
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete"
                                    onclick="deleteDiscount(this)"
                                >
                                    حذف
                                </button>

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


{{-- Discount Modal --}}

<div
    class="modal-overlay"
    id="discountModal"
>

    <div class="modal">

        <div class="modal-header">

            <div class="modal-title" id="modalTitle">
                إضافة خصم
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeDiscountModal()"
            >
                ×
            </button>

        </div>


        <div class="modal-body">

            <input
                type="hidden"
                id="editingDiscountId"
            >


            <div class="form-grid">

                {{-- Product Search --}}

                <div class="form-group full">

                    <label>
                        المنتج
                    </label>

                    <div class="product-search-box">

                        <input
                            type="text"
                            id="productSearchInput"
                            class="form-input"
                            placeholder="ابحث باسم المنتج أو SKU..."
                            autocomplete="off"
                        >

                        <div
                            class="product-search-results"
                            id="productSearchResults"
                        ></div>

                    </div>


                    <input
                        type="hidden"
                        id="selectedProduct"
                    >


                    <div
                        class="selected-product"
                        id="selectedProductBox"
                        style="display:none;"
                    >

                        <div class="selected-product-info">

                            <span
                                class="selected-product-name"
                                id="selectedProductName"
                            ></span>

                            <span
                                class="selected-product-sku"
                                id="selectedProductSku"
                            ></span>

                        </div>


                        <button
                            type="button"
                            class="remove-selected-product"
                            onclick="clearSelectedProduct()"
                        >
                            ×
                        </button>

                    </div>

                </div>


                {{-- Discount Type --}}

                <div class="form-group">

                    <label>
                        نوع الخصم
                    </label>

                    <div class="discount-type">

                        <label>

                            <input
                                type="radio"
                                name="discountType"
                                value="percentage"
                                checked
                                onchange="updateDiscountPreview()"
                            >

                            <span>
                                نسبة مئوية %
                            </span>

                        </label>


                        <label>

                            <input
                                type="radio"
                                name="discountType"
                                value="fixed"
                                onchange="updateDiscountPreview()"
                            >

                            <span>
                                مبلغ ثابت
                            </span>

                        </label>

                    </div>

                </div>


                {{-- Discount Value --}}

                <div class="form-group">

                    <label>
                        قيمة الخصم
                    </label>

                    <input
                        type="number"
                        id="discountValue"
                        class="form-input"
                        min="0"
                        placeholder="مثال: 20"
                        oninput="updateDiscountPreview()"
                    >

                </div>


                {{-- Start Date --}}

                <div class="form-group">

                    <label>
                        تاريخ البداية
                    </label>

                    <input
                        type="date"
                        id="startDate"
                        class="form-input"
                    >

                </div>


                {{-- End Date --}}

                <div class="form-group">

                    <label>
                        تاريخ النهاية
                    </label>

                    <input
                        type="date"
                        id="endDate"
                        class="form-input"
                    >

                </div>

            </div>


            {{-- Price Preview --}}

            <div class="price-preview">

                <div class="preview-label">
                    معاينة السعر بعد الخصم
                </div>

                <div class="preview-prices">

                    <span
                        class="preview-old"
                        id="previewOld"
                    >
                        -
                    </span>

                    <span
                        class="preview-new"
                        id="previewNew"
                    >
                        -
                    </span>

                </div>

            </div>

        </div>


        <div class="modal-footer">

            <button
                type="button"
                class="save-btn"
                onclick="saveDiscount()"
            >
                حفظ الخصم
            </button>

        </div>

    </div>

</div>


<div
    class="toast"
    id="discountToast"
></div>


@endsection


@section('scripts')
<script>

    /* =========================
       Products
    ========================= */

    const discountProducts = [
        {
            name: 'سماعات لاسلكية',
            sku: 'WH-001',
            price: 44000
        },
        {
            name: 'حذاء رياضي',
            sku: 'SH-002',
            price: 53000
        },
        {
            name: 'ساعة ذكية',
            sku: 'WT-003',
            price: 100000
        },
        {
            name: 'حقيبة عملية',
            sku: 'BG-004',
            price: 35000
        },
        {
            name: 'حامل هاتف مكتبي',
            sku: 'PH-005',
            price: 20000
        },
        {
            name: 'شاشة مكتبية',
            sku: 'MN-007',
            price: 220000
        },
        {
            name: 'تيشيرت عصري',
            sku: 'TS-008',
            price: 30000
        }
    ];


    /* =========================
       Elements
    ========================= */

    const productSearchInput =
        document.getElementById('productSearchInput');

    const productSearchResults =
        document.getElementById('productSearchResults');

    const selectedProduct =
        document.getElementById('selectedProduct');

    const selectedProductBox =
        document.getElementById('selectedProductBox');

    const selectedProductName =
        document.getElementById('selectedProductName');

    const selectedProductSku =
        document.getElementById('selectedProductSku');


    /* =========================
       Product Search
    ========================= */

    productSearchInput.addEventListener('input', function () {

        const search = this.value
            .trim()
            .toLowerCase();

        if (!search) {

            productSearchResults.innerHTML = '';

            productSearchResults.classList.remove('show');

            return;
        }


        const results = discountProducts.filter(product => {

            return (
                product.name
                    .toLowerCase()
                    .includes(search)
                ||
                product.sku
                    .toLowerCase()
                    .includes(search)
            );

        });


        productSearchResults.innerHTML = '';


        if (results.length === 0) {

            productSearchResults.innerHTML = `
                <div class="no-product-results">
                    لا توجد منتجات مطابقة
                </div>
            `;

        } else {

            results.forEach(product => {

                const button =
                    document.createElement('button');

                button.type = 'button';

                button.className =
                    'product-search-result';

                button.innerHTML = `

                    <div class="product-result-info">

                        <span class="product-result-name">
                            ${product.name}
                        </span>

                        <span class="product-result-sku">
                            SKU: ${product.sku}
                        </span>

                    </div>

                    <span class="product-result-price">
                        ${product.price.toLocaleString('en-US')} د.ع
                    </span>

                `;


                button.addEventListener(
                    'click',
                    function () {

                        selectDiscountProduct(product);

                    }
                );


                productSearchResults.appendChild(button);

            });

        }


        productSearchResults.classList.add('show');

    });


    /* =========================
       Select Product
    ========================= */

    function selectDiscountProduct(product) {

        selectedProduct.value = product.sku;

        selectedProductName.textContent =
            product.name;

        selectedProductSku.textContent =
            'SKU: ' + product.sku;

        selectedProductBox.style.display =
            'flex';

        productSearchInput.value = '';

        productSearchResults.innerHTML = '';

        productSearchResults.classList.remove('show');

        updateDiscountPreview();

    }


    /* =========================
       Clear Product
    ========================= */

    function clearSelectedProduct() {

        selectedProduct.value = '';

        selectedProductName.textContent = '';

        selectedProductSku.textContent = '';

        selectedProductBox.style.display =
            'none';

        productSearchInput.value = '';

        updateDiscountPreview();

    }


    /* =========================
       Close Search Results
    ========================= */

    document.addEventListener('click', function (event) {

        const box =
            document.querySelector('.product-search-box');

        if (
            box &&
            !box.contains(event.target)
        ) {

            productSearchResults.classList.remove(
                'show'
            );

        }

    });


    /* =========================
       Modal
    ========================= */

    function openDiscountModal() {

        document.getElementById('modalTitle').textContent =
            'إضافة خصم';

        document.getElementById('editingDiscountId').value =
            '';

        resetDiscountForm();

        document
            .getElementById('discountModal')
            .classList.add('show');

    }


    function closeDiscountModal() {

        document
            .getElementById('discountModal')
            .classList.remove('show');

    }


    function resetDiscountForm() {

        clearSelectedProduct();

        document.getElementById('discountValue').value =
            '';

        document.getElementById('startDate').value =
            '';

        document.getElementById('endDate').value =
            '';

        document.querySelector(
            'input[name="discountType"][value="percentage"]'
        ).checked = true;

        document.getElementById('previewOld').textContent =
            '-';

        document.getElementById('previewNew').textContent =
            '-';

    }


    /* =========================
       Preview
    ========================= */

    function updateDiscountPreview() {

        const sku =
            selectedProduct.value;

        const product =
            discountProducts.find(
                item => item.sku === sku
            );


        const value =
            parseFloat(
                document.getElementById('discountValue').value
            );


        const type =
            document.querySelector(
                'input[name="discountType"]:checked'
            )?.value;


        const previewOld =
            document.getElementById('previewOld');

        const previewNew =
            document.getElementById('previewNew');


        if (!product) {

            previewOld.textContent =
                '-';

            previewNew.textContent =
                '-';

            return;
        }


        previewOld.textContent =
            product.price.toLocaleString('en-US') +
            ' د.ع';


        if (
            !value ||
            value <= 0
        ) {

            previewNew.textContent =
                product.price.toLocaleString('en-US') +
                ' د.ع';

            return;

        }


        let newPrice;


        if (type === 'percentage') {

            newPrice =
                product.price -
                (
                    product.price *
                    value /
                    100
                );

        } else {

            newPrice =
                product.price -
                value;

        }


        newPrice =
            Math.max(0, newPrice);


        previewNew.textContent =
            Math.round(newPrice)
                .toLocaleString('en-US') +
            ' د.ع';

    }


    /* =========================
       Save
    ========================= */

    function saveDiscount() {

        const productSku =
            selectedProduct.value;

        const value =
            parseFloat(
                document.getElementById('discountValue').value
            );

        const startDate =
            document.getElementById('startDate').value;

        const endDate =
            document.getElementById('endDate').value;


        if (!productSku) {

            showToast(
                'يرجى اختيار المنتج'
            );

            return;
        }


        if (!value || value <= 0) {

            showToast(
                'يرجى إدخال قيمة الخصم'
            );

            return;
        }


        if (!startDate) {

            showToast(
                'يرجى تحديد تاريخ البداية'
            );

            return;
        }


        if (!endDate) {

            showToast(
                'يرجى تحديد تاريخ النهاية'
            );

            return;
        }


        if (endDate < startDate) {

            showToast(
                'تاريخ النهاية يجب أن يكون بعد تاريخ البداية'
            );

            return;
        }


        showToast(
            'تم حفظ الخصم بنجاح'
        );


        closeDiscountModal();

    }


    /* =========================
       Edit
    ========================= */

    function editDiscount(button) {

        const row =
            button.closest('tr');

        const productName =
            row.querySelector('.product-name')
                .textContent
                .trim();

        const sku =
            row.dataset.sku.toUpperCase();


        const product =
            discountProducts.find(
                item => item.sku === sku
            );


        if (!product) {
            return;
        }


        document.getElementById('modalTitle').textContent =
            'تعديل الخصم';


        document.getElementById('editingDiscountId').value =
            '1';


        selectDiscountProduct(product);


        const discountText =
            row.querySelector('.discount-value')
                .textContent
                .trim();


        const number =
            parseFloat(
                discountText.replace(/[^\d.]/g, '')
            );


        document.getElementById('discountValue').value =
            number || '';


        document.querySelector(
            'input[name="discountType"][value="percentage"]'
        ).checked = discountText.includes('%');


        updateDiscountPreview();


        document
            .getElementById('discountModal')
            .classList.add('show');

    }


    /* =========================
       Delete
    ========================= */

    function deleteDiscount(button) {

        const row =
            button.closest('tr');

        const productName =
            row.querySelector('.product-name')
                .textContent
                .trim();


        const confirmed =
            confirm(
                'هل أنت متأكد من حذف الخصم عن ' +
                productName +
                '؟'
            );


        if (!confirmed) {
            return;
        }


        row.remove();

        updateStats();

        showToast(
            'تم حذف الخصم بنجاح'
        );

    }


    /* =========================
       Filters
    ========================= */

    const tableSearch =
        document.getElementById('tableSearch');

    const statusFilter =
        document.getElementById('statusFilter');


    tableSearch.addEventListener(
        'input',
        filterDiscounts
    );


    statusFilter.addEventListener(
        'change',
        filterDiscounts
    );


    function filterDiscounts() {

        const search =
            tableSearch.value
                .trim()
                .toLowerCase();

        const status =
            statusFilter.value;


        const rows =
            document.querySelectorAll(
                '#discountTableBody tr'
            );


        rows.forEach(row => {

            const product =
                row.dataset.product || '';

            const sku =
                row.dataset.sku || '';

            const rowStatus =
                row.dataset.status || '';


            const matchesSearch =
                !search ||
                product.includes(search) ||
                sku.includes(search);


            const matchesStatus =
                !status ||
                rowStatus === status;


            row.style.display =
                matchesSearch &&
                matchesStatus
                    ? ''
                    : 'none';

        });

    }


    function resetFilters() {

        tableSearch.value = '';

        statusFilter.value = '';

        filterDiscounts();

    }


    /* =========================
       Stats
    ========================= */

    function updateStats() {

        const rows =
            Array.from(
                document.querySelectorAll(
                    '#discountTableBody tr'
                )
            );


        const active =
            rows.filter(
                row =>
                    row.dataset.status === 'active'
            ).length;


        const scheduled =
            rows.filter(
                row =>
                    row.dataset.status === 'scheduled'
            ).length;


        const expired =
            rows.filter(
                row =>
                    row.dataset.status === 'expired'
            ).length;


        document.getElementById('totalDiscounts')
            .textContent = rows.length;

        document.getElementById('activeDiscounts')
            .textContent = active;

        document.getElementById('scheduledDiscounts')
            .textContent = scheduled;

        document.getElementById('expiredDiscounts')
            .textContent = expired;

    }


    /* =========================
       Toast
    ========================= */

    function showToast(message) {

        const toast =
            document.getElementById('discountToast');

        toast.textContent =
            message;

        toast.classList.add('show');


        setTimeout(() => {

            toast.classList.remove('show');

        }, 2500);

    }


    /* =========================
       Modal Rules
       لا يغلق بالضغط خارج النافذة
       ولا بزر ESC
       ========================= */

    document
        .getElementById('discountModal')
        .addEventListener(
            'click',
            function (event) {

                if (
                    event.target === this
                ) {

                    event.stopPropagation();

                }

            }
        );


    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                document
                    .getElementById('discountModal')
                    .classList.contains('show')
            ) {

                event.preventDefault();

            }

        }
    );

</script>
@endsection
