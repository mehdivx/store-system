```blade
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

    /* Modal */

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

    .form-textarea {
        min-height: 100px;
        resize: vertical;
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
                <h2 class="card-title">منتجات المتجر</h2>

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
                <option value="">كل الأقسام</option>
                <option value="ملابس">ملابس</option>
                <option value="إلكترونيات">إلكترونيات</option>
                <option value="إكسسوارات">إكسسوارات</option>
                <option value="المنزل">المنزل</option>
                <option value="ألعاب">ألعاب</option>
                <option value="رياضة">رياضة</option>
            </select>

            <select
                id="statusFilter"
                class="filter-select"
            >
                <option value="">كل الحالات</option>
                <option value="active">نشط</option>
                <option value="hidden">مخفي</option>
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

            <table class="products-table">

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

                    <tr
                        data-id="1"
                        data-name="سماعات لاسلكية"
                        data-category="إلكترونيات"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    🎧
                                </div>

                                <div>
                                    <div class="product-name">
                                        سماعات لاسلكية
                                    </div>

                                    <div class="product-sku">
                                        SKU: ELEC-001
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>إلكترونيات</td>

                        <td>
                            <div class="price-current">
                                35,000 د.ع
                            </div>
                            <div class="price-old">
                                44,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                24
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="featured-badge">
                                مميز
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="1"
                                    data-name="سماعات لاسلكية"
                                    data-description="سماعات لاسلكية بجودة صوت عالية"
                                    data-category="إلكترونيات"
                                    data-price="35000"
                                    data-old-price="44000"
                                    data-stock="24"
                                    data-sku="ELEC-001"
                                    data-icon="🎧"
                                    data-featured="true"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="1"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="2"
                        data-name="حذاء رياضي"
                        data-category="ملابس"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    👟
                                </div>

                                <div>
                                    <div class="product-name">
                                        حذاء رياضي
                                    </div>

                                    <div class="product-sku">
                                        SKU: CLO-001
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>ملابس</td>

                        <td>
                            <div class="price-current">
                                45,000 د.ع
                            </div>
                            <div class="price-old">
                                53,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                18
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="featured-badge">
                                مميز
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="2"
                                    data-name="حذاء رياضي"
                                    data-description="حذاء رياضي عملي ومريح"
                                    data-category="ملابس"
                                    data-price="45000"
                                    data-old-price="53000"
                                    data-stock="18"
                                    data-sku="CLO-001"
                                    data-icon="👟"
                                    data-featured="true"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="2"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="3"
                        data-name="ساعة ذكية"
                        data-category="إكسسوارات"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    ⌚
                                </div>

                                <div>
                                    <div class="product-name">
                                        ساعة ذكية
                                    </div>

                                    <div class="product-sku">
                                        SKU: ACC-001
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>إكسسوارات</td>

                        <td>
                            <div class="price-current">
                                75,000 د.ع
                            </div>
                            <div class="price-old">
                                100,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-low">
                                7
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="featured-badge">
                                مميز
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="3"
                                    data-name="ساعة ذكية"
                                    data-description="ساعة ذكية متعددة الاستخدامات"
                                    data-category="إكسسوارات"
                                    data-price="75000"
                                    data-old-price="100000"
                                    data-stock="7"
                                    data-sku="ACC-001"
                                    data-icon="⌚"
                                    data-featured="true"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="3"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="4"
                        data-name="حقيبة عملية"
                        data-category="إكسسوارات"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    🎒
                                </div>

                                <div>
                                    <div class="product-name">
                                        حقيبة عملية
                                    </div>

                                    <div class="product-sku">
                                        SKU: ACC-002
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>إكسسوارات</td>

                        <td>
                            <div class="price-current">
                                28,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-low">
                                5
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="not-featured">
                                —
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="4"
                                    data-name="حقيبة عملية"
                                    data-description="حقيبة عملية للاستخدام اليومي"
                                    data-category="إكسسوارات"
                                    data-price="28000"
                                    data-old-price=""
                                    data-stock="5"
                                    data-sku="ACC-002"
                                    data-icon="🎒"
                                    data-featured="false"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="4"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="5"
                        data-name="حامل هاتف مكتبي"
                        data-category="إلكترونيات"
                        data-status="hidden"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    📱
                                </div>

                                <div>
                                    <div class="product-name">
                                        حامل هاتف مكتبي
                                    </div>

                                    <div class="product-sku">
                                        SKU: ELEC-002
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>إلكترونيات</td>

                        <td>
                            <div class="price-current">
                                18,000 د.ع
                            </div>
                            <div class="price-old">
                                20,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                32
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-hidden">
                                ● مخفي
                            </span>
                        </td>

                        <td>
                            <span class="not-featured">
                                —
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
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
                                    data-id="5"
                                    data-name="حامل هاتف مكتبي"
                                    data-description="حامل هاتف مناسب للمكتب"
                                    data-category="إلكترونيات"
                                    data-price="18000"
                                    data-old-price="20000"
                                    data-stock="32"
                                    data-sku="ELEC-002"
                                    data-icon="📱"
                                    data-featured="false"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="5"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="6"
                        data-name="منتج منزلي عملي"
                        data-category="المنزل"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    🧴
                                </div>

                                <div>
                                    <div class="product-name">
                                        منتج منزلي عملي
                                    </div>

                                    <div class="product-sku">
                                        SKU: HOME-001
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>المنزل</td>

                        <td>
                            <div class="price-current">
                                22,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                14
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="not-featured">
                                —
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="6"
                                    data-name="منتج منزلي عملي"
                                    data-description="منتج عملي للاستخدام المنزلي"
                                    data-category="المنزل"
                                    data-price="22000"
                                    data-old-price=""
                                    data-stock="14"
                                    data-sku="HOME-001"
                                    data-icon="🧴"
                                    data-featured="false"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="6"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="7"
                        data-name="شاشة مكتبية"
                        data-category="إلكترونيات"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    🖥️
                                </div>

                                <div>
                                    <div class="product-name">
                                        شاشة مكتبية
                                    </div>

                                    <div class="product-sku">
                                        SKU: ELEC-003
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>إلكترونيات</td>

                        <td>
                            <div class="price-current">
                                180,000 د.ع
                            </div>
                            <div class="price-old">
                                220,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                11
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="not-featured">
                                —
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="7"
                                    data-name="شاشة مكتبية"
                                    data-description="شاشة مكتبية مناسبة للعمل والدراسة"
                                    data-category="إلكترونيات"
                                    data-price="180000"
                                    data-old-price="220000"
                                    data-stock="11"
                                    data-sku="ELEC-003"
                                    data-icon="🖥️"
                                    data-featured="false"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="7"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>


                    <tr
                        data-id="8"
                        data-name="تيشيرت عصري"
                        data-category="ملابس"
                        data-status="active"
                    >

                        <td>

                            <div class="product-info">

                                <div class="product-image">
                                    👕
                                </div>

                                <div>
                                    <div class="product-name">
                                        تيشيرت عصري
                                    </div>

                                    <div class="product-sku">
                                        SKU: CLO-002
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>ملابس</td>

                        <td>
                            <div class="price-current">
                                25,000 د.ع
                            </div>
                        </td>

                        <td>
                            <span class="stock-number stock-good">
                                21
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
                            </span>
                        </td>

                        <td>
                            <span class="not-featured">
                                —
                            </span>
                        </td>

                        <td>

                            <label class="switch">

                                <input
                                    type="checkbox"
                                    class="visibility-toggle"
                                    checked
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
                                    data-id="8"
                                    data-name="تيشيرت عصري"
                                    data-description="تيشيرت عصري ومريح"
                                    data-category="ملابس"
                                    data-price="25000"
                                    data-old-price=""
                                    data-stock="21"
                                    data-sku="CLO-002"
                                    data-icon="👕"
                                    data-featured="false"
                                >
                                    ✏️
                                </button>

                                <button
                                    type="button"
                                    class="action-btn delete delete-btn"
                                    title="حذف"
                                    data-id="8"
                                >
                                    🗑️
                                </button>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>


            <div
                class="empty-message"
                id="emptyMessage"
            >

                <div class="empty-icon">
                    📦
                </div>

                <div class="empty-title">
                    لا توجد منتجات
                </div>

                <div class="empty-description">
                    أضف أول منتج للمتجر حتى يبدأ بالظهور هنا
                </div>

            </div>

        </div>

    </div>

</div>


<!-- Product Modal -->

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


        <form id="productForm">

            <input
                type="hidden"
                id="editingId"
                value=""
            >


            <div class="form-grid">

                <div class="form-group full">

                    <label class="form-label">
                        اسم المنتج
                    </label>

                    <input
                        type="text"
                        id="productName"
                        class="form-input"
                        placeholder="مثال: سماعات لاسلكية"
                        required
                    >

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        وصف المنتج
                    </label>

                    <textarea
                        id="productDescription"
                        class="form-textarea"
                        placeholder="اكتب وصفا مختصرا للمنتج"
                    ></textarea>

                </div>


                <div class="form-group">

                    <label class="form-label">
                        القسم
                    </label>

                    <select
                        id="productCategory"
                        class="form-select"
                        required
                    >
                        <option value="">اختر القسم</option>
                        <option value="ملابس">ملابس</option>
                        <option value="إلكترونيات">إلكترونيات</option>
                        <option value="إكسسوارات">إكسسوارات</option>
                        <option value="المنزل">المنزل</option>
                        <option value="ألعاب">ألعاب</option>
                        <option value="رياضة">رياضة</option>
                    </select>

                </div>


                <div class="form-group">

                    <label class="form-label">
                        SKU
                    </label>

                    <input
                        type="text"
                        id="productSku"
                        class="form-input"
                        placeholder="مثال: ELEC-001"
                    >

                </div>


                <div class="form-group">

                    <label class="form-label">
                        السعر
                    </label>

                    <input
                        type="number"
                        id="productPrice"
                        class="form-input"
                        placeholder="35000"
                        min="0"
                        required
                    >

                </div>


                <div class="form-group">

                    <label class="form-label">
                        السعر القديم
                    </label>

                    <input
                        type="number"
                        id="productOldPrice"
                        class="form-input"
                        placeholder="44000"
                        min="0"
                    >

                </div>


                <div class="form-group">

                    <label class="form-label">
                        الكمية في المخزون
                    </label>

                    <input
                        type="number"
                        id="productStock"
                        class="form-input"
                        placeholder="20"
                        min="0"
                        required
                    >

                </div>


                <div class="form-group">

                    <label class="form-label">
                        رمز المنتج
                    </label>

                    <input
                        type="text"
                        id="productIcon"
                        class="form-input"
                        value="📦"
                        maxlength="4"
                    >

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        صورة المنتج
                    </label>

                    <label class="image-upload">

                        <input
                            type="file"
                            id="productImage"
                            accept="image/*"
                        >

                        <div class="upload-icon">
                            🖼️
                        </div>

                        <div class="upload-text">
                            اضغط لاختيار صورة المنتج
                        </div>

                        <div class="upload-hint">
                            PNG أو JPG أو WEBP
                        </div>

                    </label>


                    <div
                        class="image-preview"
                        id="productImagePreview"
                    >

                        <img
                            id="productPreviewImage"
                            src=""
                            alt="معاينة صورة المنتج"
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

    const productsTableBody =
        document.getElementById('productsTableBody');

    const emptyMessage =
        document.getElementById('emptyMessage');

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


    // Open Add Modal

    addProductBtn.addEventListener('click', function () {

        productForm.reset();

        editingId.value = '';

        modalTitle.textContent = 'إضافة منتج';

        productIcon.value = '📦';

        productVisible.checked = true;

        productImagePreview.style.display = 'none';

        productPreviewImage.src = '';

        productModal.classList.add('active');

        productName.focus();

    });


    // Close Modal
    // يغلق فقط بزر X أو زر إلغاء
    // لا يغلق عند الضغط خارج النافذة أو ESC

    function closeProductModal() {
        productModal.classList.remove('active');
    }

    closeModal.addEventListener(
        'click',
        closeProductModal
    );

    cancelModal.addEventListener(
        'click',
        closeProductModal
    );


    // Image Preview

    productImage.addEventListener(
        'change',
        function () {

            const file = this.files[0];

            if (!file) {

                productImagePreview.style.display =
                    'none';

                productPreviewImage.src = '';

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


    // Edit Product

    document.addEventListener(
        'click',
        function (event) {

            const editButton =
                event.target.closest('.edit-btn');

            if (!editButton) {
                return;
            }


            editingId.value =
                editButton.dataset.id;

            productName.value =
                editButton.dataset.name || '';

            productDescription.value =
                editButton.dataset.description || '';

            productCategory.value =
                editButton.dataset.category || '';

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


            const row =
                document.querySelector(
                    `tr[data-id="${editingId.value}"]`
                );

            if (row) {

                const visibleInput =
                    row.querySelector(
                        '.visibility-toggle'
                    );

                productVisible.checked =
                    visibleInput
                        ? visibleInput.checked
                        : true;

            }


            modalTitle.textContent =
                'تعديل المنتج';

            productImagePreview.style.display =
                'none';

            productPreviewImage.src =
                '';

            productModal.classList.add(
                'active'
            );

            productName.focus();

        }
    );


    // Save Product

    productForm.addEventListener(
        'submit',
        function (event) {

            event.preventDefault();


            const name =
                productName.value.trim();

            const category =
                productCategory.value;

            const price =
                productPrice.value;

            const stock =
                productStock.value;


            if (!name) {

                showToast(
                    'يرجى إدخال اسم المنتج'
                );

                productName.focus();

                return;
            }


            if (!category) {

                showToast(
                    'يرجى اختيار القسم'
                );

                productCategory.focus();

                return;
            }


            if (!price || Number(price) < 0) {

                showToast(
                    'يرجى إدخال سعر صحيح'
                );

                productPrice.focus();

                return;
            }


            if (
                stock === '' ||
                Number(stock) < 0
            ) {

                showToast(
                    'يرجى إدخال كمية المخزون'
                );

                productStock.focus();

                return;
            }


            const id =
                editingId.value;


            if (id) {

                const row =
                    document.querySelector(
                        `tr[data-id="${id}"]`
                    );


                if (row) {

                    const productNameElement =
                        row.querySelector(
                            '.product-name'
                        );

                    const productImageElement =
                        row.querySelector(
                            '.product-image'
                        );

                    const categoryElement =
                        row.cells[1];

                    const priceElement =
                        row.cells[2];

                    const stockElement =
                        row.querySelector(
                            '.stock-number'
                        );

                    const statusElement =
                        row.querySelector(
                            '.status-badge'
                        );

                    const featuredElement =
                        row.cells[5];


                    productNameElement.textContent =
                        name;

                    productImageElement.textContent =
                        productIcon.value.trim() ||
                        '📦';

                    categoryElement.textContent =
                        category;


                    priceElement.innerHTML = `
                        <div class="price-current">
                            ${formatPrice(price)} د.ع
                        </div>

                        ${
                            productOldPrice.value
                            ? `
                                <div class="price-old">
                                    ${formatPrice(productOldPrice.value)} د.ع
                                </div>
                            `
                            : ''
                        }
                    `;


                    stockElement.textContent =
                        stock;

                    stockElement.className =
                        'stock-number ' +
                        getStockClass(Number(stock));


                    row.dataset.name =
                        name;

                    row.dataset.category =
                        category;


                    const visible =
                        productVisible.checked;


                    row.dataset.status =
                        visible
                        ? 'active'
                        : 'hidden';


                    statusElement.className =
                        visible
                        ? 'status-badge status-active'
                        : 'status-badge status-hidden';


                    statusElement.textContent =
                        visible
                        ? '● نشط'
                        : '● مخفي';


                    const visibilityInput =
                        row.querySelector(
                            '.visibility-toggle'
                        );

                    if (visibilityInput) {
                        visibilityInput.checked =
                            visible;
                    }


                    if (
                        productFeatured.checked
                    ) {

                        featuredElement.innerHTML =
                            '<span class="featured-badge">مميز</span>';

                    } else {

                        featuredElement.innerHTML =
                            '<span class="not-featured">—</span>';

                    }


                    const editButton =
                        row.querySelector(
                            '.edit-btn'
                        );


                    editButton.dataset.name =
                        name;

                    editButton.dataset.description =
                        productDescription.value.trim();

                    editButton.dataset.category =
                        category;

                    editButton.dataset.price =
                        price;

                    editButton.dataset.oldPrice =
                        productOldPrice.value;

                    editButton.dataset.stock =
                        stock;

                    editButton.dataset.sku =
                        productSku.value.trim();

                    editButton.dataset.icon =
                        productIcon.value.trim() ||
                        '📦';

                    editButton.dataset.featured =
                        productFeatured.checked
                        ? 'true'
                        : 'false';


                    showToast(
                        'تم تعديل المنتج بنجاح'
                    );

                }

            } else {

                const newId =
                    Date.now().toString();


                const row =
                    document.createElement('tr');

                row.dataset.id =
                    newId;

                row.dataset.name =
                    name;

                row.dataset.category =
                    category;

                row.dataset.status =
                    productVisible.checked
                    ? 'active'
                    : 'hidden';


                const icon =
                    productIcon.value.trim() ||
                    '📦';


                const visible =
                    productVisible.checked;


                const featured =
                    productFeatured.checked;


                row.innerHTML = `

                    <td>

                        <div class="product-info">

                            <div class="product-image">
                                ${escapeHtml(icon)}
                            </div>

                            <div>

                                <div class="product-name">
                                    ${escapeHtml(name)}
                                </div>

                                <div class="product-sku">
                                    SKU:
                                    ${escapeHtml(productSku.value.trim() || '—')}
                                </div>

                            </div>

                        </div>

                    </td>


                    <td>
                        ${escapeHtml(category)}
                    </td>


                    <td>

                        <div class="price-current">
                            ${formatPrice(price)} د.ع
                        </div>

                        ${
                            productOldPrice.value
                            ? `
                                <div class="price-old">
                                    ${formatPrice(productOldPrice.value)} د.ع
                                </div>
                            `
                            : ''
                        }

                    </td>


                    <td>

                        <span class="stock-number ${getStockClass(Number(stock))}">
                            ${escapeHtml(stock)}
                        </span>

                    </td>


                    <td>

                        <span class="status-badge ${
                            visible
                            ? 'status-active'
                            : 'status-hidden'
                        }">

                            ${
                                visible
                                ? '● نشط'
                                : '● مخفي'
                            }

                        </span>

                    </td>


                    <td>

                        ${
                            featured
                            ? '<span class="featured-badge">مميز</span>'
                            : '<span class="not-featured">—</span>'
                        }

                    </td>


                    <td>

                        <label class="switch">

                            <input
                                type="checkbox"
                                class="visibility-toggle"
                                ${visible ? 'checked' : ''}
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

                                data-id="${newId}"

                                data-name="${escapeAttribute(name)}"

                                data-description="${escapeAttribute(productDescription.value.trim())}"

                                data-category="${escapeAttribute(category)}"

                                data-price="${escapeAttribute(price)}"

                                data-old-price="${escapeAttribute(productOldPrice.value)}"

                                data-stock="${escapeAttribute(stock)}"

                                data-sku="${escapeAttribute(productSku.value.trim())}"

                                data-icon="${escapeAttribute(icon)}"

                                data-featured="${featured}"
                            >
                                ✏️
                            </button>


                            <button
                                type="button"
                                class="action-btn delete delete-btn"
                                title="حذف"
                                data-id="${newId}"
                            >
                                🗑️
                            </button>

                        </div>

                    </td>

                `;


                productsTableBody.appendChild(
                    row
                );


                showToast(
                    'تمت إضافة المنتج بنجاح'
                );

            }


            updateEmptyState();

            productModal.classList.remove(
                'active'
            );

            applyFilters();

        }
    );


    // Delete Product

    document.addEventListener(
        'click',
        function (event) {

            const deleteButton =
                event.target.closest(
                    '.delete-btn'
                );

            if (!deleteButton) {
                return;
            }


            const row =
                deleteButton.closest('tr');


            const name =
                row.querySelector(
                    '.product-name'
                ).textContent.trim();


            if (
                !confirm(
                    `هل أنت متأكد من حذف المنتج "${name}"؟`
                )
            ) {
                return;
            }


            row.remove();

            updateEmptyState();

            showToast(
                'تم حذف المنتج'
            );

        }
    );


    // Visibility

    document.addEventListener(
        'change',
        function (event) {

            if (
                !event.target.classList.contains(
                    'visibility-toggle'
                )
            ) {
                return;
            }


            const row =
                event.target.closest('tr');


            if (!row) {
                return;
            }


            const status =
                row.querySelector(
                    '.status-badge'
                );


            if (
                event.target.checked
            ) {

                status.className =
                    'status-badge status-active';

                status.textContent =
                    '● نشط';

                row.dataset.status =
                    'active';

            } else {

                status.className =
                    'status-badge status-hidden';

                status.textContent =
                    '● مخفي';

                row.dataset.status =
                    'hidden';

            }


            applyFilters();

        }
    );


    // Search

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


    // Reset Filters

    resetFilters.addEventListener(
        'click',
        function () {

            searchProducts.value = '';

            categoryFilter.value = '';

            statusFilter.value = '';

            applyFilters();

        }
    );


    // Filter Products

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


        let visibleCount = 0;


        rows.forEach(
            function (row) {

                const name =
                    (
                        row.dataset.name || ''
                    ).toLowerCase();

                const rowCategory =
                    row.dataset.category || '';

                const rowStatus =
                    row.dataset.status || '';


                const matchesSearch =
                    !search ||
                    name.includes(search);


                const matchesCategory =
                    !category ||
                    rowCategory === category;


                const matchesStatus =
                    !status ||
                    rowStatus === status;


                if (
                    matchesSearch &&
                    matchesCategory &&
                    matchesStatus
                ) {

                    row.style.display = '';

                    visibleCount++;

                } else {

                    row.style.display =
                        'none';

                }

            }
        );


        if (
            visibleCount === 0
        ) {

            emptyMessage.style.display =
                'block';

        } else {

            emptyMessage.style.display =
                'none';

        }

    }


    // Empty State

    function updateEmptyState() {

        const count =
            productsTableBody
                .querySelectorAll('tr')
                .length;


        if (count === 0) {

            productsTableBody.parentElement
                .style.display = 'none';

            emptyMessage.style.display =
                'block';

        } else {

            productsTableBody.parentElement
                .style.display = 'table';

            emptyMessage.style.display =
                'none';

        }

    }


    // Format Price

    function formatPrice(value) {

        return Number(value || 0)
            .toLocaleString('en-US');

    }


    // Stock Status

    function getStockClass(stock) {

        if (stock === 0) {
            return 'stock-out';
        }

        if (stock <= 7) {
            return 'stock-low';
        }

        return 'stock-good';

    }


    // Toast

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


    // Escape HTML

    function escapeHtml(value) {

        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }


    function escapeAttribute(value) {

        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

    }

</script>
@endsection
