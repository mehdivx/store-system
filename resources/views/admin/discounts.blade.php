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
        min-width: 1000px;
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
        overflow: hidden;
    }

    .product-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

    .status-disabled {
        background: #f8eeee;
        color: #9b3d3d;
    }


    .actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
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

    .action-btn.toggle {
        color: #28733a;
        border-color: #d8eadc;
    }

    .action-btn.delete {
        color: #b33a3a;
        border-color: #efdada;
    }

    .action-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }


    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #888;
        font-size: 12px;
    }


    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .42);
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
        box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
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

    .form-input:disabled {
        background: #f7f7f7;
        color: #999;
        cursor: not-allowed;
    }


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
        box-shadow: 0 12px 30px rgba(0, 0, 0, .10);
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

    .save-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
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
        box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;
        transition: .25s;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .toast.error {
        background: #9b3030;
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


<div
    class="page-actions"
    style="margin-bottom:20px;"
>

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

        <div class="stat-label">
            إجمالي الخصومات
        </div>

        <div
            class="stat-value"
            id="totalDiscounts"
        >
            {{ $discounts->count() }}
        </div>

        <div class="stat-note">
            خصومات مسجلة
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-label">
            الخصومات الفعالة
        </div>

        <div
            class="stat-value"
            id="activeDiscounts"
        >
            {{ $discounts->where('status', 'active')->count() }}
        </div>

        <div class="stat-note">
            تعمل حاليا
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-label">
            المجدولة
        </div>

        <div
            class="stat-value"
            id="scheduledDiscounts"
        >
            {{ $discounts->where('status', 'scheduled')->count() }}
        </div>

        <div class="stat-note">
            تبدأ لاحقا
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-label">
            المنتهية
        </div>

        <div
            class="stat-value"
            id="expiredDiscounts"
        >
            {{ $discounts->where('status', 'expired')->count() }}
        </div>

        <div class="stat-note">
            انتهت مدتها
        </div>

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

        <option value="">
            كل الحالات
        </option>

        <option value="active">
            فعالة
        </option>

        <option value="scheduled">
            مجدولة
        </option>

        <option value="disabled">
            متوقفة
        </option>

        <option value="expired">
            منتهية
        </option>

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

                @forelse($discounts as $discount)

                    @php

                        $product = $discount->product;

                        $newPrice =
                            $discount->discountedPrice(
                                (int) $product->price
                            );

                        $status =
                            $discount->status;

                    @endphp


                    <tr
                        data-id="{{ $discount->id }}"
                        data-product="{{ strtolower($product->name) }}"
                        data-sku="{{ strtolower($product->sku ?? '') }}"
                        data-status="{{ $status }}"
                    >


                        <td>

                            <div class="product-info">

                                <div class="product-icon">

                                    @if($product->image_path)

                                        <img
                                            src="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                            alt="{{ $product->name }}"
                                        >

                                    @else

                                        {{ $product->icon ?? '📦' }}

                                    @endif

                                </div>


                                <div>

                                    <div class="product-name">
                                        {{ $product->name }}
                                    </div>

                                    <div class="product-sku">

                                        @if($product->sku)

                                            SKU: {{ $product->sku }}

                                        @else

                                            بدون SKU

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            <div class="discount-value">

                                @if($discount->type === 'percentage')

                                    {{ number_format((float) $discount->value, 0) }}%

                                @else

                                    {{ number_format((float) $discount->value, 0) }} د.ع

                                @endif

                            </div>

                        </td>


                        <td>

                            <div class="price-old">
                                {{ number_format((int) $product->price) }} د.ع
                            </div>

                            <div class="price-new">
                                {{ number_format($newPrice) }} د.ع
                            </div>

                        </td>


                        <td>

                            <div class="date-range">

                                من
                                {{ $discount->starts_at->format('Y-m-d') }}

                                <br>

                                إلى
                                {{ $discount->ends_at->format('Y-m-d') }}

                            </div>

                        </td>


                        <td>

                            @if($status === 'active')

                                <span class="status-badge status-active">
                                    فعالة
                                </span>

                            @elseif($status === 'scheduled')

                                <span class="status-badge status-scheduled">
                                    مجدولة
                                </span>

                            @elseif($status === 'disabled')

                                <span class="status-badge status-disabled">
                                    متوقفة
                                </span>

                            @else

                                <span class="status-badge status-expired">
                                    منتهية
                                </span>

                            @endif

                        </td>


                        <td>

                            <div class="actions">


                                @can('update', $discount)

                                    <button
                                        type="button"
                                        class="action-btn"
                                        onclick="editDiscount('{{ $discount->id }}')"
                                    >
                                        تعديل
                                    </button>

                                @endcan


                                @if($status !== 'expired')

                                    @can('toggle', $discount)

                                        <button
                                            type="button"
                                            class="action-btn toggle"
                                            onclick="toggleDiscount('{{ $discount->id }}')"
                                        >

                                            @if($status === 'disabled')

                                                تشغيل

                                            @else

                                                إطفاء

                                            @endif

                                        </button>

                                    @endcan

                                @endif


                                @can('delete', $discount)

                                    <button
                                        type="button"
                                        class="action-btn delete"
                                        onclick="deleteDiscount('{{ $discount->id }}')"
                                    >
                                        حذف
                                    </button>

                                @endcan


                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="empty-state"
                        >
                            لا توجد خصومات مسجلة حاليا
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<div
    class="modal-overlay"
    id="discountModal"
>

    <div class="modal">


        <div class="modal-header">

            <div
                class="modal-title"
                id="modalTitle"
            >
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


                <div class="form-group">

                    <label>
                        قيمة الخصم
                    </label>

                    <input
                        type="number"
                        id="discountValue"
                        class="form-input"
                        min="1"
                        step="1"
                        placeholder="مثال: 20"
                        oninput="updateDiscountPreview()"
                    >

                </div>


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
                id="saveDiscountButton"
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

@php

    $discountProducts = $products
        ->map(function ($product) {

            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (int) $product->price,
                'icon' => $product->icon,
                'image_path' => $product->image_path,
            ];

        })
        ->values()
        ->all();


    $discountData = $discounts
        ->map(function ($discount) {

            return [
                'id' => $discount->id,
                'product_id' => $discount->product_id,
                'type' => $discount->type,
                'value' => (int) $discount->value,
                'starts_at' => $discount->starts_at->format('Y-m-d'),
                'ends_at' => $discount->ends_at->format('Y-m-d'),
                'status' => $discount->status,
            ];

        })
        ->values()
        ->all();

@endphp


<script>

    const discountProducts =
        @json($discountProducts);


    const discounts =
        @json($discountData);


    const discountRoutes = {

        store:
            @json(route('admin.discounts.store')),

        update:
            @json(route(
                'admin.discounts.update',
                ['discount' => '__ID__']
            )),

        destroy:
            @json(route(
                'admin.discounts.destroy',
                ['discount' => '__ID__']
            )),

        toggle:
            @json(route(
                'admin.discounts.toggle',
                ['discount' => '__ID__']
            ))

    };


    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');


    const productSearchInput =
        document.getElementById(
            'productSearchInput'
        );


    const productSearchResults =
        document.getElementById(
            'productSearchResults'
        );


    const selectedProduct =
        document.getElementById(
            'selectedProduct'
        );


    const selectedProductBox =
        document.getElementById(
            'selectedProductBox'
        );


    const selectedProductName =
        document.getElementById(
            'selectedProductName'
        );


    const selectedProductSku =
        document.getElementById(
            'selectedProductSku'
        );


    const editingDiscountId =
        document.getElementById(
            'editingDiscountId'
        );


    const discountValue =
        document.getElementById(
            'discountValue'
        );


    const startDate =
        document.getElementById(
            'startDate'
        );


    const endDate =
        document.getElementById(
            'endDate'
        );


    const saveDiscountButton =
        document.getElementById(
            'saveDiscountButton'
        );


    /*
     * =========================================================
     * Route Helper
     * =========================================================
     */

    function routeWithId(
        routeTemplate,
        id
    ) {

        return routeTemplate.replace(
            '__ID__',
            encodeURIComponent(id)
        );

    }


    /*
     * =========================================================
     * Product Search
     * =========================================================
     */

    productSearchInput.addEventListener(
        'input',
        function () {

            const search =
                this.value
                    .trim()
                    .toLowerCase();


            if (!search) {

                productSearchResults.innerHTML =
                    '';

                productSearchResults.classList.remove(
                    'show'
                );

                return;

            }


            const results =
                discountProducts.filter(
                    product => {

                        const name =
                            String(
                                product.name ?? ''
                            ).toLowerCase();


                        const sku =
                            String(
                                product.sku ?? ''
                            ).toLowerCase();


                        return (
                            name.includes(search) ||
                            sku.includes(search)
                        );

                    }
                );


            productSearchResults.innerHTML =
                '';


            if (results.length === 0) {

                productSearchResults.innerHTML = `
                    <div class="no-product-results">
                        لا توجد منتجات مطابقة
                    </div>
                `;

            } else {

                results.forEach(
                    product => {

                        const button =
                            document.createElement(
                                'button'
                            );


                        button.type =
                            'button';


                        button.className =
                            'product-search-result';


                        const info =
                            document.createElement(
                                'div'
                            );


                        info.className =
                            'product-result-info';


                        const name =
                            document.createElement(
                                'span'
                            );


                        name.className =
                            'product-result-name';


                        name.textContent =
                            product.name;


                        const sku =
                            document.createElement(
                                'span'
                            );


                        sku.className =
                            'product-result-sku';


                        sku.textContent =
                            product.sku
                                ? 'SKU: ' + product.sku
                                : 'بدون SKU';


                        info.appendChild(
                            name
                        );


                        info.appendChild(
                            sku
                        );


                        const price =
                            document.createElement(
                                'span'
                            );


                        price.className =
                            'product-result-price';


                        price.textContent =
                            Number(
                                product.price
                            ).toLocaleString(
                                'en-US'
                            ) + ' د.ع';


                        button.appendChild(
                            info
                        );


                        button.appendChild(
                            price
                        );


                        button.addEventListener(
                            'click',
                            function () {

                                selectDiscountProduct(
                                    product
                                );

                            }
                        );


                        productSearchResults.appendChild(
                            button
                        );

                    }
                );

            }


            productSearchResults.classList.add(
                'show'
            );

        }
    );


    /*
     * =========================================================
     * Select Product
     * =========================================================
     */

    function selectDiscountProduct(product) {

        selectedProduct.value =
            product.id;


        selectedProductName.textContent =
            product.name;


        selectedProductSku.textContent =
            product.sku
                ? 'SKU: ' + product.sku
                : 'بدون SKU';


        selectedProductBox.style.display =
            'flex';


        productSearchInput.value =
            '';


        productSearchResults.innerHTML =
            '';


        productSearchResults.classList.remove(
            'show'
        );


        updateDiscountPreview();

    }


    function clearSelectedProduct() {

        selectedProduct.value =
            '';


        selectedProductName.textContent =
            '';


        selectedProductSku.textContent =
            '';


        selectedProductBox.style.display =
            'none';


        productSearchInput.value =
            '';


        productSearchResults.innerHTML =
            '';


        productSearchResults.classList.remove(
            'show'
        );


        updateDiscountPreview();

    }


    document.addEventListener(
        'click',
        function (event) {

            const box =
                document.querySelector(
                    '.product-search-box'
                );


            if (
                box &&
                !box.contains(event.target)
            ) {

                productSearchResults.classList.remove(
                    'show'
                );

            }

        }
    );


    /*
     * =========================================================
     * Modal
     * =========================================================
     */

    function openDiscountModal() {

        document.getElementById(
            'modalTitle'
        ).textContent =
            'إضافة خصم';


        editingDiscountId.value =
            '';


        resetDiscountForm();


        document.getElementById(
            'discountModal'
        ).classList.add(
            'show'
        );

    }


    function closeDiscountModal() {

        document.getElementById(
            'discountModal'
        ).classList.remove(
            'show'
        );

    }


    function resetDiscountForm() {

        clearSelectedProduct();


        discountValue.value =
            '';


        startDate.value =
            '';


        endDate.value =
            '';


        document.querySelector(
            'input[name="discountType"][value="percentage"]'
        ).checked = true;


        document.getElementById(
            'previewOld'
        ).textContent =
            '-';


        document.getElementById(
            'previewNew'
        ).textContent =
            '-';


        saveDiscountButton.disabled =
            false;


        saveDiscountButton.textContent =
            'حفظ الخصم';

    }


    /*
     * =========================================================
     * Find
     * =========================================================
     */

    function findProduct(productId) {

        return discountProducts.find(
            product =>
                String(product.id) ===
                String(productId)
        );

    }


    function findDiscount(discountId) {

        return discounts.find(
            discount =>
                String(discount.id) ===
                String(discountId)
        );

    }


    /*
     * =========================================================
     * Preview
     * =========================================================
     */

    function updateDiscountPreview() {

        const productId =
            selectedProduct.value;


        const product =
            findProduct(productId);


        const value =
            parseInt(
                discountValue.value,
                10
            );


        const type =
            document.querySelector(
                'input[name="discountType"]:checked'
            )?.value;


        const previewOld =
            document.getElementById(
                'previewOld'
            );


        const previewNew =
            document.getElementById(
                'previewNew'
            );


        if (!product) {

            previewOld.textContent =
                '-';


            previewNew.textContent =
                '-';


            return;

        }


        previewOld.textContent =
            Number(
                product.price
            ).toLocaleString(
                'en-US'
            ) + ' د.ع';


        if (
            !Number.isInteger(value) ||
            value <= 0
        ) {

            previewNew.textContent =
                Number(
                    product.price
                ).toLocaleString(
                    'en-US'
                ) + ' د.ع';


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
            Math.max(
                0,
                newPrice
            );


        previewNew.textContent =
            Math.round(
                newPrice
            ).toLocaleString(
                'en-US'
            ) + ' د.ع';

    }


    /*
     * =========================================================
     * API Error
     * =========================================================
     */

    async function getErrorMessage(response) {

        try {

            const data =
                await response.json();


            if (
                data.errors &&
                typeof data.errors === 'object'
            ) {

                const firstError =
                    Object.values(
                        data.errors
                    )[0];


                if (
                    Array.isArray(firstError) &&
                    firstError.length
                ) {

                    return firstError[0];

                }

            }


            if (data.message) {

                return data.message;

            }

        } catch (error) {

            // Ignore JSON parsing errors.

        }


        return 'حدث خطأ غير متوقع. حاول مرة ثانية.';

    }


    /*
     * =========================================================
     * Request Headers
     * =========================================================
     */

    function getRequestHeaders() {

        const headers = {

            'Accept':
                'application/json',

            'Content-Type':
                'application/json',

        };


        if (csrfToken) {

            headers['X-CSRF-TOKEN'] =
                csrfToken;

        }


        return headers;

    }


    /*
     * =========================================================
     * Save
     * =========================================================
     */

    async function saveDiscount() {

        const productId =
            selectedProduct.value;


        const value =
            parseInt(
                discountValue.value,
                10
            );


        const type =
            document.querySelector(
                'input[name="discountType"]:checked'
            )?.value;


        const start =
            startDate.value;


        const end =
            endDate.value;


        if (!productId) {

            showToast(
                'يرجى اختيار المنتج',
                true
            );

            return;

        }


        if (
            !Number.isInteger(value) ||
            value < 1
        ) {

            showToast(
                'يرجى إدخال قيمة خصم صحيحة',
                true
            );

            return;

        }


        if (!start) {

            showToast(
                'يرجى تحديد تاريخ البداية',
                true
            );

            return;

        }


        if (!end) {

            showToast(
                'يرجى تحديد تاريخ النهاية',
                true
            );

            return;

        }


        if (end < start) {

            showToast(
                'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
                true
            );

            return;

        }


        if (
            type === 'percentage' &&
            value > 100
        ) {

            showToast(
                'نسبة الخصم لا يمكن أن تتجاوز 100%',
                true
            );

            return;

        }


        const product =
            findProduct(productId);


        if (
            type === 'fixed' &&
            product &&
            value >= Number(product.price)
        ) {

            showToast(
                'قيمة الخصم يجب أن تكون أقل من سعر المنتج',
                true
            );

            return;

        }


        const editingId =
            editingDiscountId.value;


        const isEditing =
            Boolean(editingId);


        const url =
            isEditing
                ? routeWithId(
                    discountRoutes.update,
                    editingId
                )
                : discountRoutes.store;


        const method =
            isEditing
                ? 'PUT'
                : 'POST';


        saveDiscountButton.disabled =
            true;


        saveDiscountButton.textContent =
            isEditing
                ? 'جاري التحديث...'
                : 'جاري الحفظ...';


        try {

            const response =
                await fetch(
                    url,
                    {
                        method,
                        headers:
                            getRequestHeaders(),

                        body:
                            JSON.stringify({

                                product_id:
                                    productId,

                                type:
                                    type,

                                value:
                                    value,

                                start_date:
                                    start,

                                end_date:
                                    end,

                            }),
                    }
                );


            if (!response.ok) {

                throw new Error(
                    await getErrorMessage(
                        response
                    )
                );

            }


            showToast(
                isEditing
                    ? 'تم تعديل الخصم بنجاح'
                    : 'تم إضافة الخصم بنجاح'
            );


            closeDiscountModal();


            setTimeout(
                () => {
                    window.location.reload();
                },
                500
            );


        } catch (error) {

            showToast(
                error.message ||
                'تعذر حفظ الخصم',
                true
            );


        } finally {

            saveDiscountButton.disabled =
                false;


            saveDiscountButton.textContent =
                isEditing
                    ? 'حفظ التعديل'
                    : 'حفظ الخصم';

        }

    }


    /*
     * =========================================================
     * Edit
     * =========================================================
     */

    function editDiscount(discountId) {

        const discount =
            findDiscount(
                discountId
            );


        if (!discount) {

            showToast(
                'تعذر العثور على الخصم',
                true
            );

            return;

        }


        const product =
            findProduct(
                discount.product_id
            );


        if (!product) {

            showToast(
                'تعذر العثور على المنتج',
                true
            );

            return;

        }


        document.getElementById(
            'modalTitle'
        ).textContent =
            'تعديل الخصم';


        editingDiscountId.value =
            discount.id;


        selectDiscountProduct(
            product
        );


        document.querySelector(
            `input[name="discountType"][value="${discount.type}"]`
        ).checked = true;


        discountValue.value =
            discount.value;


        startDate.value =
            discount.starts_at;


        endDate.value =
            discount.ends_at;


        saveDiscountButton.textContent =
            'حفظ التعديل';


        updateDiscountPreview();


        document.getElementById(
            'discountModal'
        ).classList.add(
            'show'
        );

    }


    /*
     * =========================================================
     * Delete
     * =========================================================
     */

    async function deleteDiscount(discountId) {

        const discount =
            findDiscount(
                discountId
            );


        if (!discount) {

            showToast(
                'تعذر العثور على الخصم',
                true
            );

            return;

        }


        const product =
            findProduct(
                discount.product_id
            );


        const productName =
            product?.name ||
            'هذا المنتج';


        const confirmed =
            confirm(
                'هل أنت متأكد من حذف الخصم عن ' +
                productName +
                '؟'
            );


        if (!confirmed) {

            return;

        }


        try {

            const response =
                await fetch(
                    routeWithId(
                        discountRoutes.destroy,
                        discountId
                    ),
                    {
                        method:
                            'DELETE',

                        headers:
                            getRequestHeaders(),
                    }
                );


            if (!response.ok) {

                throw new Error(
                    await getErrorMessage(
                        response
                    )
                );

            }


            const data =
                await response.json();


            showToast(
                data.message ||
                'تم حذف الخصم بنجاح'
            );


            setTimeout(
                () => {
                    window.location.reload();
                },
                500
            );


        } catch (error) {

            showToast(
                error.message ||
                'تعذر حذف الخصم',
                true
            );

        }

    }


    /*
     * =========================================================
     * Toggle
     * =========================================================
     */

    async function toggleDiscount(discountId) {

        const discount =
            findDiscount(
                discountId
            );


        if (!discount) {

            showToast(
                'تعذر العثور على الخصم',
                true
            );

            return;

        }


        if (
            discount.status ===
            'expired'
        ) {

            showToast(
                'الخصم منتهي. عدل تاريخ النهاية أولا.',
                true
            );

            return;

        }


        const action =
            discount.status ===
            'disabled'
                ? 'تشغيل'
                : 'إطفاء';


        const confirmed =
            confirm(
                'هل تريد ' +
                action +
                ' هذا الخصم؟'
            );


        if (!confirmed) {

            return;

        }


        try {

            const response =
                await fetch(
                    routeWithId(
                        discountRoutes.toggle,
                        discountId
                    ),
                    {
                        method:
                            'PATCH',

                        headers:
                            getRequestHeaders(),
                    }
                );


            if (!response.ok) {

                throw new Error(
                    await getErrorMessage(
                        response
                    )
                );

            }


            const data =
                await response.json();


            showToast(
                data.message ||
                'تم تغيير حالة الخصم'
            );


            setTimeout(
                () => {
                    window.location.reload();
                },
                500
            );


        } catch (error) {

            showToast(
                error.message ||
                'تعذر تغيير حالة الخصم',
                true
            );

        }

    }


    /*
     * =========================================================
     * Filters
     * =========================================================
     */

    const tableSearch =
        document.getElementById(
            'tableSearch'
        );


    const statusFilter =
        document.getElementById(
            'statusFilter'
        );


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
                '#discountTableBody tr[data-id]'
            );


        rows.forEach(
            row => {

                const product =
                    row.dataset.product ||
                    '';


                const sku =
                    row.dataset.sku ||
                    '';


                const rowStatus =
                    row.dataset.status ||
                    '';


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

            }
        );

    }


    function resetFilters() {

        tableSearch.value =
            '';


        statusFilter.value =
            '';


        filterDiscounts();

    }


    /*
     * =========================================================
     * Toast
     * =========================================================
     */

    let toastTimer;


    function showToast(
        message,
        isError = false
    ) {

        const toast =
            document.getElementById(
                'discountToast'
            );


        toast.textContent =
            message;


        toast.classList.toggle(
            'error',
            isError
        );


        toast.classList.add(
            'show'
        );


        clearTimeout(
            toastTimer
        );


        toastTimer =
            setTimeout(
                () => {

                    toast.classList.remove(
                        'show'
                    );

                },
                3000
            );

    }


    /*
     * =========================================================
     * Modal Protection
     * =========================================================
     */

    document
        .getElementById(
            'discountModal'
        )
        .addEventListener(
            'click',
            function (event) {

                if (
                    event.target === this
                ) {

                    closeDiscountModal();

                }

            }
        );


    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                document
                    .getElementById(
                        'discountModal'
                    )
                    .classList.contains(
                        'show'
                    )
            ) {

                closeDiscountModal();

            }

        }
    );

</script>

@endsection