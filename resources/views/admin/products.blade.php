@extends('admin.layout')

@section('title', 'إدارة المنتجات')
@section('page-title', 'المنتجات')
@section('page-description', 'إدارة منتجات المتجر وأسعارها ومخزونها وحالتها')

@section('styles')

<style>
    .products-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .admin-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        padding: 24px;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
    }

    .card-title {
        font-size: 18px;
        font-weight: 800;
        color: #171717;
        margin: 0 0 5px;
    }

    .card-description {
        color: #777;
        font-size: 13px;
        margin: 0;
    }

    .add-product-btn {
        border: 0;
        border-radius: 10px;
        background: #111;
        color: #fff;
        padding: 12px 18px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .add-product-btn:hover {
        background: #2a2a2a;
    }

    .add-product-btn:disabled,
    .btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .filters {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr auto;
        gap: 12px;
        margin-bottom: 20px;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 11px 13px;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: #111;
        box-shadow: 0 0 0 3px rgba(0,0,0,.05);
    }

    .reset-filter {
        border: 0;
        background: #f3f3f3;
        color: #222;
        border-radius: 10px;
        padding: 0 16px;
        font-family: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    .products-table-wrapper {
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
    }

    .products-table th {
        text-align: right;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        padding: 13px 12px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .products-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        vertical-align: middle;
    }

    .products-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 220px;
    }

    .product-image {
        width: 58px;
        height: 58px;
        border-radius: 11px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-name {
        font-weight: 800;
        color: #222;
        margin-bottom: 4px;
    }

    .product-sku {
        color: #999;
        font-size: 11px;
    }

    .price-current {
        font-weight: 800;
        color: #222;
        white-space: nowrap;
    }

    .price-old {
        color: #999;
        text-decoration: line-through;
        font-size: 11px;
        margin-top: 3px;
    }

    .stock-number {
        font-weight: 800;
    }

    .stock-good {
        color: #28753a;
    }

    .stock-low {
        color: #b26a00;
    }

    .stock-out {
        color: #c62828;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-active {
        background: #edf8ef;
        color: #28753a;
    }

    .status-hidden {
        background: #f3f3f3;
        color: #777;
    }

    .featured-badge {
        display: inline-flex;
        padding: 5px 8px;
        border-radius: 7px;
        background: #fff6df;
        color: #9a6a00;
        font-size: 11px;
        font-weight: 700;
    }

    .not-featured {
        color: #aaa;
        font-size: 12px;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-btn {
        width: 35px;
        height: 35px;
        border: 1px solid #e5e5e5;
        background: #fff;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        transition: .2s;
    }

    .action-btn:hover {
        background: #f5f5f5;
    }

    .action-btn.delete:hover {
        background: #fff0f0;
        border-color: #ffd0d0;
    }

    .switch {
        position: relative;
        width: 46px;
        height: 25px;
        display: inline-block;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        inset: 0;
        background: #d5d5d5;
        border-radius: 30px;
        cursor: pointer;
        transition: .2s;
    }

    .slider::before {
        content: "";
        position: absolute;
        width: 19px;
        height: 19px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }

    .switch input:checked + .slider {
        background: #111;
    }

    .switch input:checked + .slider::before {
        transform: translateX(21px);
    }

    .switch input:disabled + .slider {
        cursor: not-allowed;
        opacity: .6;
    }

    .empty-message {
        display: none;
        text-align: center;
        padding: 50px 20px;
        color: #888;
    }

    .empty-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }

    .empty-title {
        font-size: 16px;
        font-weight: 800;
        color: #444;
        margin-bottom: 6px;
    }

    .empty-description {
        font-size: 13px;
    }

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal {
        width: 100%;
        max-width: 720px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }

    .modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .modal-title {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 5px;
        color: #171717;
    }

    .modal-description {
        margin: 0;
        font-size: 12px;
        color: #888;
    }

    .close-modal {
        width: 35px;
        height: 35px;
        border: 0;
        border-radius: 8px;
        background: #f3f3f3;
        cursor: pointer;
        font-size: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: 700;
        color: #333;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 13px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: #fff;
        box-sizing: border-box;
        transition: .2s;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: #111;
        box-shadow: 0 0 0 3px rgba(0,0,0,.05);
    }

    .form-input.is-invalid,
    .form-select.is-invalid,
    .form-textarea.is-invalid {
        border-color: #c62828;
        box-shadow: 0 0 0 3px rgba(198,40,40,.05);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
    }

    .field-error {
        display: none;
        color: #c62828;
        font-size: 11px;
        line-height: 1.5;
    }

    .field-error.show {
        display: block;
    }

    .image-upload {
        border: 2px dashed #ddd;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        cursor: pointer;
        transition: .2s;
    }

    .image-upload:hover {
        border-color: #999;
    }

    .image-upload input {
        display: none;
    }

    .upload-icon {
        font-size: 28px;
        margin-bottom: 6px;
    }

    .upload-text {
        font-size: 13px;
        font-weight: 700;
        color: #333;
    }

    .upload-hint {
        font-size: 11px;
        color: #999;
        margin-top: 4px;
    }

    .image-preview {
        display: none;
        margin-top: 12px;
    }

    .image-preview img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .current-image {
        display: none;
        margin-bottom: 12px;
    }

    .current-image-label {
        font-size: 11px;
        color: #777;
        margin-bottom: 7px;
    }

    .current-image img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .image-note {
        font-size: 11px;
        color: #999;
        margin-top: 6px;
    }

    .checkbox-row {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 45px;
    }

    .checkbox-row input {
        width: 17px;
        height: 17px;
        accent-color: #111;
    }

    .checkbox-label {
        font-size: 13px;
        font-weight: 700;
        color: #333;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #eee;
    }

    .btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 18px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-primary {
        background: #111;
        color: #fff;
    }

    .btn-secondary {
        background: #f2f2f2;
        color: #222;
    }

    .toast {
        position: fixed;
        bottom: 25px;
        left: 25px;
        background: #111;
        color: #fff;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;
        transition: .25s;
        z-index: 10000;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 900px) {
        .filters {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 700px) {
        .admin-card {
            padding: 18px;
        }

        .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .add-product-btn {
            width: 100%;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .filters {
            grid-template-columns: 1fr;
        }

        .reset-filter {
            height: 42px;
        }

        .modal {
            padding: 20px;
        }

        .modal-actions {
            flex-direction: column;
        }

        .modal-actions .btn {
            width: 100%;
        }

        .toast {
            left: 15px;
            right: 15px;
            bottom: 15px;
            text-align: center;
        }
    }
</style>

@endsection


@section('content')

<div class="products-page">

    <div class="admin-card">

        <div class="card-header">

            <div>
                <h2 class="card-title">
                    منتجات المتجر
                </h2>

                <p class="card-description">
                    أضف المنتجات وعدل معلوماتها وأسعارها وحالتها
                </p>
            </div>

            <button
                type="button"
                class="add-product-btn"
                id="addProductBtn"
            >
                + إضافة منتج
            </button>

        </div>


        <div class="filters">

            <input
                type="text"
                id="searchProducts"
                class="filter-input"
                placeholder="ابحث باسم المنتج أو SKU..."
            >

            <select
                id="categoryFilter"
                class="filter-select"
            >
                <option value="">
                    كل الأقسام
                </option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select
                id="statusFilter"
                class="filter-select"
            >
                <option value="">
                    كل الحالات
                </option>

                <option value="active">
                    نشط
                </option>

                <option value="hidden">
                    مخفي
                </option>
            </select>

            <button
                type="button"
                class="reset-filter"
                id="resetFilters"
            >
                إعادة ضبط
            </button>

        </div>


        <div class="products-table-wrapper">

            <table
                class="products-table"
                id="productsTable"
                @if($products->isEmpty()) style="display:none" @endif
            >

                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>القسم</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th>مميز</th>
                        <th>الظهور</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>


                <tbody id="productsTableBody">

                    @foreach($products as $product)

                        <tr
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-sku="{{ $product->sku ?? '' }}"
                            data-category-id="{{ $product->category_id }}"
                            data-status="{{ $product->is_visible ? 'active' : 'hidden' }}"
                            data-update-url="{{ route('admin.products.update', $product) }}"
                            data-delete-url="{{ route('admin.products.destroy', $product) }}"
                            data-toggle-url="{{ route('admin.products.toggle', $product) }}"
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

                                            {{ $product->icon ?: '📦' }}

                                        @endif

                                    </div>


                                    <div>

                                        <div class="product-name">
                                            {{ $product->name }}
                                        </div>

                                        <div class="product-sku">
                                            SKU: {{ $product->sku ?: '—' }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            <td>
                                {{ $product->category?->name ?? '—' }}
                            </td>


                            <td>

                                <div class="price-current">
                                    {{ number_format($product->price) }} د.ع
                                </div>

                                @if($product->old_price !== null)

                                    <div class="price-old">
                                        {{ number_format($product->old_price) }} د.ع
                                    </div>

                                @endif

                            </td>


                            <td>

                                <span
                                    class="stock-number
                                    @if($product->stock === 0)
                                        stock-out
                                    @elseif($product->stock <= 7)
                                        stock-low
                                    @else
                                        stock-good
                                    @endif"
                                >
                                    {{ $product->stock }}
                                </span>

                            </td>


                            <td>

                                <span
                                    class="status-badge
                                    {{ $product->is_visible ? 'status-active' : 'status-hidden' }}"
                                >
                                    {{ $product->is_visible ? '● نشط' : '● مخفي' }}
                                </span>

                            </td>


                            <td>

                                @if($product->is_featured)

                                    <span class="featured-badge">
                                        مميز
                                    </span>

                                @else

                                    <span class="not-featured">
                                        —
                                    </span>

                                @endif

                            </td>


                            <td>

                                <label class="switch">

                                    <input
                                        type="checkbox"
                                        class="visibility-toggle"
                                        {{ $product->is_visible ? 'checked' : '' }}
                                    >

                                    <span class="slider"></span>

                                </label>

                            </td>


                            <td>

                                <div class="actions">

                                    <button
                                        type="button"
                                        class="action-btn edit-btn"
                                        title="تعديل"

                                        data-name="{{ $product->name }}"
                                        data-description="{{ $product->description ?? '' }}"
                                        data-category-id="{{ $product->category_id }}"
                                        data-price="{{ $product->price }}"
                                        data-old-price="{{ $product->old_price ?? '' }}"
                                        data-stock="{{ $product->stock }}"
                                        data-sku="{{ $product->sku ?? '' }}"
                                        data-icon="{{ $product->icon ?? '' }}"
                                        data-featured="{{ $product->is_featured ? 'true' : 'false' }}"
                                        data-visible="{{ $product->is_visible ? 'true' : 'false' }}"

                                        @if($product->image_path)
                                            data-image-url="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                        @endif
                                    >
                                        ✏️
                                    </button>


                                    <button
                                        type="button"
                                        class="action-btn delete delete-btn"
                                        title="حذف"
                                    >
                                        🗑️
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


            <div
                class="empty-message"
                id="emptyMessage"
                @if($products->isEmpty()) style="display:block" @endif
            >

                <div class="empty-icon">
                    📦
                </div>

                <div
                    class="empty-title"
                    id="emptyTitle"
                >
                    {{ $products->isEmpty()
                        ? 'لا توجد منتجات'
                        : 'ماكو منتجات مطابقة' }}
                </div>

                <div
                    class="empty-description"
                    id="emptyDescription"
                >
                    {{ $products->isEmpty()
                        ? 'أضف أول منتج للمتجر حتى يبدأ بالظهور هنا'
                        : 'غيّر البحث أو الفلاتر حتى تظهر المنتجات' }}
                </div>

            </div>

        </div>

    </div>

</div>


<div
    class="modal-overlay"
    id="productModal"
>

    <div class="modal">

        <div class="modal-header">

            <div>

                <h2
                    class="modal-title"
                    id="modalTitle"
                >
                    إضافة منتج
                </h2>

                <p class="modal-description">
                    أدخل معلومات المنتج الأساسية
                </p>

            </div>

            <button
                type="button"
                class="close-modal"
                id="closeModal"
            >
                ×
            </button>

        </div>


        <form
            id="productForm"
            enctype="multipart/form-data"
            novalidate
        >

            @csrf

            <input
                type="hidden"
                id="editingId"
                value=""
            >


            <div class="form-grid">

                <div class="form-group full">

                    <label
                        class="form-label"
                        for="productName"
                    >
                        اسم المنتج
                    </label>

                    <input
                        type="text"
                        id="productName"
                        class="form-input"
                        placeholder="مثال: سماعات لاسلكية"
                        minlength="2"
                        maxlength="255"
                        required
                    >

                    <div
                        class="field-error"
                        id="error-productName"
                    ></div>

                </div>


                <div class="form-group full">

                    <label
                        class="form-label"
                        for="productDescription"
                    >
                        وصف المنتج
                    </label>

                    <textarea
                        id="productDescription"
                        class="form-textarea"
                        placeholder="اكتب وصفا مختصرا للمنتج"
                        maxlength="5000"
                    ></textarea>

                    <div
                        class="field-error"
                        id="error-productDescription"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productCategory"
                    >
                        القسم
                    </label>

                    <select
                        id="productCategory"
                        class="form-select"
                        required
                    >

                        <option value="">
                            اختر القسم
                        </option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                    <div
                        class="field-error"
                        id="error-productCategory"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productSku"
                    >
                        SKU
                    </label>

                    <input
                        type="text"
                        id="productSku"
                        class="form-input"
                        placeholder="مثال: ELEC-001"
                        maxlength="100"
                    >

                    <div
                        class="field-error"
                        id="error-productSku"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productPrice"
                    >
                        السعر
                    </label>

                    <input
                        type="number"
                        id="productPrice"
                        class="form-input"
                        placeholder="35000"
                        min="0"
                        step="1"
                        required
                    >

                    <div
                        class="field-error"
                        id="error-productPrice"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productOldPrice"
                    >
                        السعر القديم
                    </label>

                    <input
                        type="number"
                        id="productOldPrice"
                        class="form-input"
                        placeholder="44000"
                        min="0"
                        step="1"
                    >

                    <div
                        class="field-error"
                        id="error-productOldPrice"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productStock"
                    >
                        الكمية في المخزون
                    </label>

                    <input
                        type="number"
                        id="productStock"
                        class="form-input"
                        placeholder="20"
                        min="0"
                        step="1"
                        required
                    >

                    <div
                        class="field-error"
                        id="error-productStock"
                    ></div>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="productIcon"
                    >
                        رمز المنتج
                    </label>

                    <input
                        type="text"
                        id="productIcon"
                        class="form-input"
                        value="📦"
                        maxlength="50"
                    >

                    <div
                        class="field-error"
                        id="error-productIcon"
                    ></div>

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        صورة المنتج
                    </label>


                    <div
                        class="current-image"
                        id="currentImageContainer"
                    >

                        <div class="current-image-label">
                            الصورة الحالية
                        </div>

                        <img
                            id="currentProductImage"
                            src=""
                            alt="الصورة الحالية"
                        >

                    </div>


                    <label class="image-upload">

                        <input
                            type="file"
                            id="productImage"
                            name="image"
                            accept="image/png,image/jpeg,image/webp"
                        >

                        <div class="upload-icon">
                            🖼️
                        </div>

                        <div class="upload-text">
                            اضغط لاختيار صورة المنتج
                        </div>

                        <div class="upload-hint">
                            PNG أو JPG أو WEBP — الحد الأقصى 5MB
                        </div>

                    </label>


                    <div
                        class="field-error"
                        id="error-productImage"
                    ></div>


                    <div class="image-note">
                        إذا كنت تعدل المنتج وما اخترت صورة جديدة تبقى الصورة الحالية
                    </div>


                    <div
                        class="image-preview"
                        id="productImagePreview"
                    >

                        <img
                            id="productPreviewImage"
                            src=""
                            alt="معاينة الصورة الجديدة"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <div class="checkbox-row">

                        <input
                            type="checkbox"
                            id="productFeatured"
                        >

                        <label
                            for="productFeatured"
                            class="checkbox-label"
                        >
                            منتج مميز
                        </label>

                    </div>

                </div>


                <div class="form-group">

                    <div class="checkbox-row">

                        <input
                            type="checkbox"
                            id="productVisible"
                            checked
                        >

                        <label
                            for="productVisible"
                            class="checkbox-label"
                        >
                            إظهار المنتج في المتجر
                        </label>

                    </div>

                </div>

            </div>


            <div class="modal-actions">

                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelModal"
                >
                    إلغاء
                </button>

                <button
                    type="submit"
                    class="btn btn-primary"
                    id="saveProductBtn"
                >
                    حفظ المنتج
                </button>

            </div>

        </form>

    </div>

</div>


<div
    class="toast"
    id="toast"
></div>

@endsection


@section('scripts')

<script>

    const productModal =
        document.getElementById('productModal');

    const addProductBtn =
        document.getElementById('addProductBtn');

    const closeModal =
        document.getElementById('closeModal');

    const cancelModal =
        document.getElementById('cancelModal');

    const productForm =
        document.getElementById('productForm');

    const modalTitle =
        document.getElementById('modalTitle');

    const editingId =
        document.getElementById('editingId');

    const productName =
        document.getElementById('productName');

    const productDescription =
        document.getElementById('productDescription');

    const productCategory =
        document.getElementById('productCategory');

    const productSku =
        document.getElementById('productSku');

    const productPrice =
        document.getElementById('productPrice');

    const productOldPrice =
        document.getElementById('productOldPrice');

    const productStock =
        document.getElementById('productStock');

    const productIcon =
        document.getElementById('productIcon');

    const productFeatured =
        document.getElementById('productFeatured');

    const productVisible =
        document.getElementById('productVisible');

    const productImage =
        document.getElementById('productImage');

    const productImagePreview =
        document.getElementById('productImagePreview');

    const productPreviewImage =
        document.getElementById('productPreviewImage');

    const currentImageContainer =
        document.getElementById('currentImageContainer');

    const currentProductImage =
        document.getElementById('currentProductImage');

    const productsTable =
        document.getElementById('productsTable');

    const productsTableBody =
        document.getElementById('productsTableBody');

    const emptyMessage =
        document.getElementById('emptyMessage');

    const emptyTitle =
        document.getElementById('emptyTitle');

    const emptyDescription =
        document.getElementById('emptyDescription');

    const searchProducts =
        document.getElementById('searchProducts');

    const categoryFilter =
        document.getElementById('categoryFilter');

    const statusFilter =
        document.getElementById('statusFilter');

    const resetFilters =
        document.getElementById('resetFilters');

    const toast =
        document.getElementById('toast');

    const saveProductBtn =
        document.getElementById('saveProductBtn');


    const csrfToken =
        productForm.querySelector(
            'input[name="_token"]'
        ).value;


    const storeUrl =
        @json(route('admin.products.store'));


    let isSubmitting = false;


    /*
    |--------------------------------------------------------------------------
    | Modal
    |--------------------------------------------------------------------------
    */

    addProductBtn.addEventListener(
        'click',
        function () {

            resetProductForm();

            modalTitle.textContent =
                'إضافة منتج';

            productModal.classList.add(
                'active'
            );

            productName.focus();

        }
    );


    function closeProductModal() {

        if (isSubmitting) {
            return;
        }

        productModal.classList.remove(
            'active'
        );

    }


    closeModal.addEventListener(
        'click',
        closeProductModal
    );


    cancelModal.addEventListener(
        'click',
        closeProductModal
    );


    function resetProductForm() {

        productForm.reset();

        editingId.value =
            '';

        productIcon.value =
            '📦';

        productVisible.checked =
            true;

        productFeatured.checked =
            false;

        productImage.value =
            '';

        currentImageContainer.style.display =
            'none';

        currentProductImage.src =
            '';

        productImagePreview.style.display =
            'none';

        productPreviewImage.src =
            '';

        clearValidationErrors();

        saveProductBtn.disabled =
            false;

        saveProductBtn.textContent =
            'حفظ المنتج';

    }


    /*
    |--------------------------------------------------------------------------
    | Image
    |--------------------------------------------------------------------------
    */

    productImage.addEventListener(
        'change',
        function () {

            clearImageError();


            const file =
                this.files[0];


            if (!file) {

                productImagePreview.style.display =
                    'none';

                productPreviewImage.src =
                    '';

                return;

            }


            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];


            if (!allowedTypes.includes(file.type)) {

                showImageError(
                    'الصورة لازم تكون JPG أو JPEG أو PNG أو WEBP'
                );

                this.value =
                    '';

                return;

            }


            const maxSize =
                5 * 1024 * 1024;


            if (file.size > maxSize) {

                showImageError(
                    'حجم الصورة ما يصير أكثر من 5MB'
                );

                this.value =
                    '';

                return;

            }


            const reader =
                new FileReader();


            reader.onload =
                function (event) {

                    productPreviewImage.src =
                        event.target.result;

                    productImagePreview.style.display =
                        'block';

                };


            reader.readAsDataURL(file);

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function (event) {

            const editButton =
                event.target.closest(
                    '.edit-btn'
                );


            if (!editButton) {
                return;
            }


            const row =
                editButton.closest('tr');


            if (!row) {
                return;
            }


            resetProductForm();


            editingId.value =
                row.dataset.id;


            productName.value =
                editButton.dataset.name || '';


            productDescription.value =
                editButton.dataset.description || '';


            productCategory.value =
                editButton.dataset.categoryId || '';


            productSku.value =
                editButton.dataset.sku || '';


            productPrice.value =
                editButton.dataset.price || '';


            productOldPrice.value =
                editButton.dataset.oldPrice || '';


            productStock.value =
                editButton.dataset.stock || '';


            productIcon.value =
                editButton.dataset.icon || '📦';


            productFeatured.checked =
                editButton.dataset.featured === 'true';


            productVisible.checked =
                editButton.dataset.visible === 'true';


            const currentImageUrl =
                editButton.dataset.imageUrl || '';


            if (currentImageUrl) {

                currentProductImage.src =
                    currentImageUrl;

                currentImageContainer.style.display =
                    'block';

            }


            modalTitle.textContent =
                'تعديل المنتج';


            productModal.classList.add(
                'active'
            );


            productName.focus();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Save
    |--------------------------------------------------------------------------
    */

    productForm.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();


            if (isSubmitting) {
                return;
            }


            clearValidationErrors();


            const data =
                getFormData();


            const validationErrors =
                validateForm(data);


            if (Object.keys(validationErrors).length) {

                showValidationErrors(
                    validationErrors
                );

                return;

            }


            const id =
                editingId.value;


            const row =
                id
                    ? getRowById(id)
                    : null;


            const url =
                id
                    ? row?.dataset.updateUrl
                    : storeUrl;


            if (!url) {

                showToast(
                    'تعذر تحديد رابط العملية'
                );

                return;

            }


            const formData =
                new FormData();


            formData.append(
                '_token',
                csrfToken
            );


            formData.append(
                'category_id',
                data.category_id
            );


            formData.append(
                'name',
                data.name
            );


            if (data.description !== null) {

                formData.append(
                    'description',
                    data.description
                );

            }


            if (data.sku !== null) {

                formData.append(
                    'sku',
                    data.sku
                );

            }


            formData.append(
                'price',
                data.price
            );


            if (data.old_price !== null) {

                formData.append(
                    'old_price',
                    data.old_price
                );

            }


            formData.append(
                'stock',
                data.stock
            );


            if (data.icon !== null) {

                formData.append(
                    'icon',
                    data.icon
                );

            }


            formData.append(
                'is_featured',
                data.is_featured ? '1' : '0'
            );


            formData.append(
                'is_visible',
                data.is_visible ? '1' : '0'
            );


            if (productImage.files.length > 0) {

                formData.append(
                    'image',
                    productImage.files[0]
                );

            }


            if (id) {

                formData.append(
                    '_method',
                    'PUT'
                );

            }


            setSubmitting(true);


            try {

                const response =
                    await fetch(
                        url,
                        {
                            method: 'POST',

                            headers: {
                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            },

                            body: formData
                        }
                    );


                const result =
                    await parseJsonResponse(
                        response
                    );


                if (response.status === 422) {

                    showValidationErrors(
                        result.errors || {}
                    );

                    showToast(
                        'راجع الحقول المدخلة'
                    );

                    return;

                }


                if (
                    response.status === 401 ||
                    response.status === 403
                ) {

                    showToast(
                        'ما عندك صلاحية لتنفيذ العملية'
                    );

                    return;

                }


                if (response.status === 419) {

                    showToast(
                        'انتهت جلسة الصفحة حدث الصفحة وحاول مرة ثانية'
                    );

                    return;

                }


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'حدث خطأ أثناء حفظ المنتج'
                    );

                }


                productModal.classList.remove(
                    'active'
                );


                showToast(
                    result.message ||
                    (
                        id
                            ? 'تم تعديل المنتج بنجاح'
                            : 'تم إنشاء المنتج بنجاح'
                    )
                );


                setTimeout(
                    function () {
                        window.location.reload();
                    },
                    600
                );

            } catch (error) {

                console.error(
                    'Product save error:',
                    error
                );


                showToast(
                    error.message ||
                    'حدث خطأ أثناء حفظ المنتج'
                );

            } finally {

                setSubmitting(false);

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        async function (event) {

            const deleteButton =
                event.target.closest(
                    '.delete-btn'
                );


            if (!deleteButton) {
                return;
            }


            const row =
                deleteButton.closest('tr');


            if (!row) {
                return;
            }


            const name =
                row.querySelector(
                    '.product-name'
                )?.textContent.trim() ||
                'هذا المنتج';


            if (
                !confirm(
                    `هل أنت متأكد من حذف المنتج "${name}"؟`
                )
            ) {
                return;
            }


            const url =
                row.dataset.deleteUrl;


            if (!url) {

                showToast(
                    'تعذر تحديد رابط الحذف'
                );

                return;

            }


            deleteButton.disabled =
                true;


            try {

                const response =
                    await fetch(
                        url,
                        {
                            method: 'DELETE',

                            headers: {
                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            }
                        }
                    );


                const result =
                    await parseJsonResponse(
                        response
                    );


                if (
                    response.status === 401 ||
                    response.status === 403
                ) {

                    showToast(
                        'ما عندك صلاحية لحذف المنتج'
                    );

                    return;

                }


                if (response.status === 419) {

                    showToast(
                        'انتهت جلسة الصفحة حدث الصفحة وحاول مرة ثانية'
                    );

                    return;

                }


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'حدث خطأ أثناء حذف المنتج'
                    );

                }


                row.remove();

                updateEmptyState();

                applyFilters();


                showToast(
                    result.message ||
                    'تم حذف المنتج بنجاح'
                );

            } catch (error) {

                console.error(
                    'Product delete error:',
                    error
                );


                showToast(
                    error.message ||
                    'حدث خطأ أثناء حذف المنتج'
                );

            } finally {

                deleteButton.disabled =
                    false;

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Visibility Toggle
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'change',
        async function (event) {

            if (
                !event.target.classList.contains(
                    'visibility-toggle'
                )
            ) {
                return;
            }


            const input =
                event.target;


            const row =
                input.closest('tr');


            if (!row) {
                return;
            }


            const url =
                row.dataset.toggleUrl;


            if (!url) {

                input.checked =
                    !input.checked;

                showToast(
                    'تعذر تحديد رابط تغيير الظهور'
                );

                return;

            }


            const previousValue =
                !input.checked;


            input.disabled =
                true;


            try {

                const response =
                    await fetch(
                        url,
                        {
                            method: 'PATCH',

                            headers: {
                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            }
                        }
                    );


                const result =
                    await parseJsonResponse(
                        response
                    );


                if (
                    response.status === 401 ||
                    response.status === 403
                ) {

                    input.checked =
                        previousValue;

                    showToast(
                        'ما عندك صلاحية لتغيير ظهور المنتج'
                    );

                    return;

                }


                if (response.status === 419) {

                    input.checked =
                        previousValue;

                    showToast(
                        'انتهت جلسة الصفحة حدث الصفحة وحاول مرة ثانية'
                    );

                    return;

                }


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'حدث خطأ أثناء تغيير ظهور المنتج'
                    );

                }


                const isVisible =
                    Boolean(
                        result.is_visible
                    );


                input.checked =
                    isVisible;


                row.dataset.status =
                    isVisible
                        ? 'active'
                        : 'hidden';


                const statusBadge =
                    row.querySelector(
                        '.status-badge'
                    );


                if (statusBadge) {

                    statusBadge.className =
                        isVisible
                            ? 'status-badge status-active'
                            : 'status-badge status-hidden';

                    statusBadge.textContent =
                        isVisible
                            ? '● نشط'
                            : '● مخفي';

                }


                applyFilters();


                showToast(
                    result.message ||
                    (
                        isVisible
                            ? 'تم إظهار المنتج'
                            : 'تم إخفاء المنتج'
                    )
                );

            } catch (error) {

                console.error(
                    'Product toggle error:',
                    error
                );


                input.checked =
                    previousValue;


                showToast(
                    error.message ||
                    'حدث خطأ أثناء تغيير ظهور المنتج'
                );

            } finally {

                input.disabled =
                    false;

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    searchProducts.addEventListener(
        'input',
        applyFilters
    );


    categoryFilter.addEventListener(
        'change',
        applyFilters
    );


    statusFilter.addEventListener(
        'change',
        applyFilters
    );


    resetFilters.addEventListener(
        'click',
        function () {

            searchProducts.value =
                '';

            categoryFilter.value =
                '';

            statusFilter.value =
                '';

            applyFilters();

        }
    );


    function applyFilters() {

        const search =
            searchProducts.value
                .trim()
                .toLowerCase();


        const category =
            categoryFilter.value;


        const status =
            statusFilter.value;


        const rows =
            Array.from(
                productsTableBody.querySelectorAll(
                    'tr'
                )
            );


        let visibleCount =
            0;


        rows.forEach(
            function (row) {

                const name =
                    (
                        row.dataset.name ||
                        ''
                    ).toLowerCase();


                const sku =
                    (
                        row.dataset.sku ||
                        ''
                    ).toLowerCase();


                const rowCategory =
                    row.dataset.categoryId ||
                    '';


                const rowStatus =
                    row.dataset.status ||
                    '';


                const matchesSearch =
                    !search ||
                    name.includes(search) ||
                    sku.includes(search);


                const matchesCategory =
                    !category ||
                    rowCategory === category;


                const matchesStatus =
                    !status ||
                    rowStatus === status;


                const visible =
                    matchesSearch &&
                    matchesCategory &&
                    matchesStatus;


                row.style.display =
                    visible
                        ? ''
                        : 'none';


                if (visible) {
                    visibleCount++;
                }

            }
        );


        if (visibleCount === 0) {

            productsTable.style.display =
                'none';

            emptyMessage.style.display =
                'block';


            if (rows.length === 0) {

                emptyTitle.textContent =
                    'لا توجد منتجات';

                emptyDescription.textContent =
                    'أضف أول منتج للمتجر حتى يبدأ بالظهور هنا';

            } else {

                emptyTitle.textContent =
                    'ماكو منتجات مطابقة';

                emptyDescription.textContent =
                    'غيّر البحث أو الفلاتر حتى تظهر المنتجات';

            }

        } else {

            productsTable.style.display =
                'table';

            emptyMessage.style.display =
                'none';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Form Data
    |--------------------------------------------------------------------------
    */

    function getFormData() {

        const description =
            productDescription.value.trim();


        const sku =
            productSku.value.trim();


        const icon =
            productIcon.value.trim();


        return {

            category_id:
                productCategory.value,

            name:
                productName.value.trim(),

            description:
                description || null,

            sku:
                sku || null,

            price:
                productPrice.value === ''
                    ? null
                    : Number(productPrice.value),

            old_price:
                productOldPrice.value === ''
                    ? null
                    : Number(productOldPrice.value),

            stock:
                productStock.value === ''
                    ? null
                    : Number(productStock.value),

            icon:
                icon || null,

            is_featured:
                productFeatured.checked,

            is_visible:
                productVisible.checked

        };

    }


    /*
    |--------------------------------------------------------------------------
    | Frontend Validation
    |--------------------------------------------------------------------------
    */

    function validateForm(data) {

        const errors = {};


        if (!data.name) {

            errors.name =
                ['اسم المنتج مطلوب'];

        } else if (data.name.length < 2) {

            errors.name =
                ['اسم المنتج لازم يكون حرفين على الأقل'];

        } else if (data.name.length > 255) {

            errors.name =
                ['اسم المنتج ما يصير أكثر من 255 حرف'];

        }


        if (
            data.description !== null &&
            data.description.length > 5000
        ) {

            errors.description =
                ['وصف المنتج ما يصير أكثر من 5000 حرف'];

        }


        if (!data.category_id) {

            errors.category_id =
                ['اختار القسم'];

        }


        if (
            data.sku !== null &&
            data.sku.length > 100
        ) {

            errors.sku =
                ['SKU ما يصير أكثر من 100 حرف'];

        }


        if (
            data.price === null ||
            !Number.isInteger(data.price) ||
            data.price < 0
        ) {

            errors.price =
                ['السعر لازم يكون رقم صحيح وما يقل عن صفر'];

        }


        if (data.old_price !== null) {

            if (
                !Number.isInteger(data.old_price) ||
                data.old_price < 0
            ) {

                errors.old_price =
                    ['السعر القديم لازم يكون رقم صحيح وما يقل عن صفر'];

            } else if (
                data.price !== null &&
                data.old_price < data.price
            ) {

                errors.old_price =
                    ['السعر القديم لازم يكون أكبر من أو يساوي السعر الحالي'];

            }

        }


        if (
            data.stock === null ||
            !Number.isInteger(data.stock) ||
            data.stock < 0
        ) {

            errors.stock =
                ['المخزون لازم يكون رقم صحيح وما يقل عن صفر'];

        }


        if (
            data.icon !== null &&
            data.icon.length > 50
        ) {

            errors.icon =
                ['رمز المنتج ما يصير أكثر من 50 حرف'];

        }


        if (productImage.files.length > 0) {

            const file =
                productImage.files[0];


            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];


            if (!allowedTypes.includes(file.type)) {

                errors.image =
                    ['الصورة لازم تكون JPG أو JPEG أو PNG أو WEBP'];

            }


            if (file.size > 5 * 1024 * 1024) {

                errors.image =
                    ['حجم الصورة ما يصير أكثر من 5MB'];

            }

        }


        return errors;

    }


    /*
    |--------------------------------------------------------------------------
    | Validation UI
    |--------------------------------------------------------------------------
    */

    function clearValidationErrors() {

        const fields = [
            productName,
            productDescription,
            productCategory,
            productSku,
            productPrice,
            productOldPrice,
            productStock,
            productIcon,
            productImage
        ];


        fields.forEach(
            function (field) {

                field.classList.remove(
                    'is-invalid'
                );

                field.removeAttribute(
                    'aria-invalid'
                );

            }
        );


        document
            .querySelectorAll(
                '.field-error'
            )
            .forEach(
                function (element) {

                    element.textContent =
                        '';

                    element.classList.remove(
                        'show'
                    );

                }
            );

    }


    function showValidationErrors(errors) {

        const fieldMap = {

            name:
                productName,

            description:
                productDescription,

            category_id:
                productCategory,

            sku:
                productSku,

            price:
                productPrice,

            old_price:
                productOldPrice,

            stock:
                productStock,

            icon:
                productIcon,

            image:
                productImage

        };


        let firstInvalidField =
            null;


        Object.entries(errors)
            .forEach(
                function ([field, messages]) {

                    const input =
                        fieldMap[field];


                    if (!input) {
                        return;
                    }


                    input.classList.add(
                        'is-invalid'
                    );


                    input.setAttribute(
                        'aria-invalid',
                        'true'
                    );


                    const errorId =
                        input.id === 'productImage'
                            ? 'error-productImage'
                            : `error-${input.id}`;


                    const errorElement =
                        document.getElementById(
                            errorId
                        );


                    if (errorElement) {

                        errorElement.textContent =
                            Array.isArray(messages)
                                ? messages[0]
                                : messages;

                        errorElement.classList.add(
                            'show'
                        );

                    }


                    if (!firstInvalidField) {
                        firstInvalidField =
                            input;
                    }

                }
            );


        if (firstInvalidField) {

            firstInvalidField.focus();

        }

    }


    function showImageError(message) {

        productImage.classList.add(
            'is-invalid'
        );


        productImage.setAttribute(
            'aria-invalid',
            'true'
        );


        const errorElement =
            document.getElementById(
                'error-productImage'
            );


        errorElement.textContent =
            message;


        errorElement.classList.add(
            'show'
        );

    }


    function clearImageError() {

        productImage.classList.remove(
            'is-invalid'
        );


        productImage.removeAttribute(
            'aria-invalid'
        );


        const errorElement =
            document.getElementById(
                'error-productImage'
            );


        errorElement.textContent =
            '';


        errorElement.classList.remove(
            'show'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    function getRowById(id) {

        return Array.from(
            productsTableBody.querySelectorAll(
                'tr'
            )
        ).find(
            function (row) {
                return row.dataset.id === id;
            }
        ) || null;

    }


    function setSubmitting(state) {

        isSubmitting =
            state;


        saveProductBtn.disabled =
            state;


        addProductBtn.disabled =
            state;


        saveProductBtn.textContent =
            state
                ? 'جاري الحفظ...'
                : 'حفظ المنتج';

    }


    async function parseJsonResponse(response) {

        const text =
            await response.text();


        if (!text) {
            return {};
        }


        try {

            return JSON.parse(text);

        } catch {

            return {
                message:
                    'الخادم رجع استجابة غير مفهومة'
            };

        }

    }


    function updateEmptyState() {

        const count =
            productsTableBody
                .querySelectorAll('tr')
                .length;


        if (count === 0) {

            productsTable.style.display =
                'none';

            emptyMessage.style.display =
                'block';

            emptyTitle.textContent =
                'لا توجد منتجات';

            emptyDescription.textContent =
                'أضف أول منتج للمتجر حتى يبدأ بالظهور هنا';

        } else {

            productsTable.style.display =
                'table';

        }

    }


    function showToast(message) {

        toast.textContent =
            message;


        toast.classList.add(
            'show'
        );


        setTimeout(
            function () {

                toast.classList.remove(
                    'show'
                );

            },
            2500
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Initial
    |--------------------------------------------------------------------------
    */

    applyFilters();

</script>

@endsection
