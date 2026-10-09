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

    .category-icon {
        width: 52px;
        height: 52px;
        border-radius: 11px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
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

    .btn:disabled {
        opacity: .6;
        cursor: not-allowed;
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

                    @foreach ($categories as $category)

                        <tr data-id="{{ $category->id }}">

                            <td>

                                <div class="category-info">

                                    <div class="category-icon">
                                        {{ $category->icon ?: '📦' }}
                                    </div>

                                    <div>

                                        <div class="category-name">
                                            {{ $category->name }}
                                        </div>

                                        <div class="category-id">
                                            ID: {{ $category->id }}
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>
                                <span class="product-count">0</span>
                            </td>

                            <td>
                                <span class="order-number">
                                    {{ $category->sort_order }}
                                </span>
                            </td>

                            <td>

                                @if ($category->is_visible)

                                    <span class="status-badge status-active">
                                        ● نشط
                                    </span>

                                @else

                                    <span class="status-badge status-hidden">
                                        ● مخفي
                                    </span>

                                @endif

                            </td>

                            <td>

                                <label class="switch">

                                    <input
                                        type="checkbox"
                                        class="visibility-toggle"
                                        {{ $category->is_visible ? 'checked' : '' }}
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
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description }}"
                                        data-icon="{{ $category->icon }}"
                                    >
                                        ✏️
                                    </button>

                                    <button
                                        type="button"
                                        class="action-btn delete delete-btn"
                                        title="حذف"
                                        data-id="{{ $category->id }}"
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
                style="{{ $categories->isEmpty() ? 'display:block;' : '' }}"
            >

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

                <h2
                    class="modal-title"
                    id="modalTitle"
                >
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
                        for="categoryName"
                    >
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

                    <label
                        class="form-label"
                        for="categoryDescription"
                    >
                        وصف القسم
                    </label>

                    <textarea
                        id="categoryDescription"
                        class="form-textarea"
                        placeholder="وصف مختصر للقسم"
                    ></textarea>

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="categoryOrder"
                    >
                        ترتيب القسم
                    </label>

                    <input
                        type="number"
                        id="categoryOrder"
                        class="form-input"
                        value="1"
                        min="1"
                        max="1000000"
                    >

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="categoryIcon"
                    >
                        رمز القسم
                    </label>

                    <input
                        type="text"
                        id="categoryIcon"
                        class="form-input"
                        value="📦"
                        maxlength="20"
                    >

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
                    id="saveCategoryBtn"
                >
                    حفظ القسم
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

    const modal =
        document.getElementById('categoryModal');

    const addCategoryBtn =
        document.getElementById('addCategoryBtn');

    const closeModal =
        document.getElementById('closeModal');

    const cancelModal =
        document.getElementById('cancelModal');

    const categoryForm =
        document.getElementById('categoryForm');

    const modalTitle =
        document.getElementById('modalTitle');

    const editingId =
        document.getElementById('editingId');

    const categoryName =
        document.getElementById('categoryName');

    const categoryDescription =
        document.getElementById('categoryDescription');

    const categoryOrder =
        document.getElementById('categoryOrder');

    const categoryIcon =
        document.getElementById('categoryIcon');

    const tableBody =
        document.getElementById('categoriesTableBody');

    const emptyMessage =
        document.getElementById('emptyMessage');

    const toast =
        document.getElementById('toast');

    const saveCategoryBtn =
        document.getElementById('saveCategoryBtn');


    // ============================================================
    // Routes
    // ============================================================

    const storeUrl =
        @json(route('admin.categories.store'));

    const updateUrlTemplate =
        @json(route('admin.categories.update', ['category' => '__ID__']));

    const deleteUrlTemplate =
        @json(route('admin.categories.destroy', ['category' => '__ID__']));

    const toggleUrlTemplate =
        @json(route('admin.categories.toggle', ['category' => '__ID__']));


    // ============================================================
    // Open modal
    // ============================================================

    addCategoryBtn.addEventListener('click', function () {

        categoryForm.reset();

        editingId.value = '';

        categoryOrder.value =
            tableBody.children.length + 1;

        categoryIcon.value = '📦';

        modalTitle.textContent =
            'إضافة قسم';

        saveCategoryBtn.textContent =
            'حفظ القسم';

        modal.classList.add('active');

        categoryName.focus();

    });


    // ============================================================
    // Close modal
    // ============================================================

    function closeCategoryModal() {

        modal.classList.remove('active');

    }

    closeModal.addEventListener(
        'click',
        closeCategoryModal
    );

    cancelModal.addEventListener(
        'click',
        closeCategoryModal
    );


    // ============================================================
    // API request helper
    // ============================================================

    async function sendCategoryRequest(
        url,
        method,
        formData
    ) {

        formData.append(
            '_method',
            method
        );

        const response =
            await fetch(url, {

                method: 'POST',

                headers: {
                    'Accept': 'application/json'
                },

                body: formData

            });

        let data = null;

        try {

            data =
                await response.json();

        } catch (error) {

            data = null;

        }

        if (!response.ok) {

            const validationMessage =
                data?.errors
                    ? Object.values(data.errors)
                        .flat()
                        .join(' ')
                    : null;

            throw new Error(
                validationMessage ||
                data?.message ||
                'حدث خطأ غير متوقع.'
            );

        }

        return data;

    }


    // ============================================================
    // Add / Edit category
    // ============================================================

    categoryForm.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();

            const name =
                categoryName.value.trim();

            if (!name) {

                showToast(
                    'يرجى إدخال اسم القسم'
                );

                categoryName.focus();

                return;
            }


            const id =
                editingId.value;


            const formData =
                new FormData(categoryForm);


            formData.append(
                'name',
                name
            );

            formData.append(
                'description',
                categoryDescription.value.trim()
            );

            formData.append(
                'sort_order',
                categoryOrder.value || '1'
            );

            formData.append(
                'icon',
                categoryIcon.value.trim() || '📦'
            );

            formData.append(
                'is_visible',
                '1'
            );


            saveCategoryBtn.disabled =
                true;

            saveCategoryBtn.textContent =
                id
                    ? 'جارٍ التعديل...'
                    : 'جارٍ الحفظ...';


            try {

                let data;

                if (id) {

                    const url =
                        updateUrlTemplate.replace(
                            '__ID__',
                            encodeURIComponent(id)
                        );

                    data =
                        await sendCategoryRequest(
                            url,
                            'PUT',
                            formData
                        );

                    updateCategoryRow(
                        data.category
                    );

                    showToast(
                        data.message ||
                        'تم تعديل القسم بنجاح'
                    );

                } else {

                    data =
                        await sendCategoryRequest(
                            storeUrl,
                            'POST',
                            formData
                        );

                    addCategoryRow(
                        data.category
                    );

                    showToast(
                        data.message ||
                        'تمت إضافة القسم بنجاح'
                    );

                }


                updateEmptyState();

                closeCategoryModal();

            } catch (error) {

                console.error(
                    'Category request failed:',
                    error
                );

                showToast(
                    error.message ||
                    'حدث خطأ غير متوقع.'
                );

            } finally {

                saveCategoryBtn.disabled =
                    false;

                saveCategoryBtn.textContent =
                    id
                        ? 'حفظ التعديل'
                        : 'حفظ القسم';

            }

        }
    );


    // ============================================================
    // Add row
    // ============================================================

    function addCategoryRow(category) {

        const row =
            document.createElement('tr');

        row.dataset.id =
            category.id;


        const tdCategory =
            document.createElement('td');

        const categoryInfo =
            document.createElement('div');

        categoryInfo.className =
            'category-info';


        const iconContainer =
            document.createElement('div');

        iconContainer.className =
            'category-icon';

        iconContainer.textContent =
            category.icon || '📦';


        const textContainer =
            document.createElement('div');


        const nameElement =
            document.createElement('div');

        nameElement.className =
            'category-name';

        nameElement.textContent =
            category.name;


        const idElement =
            document.createElement('div');

        idElement.className =
            'category-id';

        idElement.textContent =
            'ID: ' + category.id;


        textContainer.appendChild(
            nameElement
        );

        textContainer.appendChild(
            idElement
        );


        categoryInfo.appendChild(
            iconContainer
        );

        categoryInfo.appendChild(
            textContainer
        );

        tdCategory.appendChild(
            categoryInfo
        );


        // Product count

        const tdProducts =
            document.createElement('td');

        const productCount =
            document.createElement('span');

        productCount.className =
            'product-count';

        productCount.textContent =
            '0';

        tdProducts.appendChild(
            productCount
        );


        // Sort order

        const tdOrder =
            document.createElement('td');

        const orderElement =
            document.createElement('span');

        orderElement.className =
            'order-number';

        orderElement.textContent =
            category.sort_order;

        tdOrder.appendChild(
            orderElement
        );


        // Status

        const tdStatus =
            document.createElement('td');

        const status =
            document.createElement('span');

        status.className =
            category.is_visible
                ? 'status-badge status-active'
                : 'status-badge status-hidden';

        status.textContent =
            category.is_visible
                ? '● نشط'
                : '● مخفي';

        tdStatus.appendChild(
            status
        );


        // Visibility

        const tdVisibility =
            document.createElement('td');

        const switchLabel =
            document.createElement('label');

        switchLabel.className =
            'switch';


        const checkbox =
            document.createElement('input');

        checkbox.type =
            'checkbox';

        checkbox.className =
            'visibility-toggle';

        checkbox.checked =
            Boolean(category.is_visible);


        const slider =
            document.createElement('span');

        slider.className =
            'slider';


        switchLabel.appendChild(
            checkbox
        );

        switchLabel.appendChild(
            slider
        );

        tdVisibility.appendChild(
            switchLabel
        );


        // Actions

        const tdActions =
            document.createElement('td');

        const actions =
            document.createElement('div');

        actions.className =
            'actions';


        const editButton =
            document.createElement('button');

        editButton.type =
            'button';

        editButton.className =
            'action-btn edit-btn';

        editButton.title =
            'تعديل';

        editButton.dataset.id =
            category.id;

        editButton.dataset.name =
            category.name || '';

        editButton.dataset.description =
            category.description || '';

        editButton.dataset.icon =
            category.icon || '';

        editButton.textContent =
            '✏️';


        const deleteButton =
            document.createElement('button');

        deleteButton.type =
            'button';

        deleteButton.className =
            'action-btn delete delete-btn';

        deleteButton.title =
            'حذف';

        deleteButton.dataset.id =
            category.id;

        deleteButton.textContent =
            '🗑️';


        actions.appendChild(
            editButton
        );

        actions.appendChild(
            deleteButton
        );

        tdActions.appendChild(
            actions
        );


        row.appendChild(
            tdCategory
        );

        row.appendChild(
            tdProducts
        );

        row.appendChild(
            tdOrder
        );

        row.appendChild(
            tdStatus
        );

        row.appendChild(
            tdVisibility
        );

        row.appendChild(
            tdActions
        );


        tableBody.appendChild(
            row
        );

    }


    // ============================================================
    // Update row
    // ============================================================

    function updateCategoryRow(category) {

        const row =
            document.querySelector(
                `tr[data-id="${category.id}"]`
            );

        if (!row) {
            return;
        }


        const nameElement =
            row.querySelector('.category-name');

        const orderElement =
            row.querySelector('.order-number');

        const status =
            row.querySelector('.status-badge');

        const checkbox =
            row.querySelector('.visibility-toggle');

        const iconContainer =
            row.querySelector('.category-icon');

        const editButton =
            row.querySelector('.edit-btn');


        if (nameElement) {

            nameElement.textContent =
                category.name;

        }


        if (orderElement) {

            orderElement.textContent =
                category.sort_order;

        }


        if (status) {

            status.className =
                category.is_visible
                    ? 'status-badge status-active'
                    : 'status-badge status-hidden';

            status.textContent =
                category.is_visible
                    ? '● نشط'
                    : '● مخفي';

        }


        if (checkbox) {

            checkbox.checked =
                Boolean(category.is_visible);

        }


        if (iconContainer) {

            iconContainer.textContent =
                category.icon || '📦';

        }


        if (editButton) {

            editButton.dataset.name =
                category.name || '';

            editButton.dataset.description =
                category.description || '';

            editButton.dataset.icon =
                category.icon || '';

        }

    }


    // ============================================================
    // Edit button
    // ============================================================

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


            editingId.value =
                editButton.dataset.id || '';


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
                    row.querySelector(
                        '.order-number'
                    );

                categoryOrder.value =
                    orderElement
                        ? orderElement.textContent.trim()
                        : '1';

            }


            modalTitle.textContent =
                'تعديل القسم';

            saveCategoryBtn.textContent =
                'حفظ التعديل';


            modal.classList.add(
                'active'
            );

            categoryName.focus();

        }
    );


    // ============================================================
    // Delete button
    // ============================================================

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


            const id =
                deleteButton.dataset.id;

            const row =
                deleteButton.closest('tr');

            if (!row) {
                return;
            }


            const name =
                row.querySelector(
                    '.category-name'
                )?.textContent.trim() || 'هذا القسم';


            if (!confirm(
                `هل أنت متأكد من حذف قسم "${name}"؟`
            )) {
                return;
            }


            try {

                const formData =
                    new FormData(categoryForm);


                const url =
                    deleteUrlTemplate.replace(
                        '__ID__',
                        encodeURIComponent(id)
                    );


                await sendCategoryRequest(
                    url,
                    'DELETE',
                    formData
                );


                row.remove();

                updateEmptyState();

                showToast(
                    'تم حذف القسم بنجاح'
                );

            } catch (error) {

                console.error(
                    'Category delete failed:',
                    error
                );

                showToast(
                    error.message ||
                    'تعذر حذف القسم.'
                );

            }

        }
    );


    // ============================================================
    // Visibility
    // ============================================================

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


            const checkbox =
                event.target;

            const row =
                checkbox.closest('tr');

            if (!row) {
                return;
            }


            const id =
                row.dataset.id;

            const status =
                row.querySelector(
                    '.status-badge'
                );


            const previousState =
                !checkbox.checked;


            checkbox.disabled =
                true;


            try {

                const formData =
                    new FormData(categoryForm);


                const url =
                    toggleUrlTemplate.replace(
                        '__ID__',
                        encodeURIComponent(id)
                    );


                const data =
                    await sendCategoryRequest(
                        url,
                        'PATCH',
                        formData
                    );


                checkbox.checked =
                    Boolean(data.is_visible);


                if (status) {

                    status.className =
                        data.is_visible
                            ? 'status-badge status-active'
                            : 'status-badge status-hidden';

                    status.textContent =
                        data.is_visible
                            ? '● نشط'
                            : '● مخفي';

                }


                showToast(
                    data.message ||
                    'تم تحديث الظهور'
                );

            } catch (error) {

                checkbox.checked =
                    previousState;

                console.error(
                    'Category toggle failed:',
                    error
                );

                showToast(
                    error.message ||
                    'تعذر تحديث الظهور.'
                );

            } finally {

                checkbox.disabled =
                    false;

            }

        }
    );


    // ============================================================
    // Empty state
    // ============================================================

    function updateEmptyState() {

        if (
            tableBody.children.length === 0
        ) {

            tableBody.parentElement.style.display =
                'none';

            emptyMessage.style.display =
                'block';

        } else {

            tableBody.parentElement.style.display =
                'table';

            emptyMessage.style.display =
                'none';

        }

    }


    // ============================================================
    // Toast
    // ============================================================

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


    // ============================================================
    // ESC closes modal
    // ============================================================

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
            ) {

                closeCategoryModal();

            }

        }
    );


    // ============================================================
    // Initial state
    // ============================================================

    updateEmptyState();

</script>
@endsection