@extends('admin.layout')

@section('title', 'إدارة المنتجات')
@section('page-title', 'المنتجات')
@section('page-description', 'إدارة منتجات المتجر وأسعارها ومخزونها وحالتها')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endsection


@section('content')
<div
    id="productsConfig"
    data-store-url="{{ route('admin.products.store') }}"
></div>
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
    <script src="{{ asset('js/admin/products.js') }}" defer></script>
@endsection
