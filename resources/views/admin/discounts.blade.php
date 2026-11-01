@extends('admin.layout')

@section('title', 'الخصومات')
@section('page-title', 'الخصومات')
@section('page-description', 'إدارة الخصومات المطبقة على منتجات المتجر')



@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/discounts.css') }}">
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
@section('scripts')
    @php
        $discountProducts = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (int) $product->price,
                'icon' => $product->icon,
                'image_path' => $product->image_path,
            ];
        })->values()->all();

        $discountData = $discounts->map(function ($discount) {
            return [
                'id' => $discount->id,
                'product_id' => $discount->product_id,
                'type' => $discount->type,
                'value' => (int) $discount->value,
                'starts_at' => $discount->starts_at->format('Y-m-d'),
                'ends_at' => $discount->ends_at->format('Y-m-d'),
                'status' => $discount->status,
            ];
        })->values()->all();
    @endphp

    <script>
        window.discountPageData = {
            products: {{ Illuminate\Support\Js::from($discountProducts) }},
            discounts: {{ Illuminate\Support\Js::from($discountData) }},
         routes: {
    store: @json(route('admin.discounts.store')),
    update: @json(url('/admin/discounts/__ID__')),
    destroy: @json(url('/admin/discounts/__ID__')),
    toggle: @json(url('/admin/discounts/__ID__/toggle'))
},
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        };
    </script>

    <script src="{{ asset('js/admin/discounts.js') }}?v=2" defer></script>
@endsection