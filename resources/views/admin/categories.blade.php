@extends('admin.layout')

@section('title', 'إدارة الأقسام')
@section('page-title', 'الأقسام')
@section('page-description', 'إدارة أقسام المنتجات وتنظيم ظهورها في المتجر')

@section('styles')
<style>
    .categories-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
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
        gap: 16px;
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

    .add-category-btn {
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
    }

    .add-category-btn:hover {
        background: #2a2a2a;
    }

    .categories-table-wrapper {
        overflow-x: auto;
    }

    .categories-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .categories-table th {
        text-align: right;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        padding: 13px 14px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .categories-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        color: #333;
        vertical-align: middle;
    }

    .categories-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-image {
        width: 52px;
        height: 52px;
        border-radius: 11px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .category-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .category-name {
        font-weight: 800;
        color: #222;
        margin-bottom: 4px;
    }

    .category-id {
        color: #999;
        font-size: 11px;
    }

    .product-count {
        font-weight: 700;
        color: #444;
    }

    .order-number {
        width: 45px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border-radius: 8px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #edf8ef;
        color: #28753a;
    }

    .status-hidden {
        background: #f3f3f3;
        color: #777;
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
        background: white;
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
        max-width: 560px;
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
    .form-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 13px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: #fff;
        transition: .2s;
        box-sizing: border-box;
    }

    .form-input:focus,
    .form-textarea:focus {
        border-color: #111;
        box-shadow: 0 0 0 3px rgba(0,0,0,.05);
    }

    .form-textarea {
        min-height: 90px;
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
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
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

    @media (max-width: 700px) {

        .admin-card {
            padding: 18px;
        }

        .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .add-category-btn {
            width: 100%;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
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

<div class="categories-page">

    <div class="admin-card">

        <div class="card-header">

            <div>
                <h2 class="card-title">أقسام المتجر</h2>

                <p class="card-description">
                    أضف الأقسام وعدلها ونظم ظهورها في المتجر
                </p>
            </div>

            <button
                type="button"
                class="add-category-btn"
                id="addCategoryBtn"
            >
                + إضافة قسم
            </button>

        </div>


        <div class="categories-table-wrapper">

            <table class="categories-table">

                <thead>
                    <tr>
                        <th>القسم</th>
                        <th>عدد المنتجات</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>الظهور</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody id="categoriesTableBody">

                    <tr data-id="1">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    👕
                                </div>

                                <div>
                                    <div class="category-name">
                                        ملابس
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-001
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">32</span>
                        </td>

                        <td>
                            <span class="order-number">1</span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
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
                                    data-name="ملابس"
                                    data-description="قسم الملابس"
                                    data-icon="👕"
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


                    <tr data-id="2">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    💻
                                </div>

                                <div>
                                    <div class="category-name">
                                        إلكترونيات
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-002
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">45</span>
                        </td>

                        <td>
                            <span class="order-number">2</span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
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
                                    data-name="إلكترونيات"
                                    data-description="قسم الإلكترونيات"
                                    data-icon="💻"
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


                    <tr data-id="3">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    🕶️
                                </div>

                                <div>
                                    <div class="category-name">
                                        إكسسوارات
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-003
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">27</span>
                        </td>

                        <td>
                            <span class="order-number">3</span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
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
                                    data-name="إكسسوارات"
                                    data-description="قسم الإكسسوارات"
                                    data-icon="🕶️"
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


                    <tr data-id="4">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    🏠
                                </div>

                                <div>
                                    <div class="category-name">
                                        المنزل
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-004
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">38</span>
                        </td>

                        <td>
                            <span class="order-number">4</span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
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
                                    data-name="المنزل"
                                    data-description="منتجات المنزل"
                                    data-icon="🏠"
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


                    <tr data-id="5">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    🎮
                                </div>

                                <div>
                                    <div class="category-name">
                                        ألعاب
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-005
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">21</span>
                        </td>

                        <td>
                            <span class="order-number">5</span>
                        </td>

                        <td>
                            <span class="status-badge status-active">
                                ● نشط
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
                                    data-id="5"
                                    data-name="ألعاب"
                                    data-description="ألعاب وإكسسوارات الألعاب"
                                    data-icon="🎮"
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


                    <tr data-id="6">

                        <td>

                            <div class="category-info">

                                <div class="category-image">
                                    ⚽
                                </div>

                                <div>
                                    <div class="category-name">
                                        رياضة
                                    </div>

                                    <div class="category-id">
                                        ID: CAT-006
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <span class="product-count">19</span>
                        </td>

                        <td>
                            <span class="order-number">6</span>
                        </td>

                        <td>
                            <span class="status-badge status-hidden">
                                ● مخفي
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
                                    data-id="6"
                                    data-name="رياضة"
                                    data-description="منتجات رياضية"
                                    data-icon="⚽"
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

                </tbody>

            </table>


            <div class="empty-message" id="emptyMessage">

                <div class="empty-icon">
                    📂
                </div>

                <div class="empty-title">
                    لا توجد أقسام
                </div>

                <div class="empty-description">
                    أضف أول قسم للمتجر حتى تبدأ بتنظيم المنتجات
                </div>

            </div>

        </div>

    </div>

</div>


<!-- Add / Edit Modal -->

<div class="modal-overlay" id="categoryModal">

    <div class="modal">

        <div class="modal-header">

            <div>
                <h2 class="modal-title" id="modalTitle">
                    إضافة قسم
                </h2>

                <p class="modal-description">
                    أدخل معلومات القسم الأساسية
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


        <form id="categoryForm">

            <input
                type="hidden"
                id="editingId"
                value=""
            >

            <div class="form-grid">

                <div class="form-group full">

                    <label class="form-label">
                        اسم القسم
                    </label>

                    <input
                        type="text"
                        id="categoryName"
                        class="form-input"
                        placeholder="مثال: ملابس رجالية"
                        required
                    >

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        وصف القسم
                    </label>

                    <textarea
                        id="categoryDescription"
                        class="form-textarea"
                        placeholder="وصف مختصر للقسم"
                    ></textarea>

                </div>


                <div class="form-group">

                    <label class="form-label">
                        ترتيب القسم
                    </label>

                    <input
                        type="number"
                        id="categoryOrder"
                        class="form-input"
                        value="7"
                        min="1"
                    >

                </div>


                <div class="form-group">

                    <label class="form-label">
                        رمز القسم
                    </label>

                    <input
                        type="text"
                        id="categoryIcon"
                        class="form-input"
                        value="📦"
                        maxlength="4"
                    >

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        صورة القسم
                    </label>

                    <label class="image-upload">

                        <input
                            type="file"
                            id="categoryImage"
                            accept="image/*"
                        >

                        <div class="upload-icon">
                            🖼️
                        </div>

                        <div class="upload-text">
                            اضغط لاختيار صورة
                        </div>

                        <div class="upload-hint">
                            PNG أو JPG أو WEBP
                        </div>

                    </label>


                    <div
                        class="image-preview"
                        id="categoryImagePreview"
                    >

                        <img
                            id="categoryPreviewImage"
                            src=""
                            alt="معاينة صورة القسم"
                        >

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
                    حفظ القسم
                </button>

            </div>

        </form>

    </div>

</div>


<div class="toast" id="toast"></div>

@endsection


@section('scripts')
<script>

    const modal = document.getElementById('categoryModal');
    const addCategoryBtn = document.getElementById('addCategoryBtn');
    const closeModal = document.getElementById('closeModal');
    const cancelModal = document.getElementById('cancelModal');

    const categoryForm = document.getElementById('categoryForm');
    const modalTitle = document.getElementById('modalTitle');

    const editingId = document.getElementById('editingId');
    const categoryName = document.getElementById('categoryName');
    const categoryDescription = document.getElementById('categoryDescription');
    const categoryOrder = document.getElementById('categoryOrder');
    const categoryIcon = document.getElementById('categoryIcon');

    const categoryImage = document.getElementById('categoryImage');
    const categoryImagePreview = document.getElementById('categoryImagePreview');
    const categoryPreviewImage = document.getElementById('categoryPreviewImage');

    const tableBody = document.getElementById('categoriesTableBody');
    const emptyMessage = document.getElementById('emptyMessage');
    const toast = document.getElementById('toast');


    // Open modal

    addCategoryBtn.addEventListener('click', function () {

        categoryForm.reset();

        editingId.value = '';
        categoryOrder.value = tableBody.children.length + 1;
        categoryIcon.value = '📦';

        modalTitle.textContent = 'إضافة قسم';

        categoryImagePreview.style.display = 'none';
        categoryPreviewImage.src = '';

        modal.classList.add('active');

        categoryName.focus();
    });


    // Close modal

    function closeCategoryModal() {
        modal.classList.remove('active');
    }

    closeModal.addEventListener('click', closeCategoryModal);
    cancelModal.addEventListener('click', closeCategoryModal);


  


    // Image preview

    categoryImage.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            categoryImagePreview.style.display = 'none';
            categoryPreviewImage.src = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            categoryPreviewImage.src = event.target.result;

            categoryImagePreview.style.display = 'block';

        };

        reader.readAsDataURL(file);

    });


    // Add / Edit category

    categoryForm.addEventListener('submit', function (event) {

        event.preventDefault();

        const name = categoryName.value.trim();

        if (!name) {
            showToast('يرجى إدخال اسم القسم');
            categoryName.focus();
            return;
        }


        const id = editingId.value;


        if (id) {

            const row = document.querySelector(
                `tr[data-id="${id}"]`
            );

            if (row) {

                const nameElement = row.querySelector('.category-name');
                const iconElement = row.querySelector('.category-image');

                nameElement.textContent = name;

                iconElement.textContent =
                    categoryIcon.value.trim() || '📦';

                const editButton = row.querySelector('.edit-btn');

                editButton.dataset.name = name;
                editButton.dataset.description =
                    categoryDescription.value.trim();

                editButton.dataset.icon =
                    categoryIcon.value.trim() || '📦';

                showToast('تم تعديل القسم بنجاح');

            }

        } else {

            const newId =
                Date.now().toString();

            const order =
                categoryOrder.value || tableBody.children.length + 1;

            const icon =
                categoryIcon.value.trim() || '📦';


            const row = document.createElement('tr');

            row.dataset.id = newId;

            row.innerHTML = `

                <td>

                    <div class="category-info">

                        <div class="category-image">
                            ${icon}
                        </div>

                        <div>

                            <div class="category-name">
                                ${escapeHtml(name)}
                            </div>

                            <div class="category-id">
                                ID: CAT-${newId.slice(-3)}
                            </div>

                        </div>

                    </div>

                </td>


                <td>
                    <span class="product-count">0</span>
                </td>


                <td>
                    <span class="order-number">
                        ${escapeHtml(order)}
                    </span>
                </td>


                <td>
                    <span class="status-badge status-active">
                        ● نشط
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
                            data-id="${newId}"
                            data-name="${escapeAttribute(name)}"
                            data-description="${escapeAttribute(categoryDescription.value.trim())}"
                            data-icon="${escapeAttribute(icon)}"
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


            tableBody.appendChild(row);

            showToast('تمت إضافة القسم بنجاح');

        }


        updateEmptyState();

        closeCategoryModal();

    });


    // Edit button

    document.addEventListener('click', function (event) {

        const editButton =
            event.target.closest('.edit-btn');

        if (!editButton) {
            return;
        }


        editingId.value =
            editButton.dataset.id;

        categoryName.value =
            editButton.dataset.name || '';

        categoryDescription.value =
            editButton.dataset.description || '';

        categoryIcon.value =
            editButton.dataset.icon || '📦';


        const row =
            document.querySelector(
                `tr[data-id="${editingId.value}"]`
            );

        if (row) {

            const orderElement =
                row.querySelector('.order-number');

            categoryOrder.value =
                orderElement
                    ? orderElement.textContent.trim()
                    : '';

        }


        modalTitle.textContent = 'تعديل القسم';

        categoryImagePreview.style.display = 'none';
        categoryPreviewImage.src = '';

        modal.classList.add('active');

        categoryName.focus();

    });


    // Delete button

    document.addEventListener('click', function (event) {

        const deleteButton =
            event.target.closest('.delete-btn');

        if (!deleteButton) {
            return;
        }


        const row =
            deleteButton.closest('tr');

        const name =
            row.querySelector('.category-name').textContent.trim();


        if (!confirm(
            `هل أنت متأكد من حذف قسم "${name}"؟`
        )) {
            return;
        }


        row.remove();

        updateEmptyState();

        showToast('تم حذف القسم');

    });


    // Visibility

    document.addEventListener('change', function (event) {

        if (!event.target.classList.contains('visibility-toggle')) {
            return;
        }


        const row =
            event.target.closest('tr');

        if (!row) {
            return;
        }


        const status =
            row.querySelector('.status-badge');


        if (event.target.checked) {

            status.className =
                'status-badge status-active';

            status.textContent =
                '● نشط';

        } else {

            status.className =
                'status-badge status-hidden';

            status.textContent =
                '● مخفي';

        }

    });


    // Empty state

    function updateEmptyState() {

        if (tableBody.children.length === 0) {

            tableBody.parentElement.style.display = 'none';

            emptyMessage.style.display = 'block';

        } else {

            tableBody.parentElement.style.display = 'table';

            emptyMessage.style.display = 'none';

        }

    }


    // Toast

    function showToast(message) {

        toast.textContent = message;

        toast.classList.add('show');

        setTimeout(function () {
            toast.classList.remove('show');
        }, 2500);

    }


    // Prevent HTML injection in dynamic text

    function escapeHtml(value) {

        return value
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


    // ESC closes modal



</script>
@endsection
