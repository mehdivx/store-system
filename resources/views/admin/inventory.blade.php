@extends('admin.layout')

@section('title', 'إدارة المخزون')

@section('page-title', 'إدارة المخزون')

@section('page-description', 'تابع مستويات المخزون وحدّث كميات المنتجات بسهولة')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/inventory.css') }}">
@endsection
@section('content')

<div class="inventory-page">

    {{-- Stats --}}
    <div class="inventory-stats">

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">
                        إجمالي المنتجات
                    </div>

                    <div class="inventory-stat-value" id="totalProducts">
                        0
                    </div>
                </div>

                <div class="inventory-stat-icon">
                    📦
                </div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">
                        متوفر
                    </div>

                    <div class="inventory-stat-value" id="availableProducts">
                        0
                    </div>
                </div>

                <div class="inventory-stat-icon">
                    ✓
                </div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">
                        مخزون منخفض
                    </div>

                    <div class="inventory-stat-value" id="lowProducts">
                        0
                    </div>
                </div>

                <div class="inventory-stat-icon">
                    !
                </div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">
                        نافد
                    </div>

                    <div class="inventory-stat-value" id="outProducts">
                        0
                    </div>
                </div>

                <div class="inventory-stat-icon">
                    ×
                </div>
            </div>
        </div>

    </div>

    {{-- Toolbar --}}
    <div class="inventory-toolbar">

        <div class="inventory-search">
            <input
                type="text"
                id="inventorySearch"
                placeholder="ابحث باسم المنتج أو SKU..."
            >

            <span class="inventory-search-icon">
                ⌕
            </span>
        </div>

        <select
            id="stockFilter"
            class="inventory-filter"
        >
            <option value="all">
                كل حالات المخزون
            </option>

            <option value="available">
                متوفر
            </option>

            <option value="low">
                مخزون منخفض
            </option>

            <option value="out">
                نافد
            </option>
        </select>

        <select
            id="categoryFilter"
            class="inventory-filter"
        >
            <option value="all">
                كل الأقسام
            </option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button
            type="button"
            class="inventory-reset"
            id="resetInventory"
        >
            إعادة ضبط
        </button>

    </div>

    {{-- Table --}}
    <div class="inventory-table-card">

        <div class="inventory-table-header">

            <div>
                <div class="inventory-table-title">
                    مخزون المنتجات
                </div>

                <div class="inventory-table-description">
                    راقب الكميات وحالة المخزون لكل منتج
                </div>
            </div>

            <div
                class="inventory-table-count"
                id="visibleCount"
            >
                0 منتجات
            </div>

        </div>

        <div class="table-wrapper">

            <table
                class="inventory-table"
                id="inventoryTable"
            >

                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>القسم</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>

                <tbody id="inventoryBody">

                    @foreach($products as $product)

                        <tr
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-sku="{{ $product->sku ?? '' }}"
                            data-category-id="{{ $product->category_id }}"
                            data-category="{{ $product->category?->name ?? '' }}"
                            data-stock="{{ $product->stock }}"
                            data-adjust-url="{{ route('admin.inventory.adjust', $product) }}"
                            data-update-url="{{ route('admin.inventory.update', $product) }}"
                        >

                            <td>

                                <div class="product-info">

                                    <div class="product-image">

                                        @if($product->image_path)
                                            <img
                                                src="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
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
                                            {{ $product->sku ?? 'بدون SKU' }}
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <span class="category-name">
                                    {{ $product->category?->name ?? 'بدون قسم' }}
                                </span>

                            </td>

                            <td>

                                <div class="stock-box">

                                    <div class="stock-top">

                                        <div>

                                            <span class="stock-number">
                                                {{ $product->stock }}
                                            </span>

                                            <span class="stock-unit">
                                                قطعة
                                            </span>

                                        </div>

                                    </div>

                                    <div class="stock-bar">

                                        <div class="stock-bar-fill"></div>

                                    </div>

                                </div>

                            </td>

                            <td class="status-cell"></td>

                            <td>

                                <div class="stock-actions">

                                    <button
                                        type="button"
                                        class="stock-action-btn"
                                        onclick="quickStock(this, -1)"
                                        title="تقليل"
                                    >
                                        −
                                    </button>

                                    <button
                                        type="button"
                                        class="stock-action-btn"
                                        onclick="quickStock(this, 1)"
                                        title="زيادة"
                                    >
                                        +
                                    </button>

                                    <button
                                        type="button"
                                        class="stock-action-btn main"
                                        onclick="openStockModal(this)"
                                    >
                                        تعديل
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div
            class="empty-inventory"
            id="emptyInventory"
        >

            <div class="empty-inventory-icon">
                📦
            </div>

            <div class="empty-inventory-title">
                ماكو منتجات مطابقة
            </div>

            <div class="empty-inventory-text">
                جرب تغير البحث أو الفلاتر
            </div>

        </div>

    </div>

</div>


{{-- Modal --}}

<div
    class="inventory-modal"
    id="stockModal"
>

    <div class="inventory-modal-box">

        <div class="inventory-modal-header">

            <div class="inventory-modal-title">
                تعديل المخزون
            </div>

            <button
                type="button"
                class="inventory-modal-close"
                id="closeStockModal"
            >
                ×
            </button>

        </div>

        <div class="inventory-modal-body">

            <div class="modal-product">

                <div
                    class="modal-product-icon"
                    id="modalProductIcon"
                >
                    📦
                </div>

                <div>

                    <div
                        class="modal-product-name"
                        id="modalProductName"
                    >
                        المنتج
                    </div>

                    <div class="modal-product-stock">

                        المخزون الحالي:

                        <strong id="modalCurrentStock">
                            0
                        </strong>

                        قطعة

                    </div>

                </div>

            </div>

            <div class="form-group">

                <label
                    class="form-label"
                    for="newStock"
                >
                    الكمية الجديدة
                </label>

                <input
                    type="number"
                    id="newStock"
                    class="form-input"
                    min="0"
                    step="1"
                >

            </div>

            <button
                type="button"
                class="modal-submit"
                id="saveStock"
            >
                حفظ الكمية
            </button>

        </div>

    </div>

</div>


<div
    class="inventory-toast"
    id="inventoryToast"
></div>

@endsection

@section('scripts')
    <script src="{{ asset('js/admin/inventory.js') }}" defer></script>
@endsection
