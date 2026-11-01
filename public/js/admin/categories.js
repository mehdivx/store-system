
'use strict';

document.addEventListener('DOMContentLoaded', function () {
    const page = document.getElementById('categoriesPage');

    if (!page) {
        return;
    }

    const storeUrl = page.dataset.storeUrl;
    const actionUrlsEndpoint = page.dataset.actionUrlsUrl;

    const modal = document.getElementById('categoryModal');
    const addButton = document.getElementById('addCategoryBtn');
    const closeButton = document.getElementById('closeModal');
    const cancelButton = document.getElementById('cancelModal');
    const form = document.getElementById('categoryForm');

    const modalTitle = document.getElementById('modalTitle');
    const editingId = document.getElementById('editingId');
    const nameInput = document.getElementById('categoryName');
    const descriptionInput = document.getElementById('categoryDescription');
    const orderInput = document.getElementById('categoryOrder');
    const iconInput = document.getElementById('categoryIcon');

    const table = document.querySelector('.categories-table');
    const tableBody = document.getElementById('categoriesTableBody');
    const emptyMessage = document.getElementById('emptyMessage');
    const toast = document.getElementById('toast');
    const saveButton = document.getElementById('saveCategoryBtn');

    if (
        !modal || !addButton || !form || !tableBody ||
        !emptyMessage || !toast || !saveButton
    ) {
        console.error('تعذر العثور على عناصر صفحة إدارة الأقسام.');
        return;
    }

    let toastTimer = null;
    let activeRequestCount = 0;

    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('show');

        if (toastTimer !== null) {
            clearTimeout(toastTimer);
        }

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
            toastTimer = null;
        }, 3000);
    }

    function getCsrfToken() {
        return form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';
    }

    function createFormData(values = {}) {
        const formData = new FormData();
        const csrfToken = getCsrfToken();

        if (!csrfToken) {
            throw new Error('تعذر العثور على رمز الحماية CSRF.');
        }

        formData.append('_token', csrfToken);

        Object.entries(values).forEach(function ([key, value]) {
            formData.append(key, String(value));
        });

        return formData;
    }

    async function sendRequest(url, method, formData) {
        if (!url) {
            throw new Error('رابط العملية غير متوفر.');
        }

        formData.delete('_method');

        if (method !== 'POST') {
            formData.append('_method', method);
        }

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error(
                response.ok
                    ? 'استجابة الخادم ليست JSON صالحاً.'
                    : `فشل الطلب. رمز الاستجابة: ${response.status}`
            );
        }

        if (!response.ok) {
            const validationErrors = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : '';

            throw new Error(
                validationErrors
                || data.message
                || `فشل الطلب. رمز الاستجابة: ${response.status}`
            );
        }

        return data;
    }

    async function getActionUrls(id) {
        const categoryId = String(id ?? '').trim();

        if (!categoryId) {
            throw new Error('معرّف القسم غير صالح.');
        }

        const formData = createFormData({
            category_id: categoryId
        });

        const response = await fetch(actionUrlsEndpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error('تعذرت قراءة استجابة روابط العمليات.');
        }

        if (!response.ok) {
            const validationErrors = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : '';

            throw new Error(
                validationErrors
                || data.message
                || 'تعذر الحصول على روابط العمليات.'
            );
        }

        if (!data.update || !data.delete || !data.toggle) {
            throw new Error('روابط العمليات التي أعادها الخادم غير مكتملة.');
        }

        return data;
    }

    function openModal() {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeCategoryModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';

        addButton.focus();
    }

    function resetFormForCreate() {
        form.reset();

        editingId.value = '';
        nameInput.value = '';
        descriptionInput.value = '';
        orderInput.value = String(tableBody.querySelectorAll('tr').length + 1);
        iconInput.value = '📦';

        modalTitle.textContent = 'إضافة قسم';
        saveButton.textContent = 'حفظ القسم';
        saveButton.disabled = false;

        openModal();
        nameInput.focus();
    }

    function updateEmptyState() {
        const hasCategories = tableBody.querySelector('tr') !== null;

        emptyMessage.style.display = hasCategories ? 'none' : 'block';

        if (table) {
            table.style.display = hasCategories ? 'table' : 'none';
        }
    }

    function makeCell(className, text) {
        const cell = document.createElement('td');
        const element = document.createElement('span');

        if (className) {
            element.className = className;
        }

        element.textContent = text ?? '';
        cell.appendChild(element);

        return cell;
    }

    function createActionButton(className, title, id, text) {
        const button = document.createElement('button');

        button.type = 'button';
        button.className = className;
        button.title = title;
        button.setAttribute('aria-label', title);
        button.dataset.id = id;
        button.textContent = text;

        return button;
    }

    function buildCategoryRow(category) {
        const row = document.createElement('tr');
        row.dataset.id = category.id;

        // Category details
        const categoryCell = document.createElement('td');
        const info = document.createElement('div');
        info.className = 'category-info';

        const icon = document.createElement('div');
        icon.className = 'category-icon';
        icon.textContent = category.icon || '📦';

        const details = document.createElement('div');

        const name = document.createElement('div');
        name.className = 'category-name';
        name.textContent = category.name || '';

        const id = document.createElement('div');
        id.className = 'category-id';
        id.textContent = 'ID: ' + category.id;

        details.append(name, id);
        info.append(icon, details);
        categoryCell.appendChild(info);

        // Product count: retain the existing placeholder behavior.
        const productCell = makeCell('product-count', '0');

        // Sort order
        const orderCell = makeCell(
            'order-number',
            category.sort_order ?? 1
        );

        // Visibility status
        const statusCell = document.createElement('td');
        const status = document.createElement('span');

        status.className = category.is_visible
            ? 'status-badge status-active'
            : 'status-badge status-hidden';

        status.textContent = category.is_visible ? '● نشط' : '● مخفي';
        statusCell.appendChild(status);

        // Visibility switch
        const visibilityCell = document.createElement('td');
        const switchLabel = document.createElement('label');
        switchLabel.className = 'switch';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'visibility-toggle';
        checkbox.checked = Boolean(category.is_visible);
        checkbox.setAttribute(
            'aria-label',
            'إظهار القسم ' + (category.name || '')
        );

        const slider = document.createElement('span');
        slider.className = 'slider';

        switchLabel.append(checkbox, slider);
        visibilityCell.appendChild(switchLabel);

        // Actions
        const actionsCell = document.createElement('td');
        const actions = document.createElement('div');
        actions.className = 'actions';

        const edit = createActionButton(
            'action-btn edit-btn',
            'تعديل',
            category.id,
            '✏️'
        );

        edit.dataset.name = category.name || '';
        edit.dataset.description = category.description || '';
        edit.dataset.icon = category.icon || '';

        const remove = createActionButton(
            'action-btn delete delete-btn',
            'حذف',
            category.id,
            '🗑️'
        );

        actions.append(edit, remove);
        actionsCell.appendChild(actions);

        row.append(
            categoryCell,
            productCell,
            orderCell,
            statusCell,
            visibilityCell,
            actionsCell
        );

        return row;
    }

    function addCategoryRow(category) {
        if (!category || category.id == null) {
            throw new Error('لم يُرجع الخادم بيانات القسم الجديد بصورة صحيحة.');
        }

        const row = buildCategoryRow(category);
        tableBody.appendChild(row);
        updateEmptyState();
    }

    function updateCategoryRow(category) {
        if (!category || category.id == null) {
            throw new Error('لم يُرجع الخادم بيانات القسم المعدّل بصورة صحيحة.');
        }

        const row = Array.from(tableBody.querySelectorAll('tr')).find(
            function (item) {
                return item.dataset.id === String(category.id);
            }
        );

        if (!row) {
            throw new Error('لم يتم العثور على القسم لتحديث بياناته.');
        }

        const name = row.querySelector('.category-name');
        const icon = row.querySelector('.category-icon');
        const order = row.querySelector('.order-number');
        const status = row.querySelector('.status-badge');
        const checkbox = row.querySelector('.visibility-toggle');
        const edit = row.querySelector('.edit-btn');

        if (name) {
            name.textContent = category.name || '';
        }

        if (icon) {
            icon.textContent = category.icon || '📦';
        }

        if (order) {
            order.textContent = category.sort_order ?? 1;
        }

        if (status) {
            status.className = category.is_visible
                ? 'status-badge status-active'
                : 'status-badge status-hidden';

            status.textContent = category.is_visible ? '● نشط' : '● مخفي';
        }

        if (checkbox) {
            checkbox.checked = Boolean(category.is_visible);
        }

        if (edit) {
            edit.dataset.name = category.name || '';
            edit.dataset.description = category.description || '';
            edit.dataset.icon = category.icon || '';
        }

        updateEmptyState();
    }

    addButton.addEventListener('click', resetFormForCreate);

    if (closeButton) {
        closeButton.addEventListener('click', closeCategoryModal);
    }

    if (cancelButton) {
        cancelButton.addEventListener('click', closeCategoryModal);
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeCategoryModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('active')) {
            closeCategoryModal();
        }
    });

    // Create and update
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const name = nameInput.value.trim();

        if (!name) {
            showToast('يرجى إدخال اسم القسم.');
            nameInput.focus();
            return;
        }

        const id = editingId.value.trim();
        const isEditing = id !== '';

        const values = {
            name: name,
            description: descriptionInput.value.trim(),
            sort_order: orderInput.value || '1',
            icon: iconInput.value.trim() || '📦'
        };

        saveButton.disabled = true;
        saveButton.textContent = isEditing ? 'جارٍ التعديل...' : 'جارٍ الحفظ...';

        try {
            if (isEditing) {
                const urls = await getActionUrls(id);
                const data = await sendRequest(
                    urls.update,
                    'PUT',
                    createFormData(values)
                );

                updateCategoryRow(data.category);
                showToast(data.message || 'تم تعديل القسم بنجاح.');
            } else {
                const data = await sendRequest(
                    storeUrl,
                    'POST',
                    createFormData({
                        ...values,
                        is_visible: '1'
                    })
                );

                addCategoryRow(data.category);
                showToast(data.message || 'تمت إضافة القسم بنجاح.');
            }

            closeCategoryModal();
        } catch (error) {
            console.error('Category save failed:', error);
            showToast(error.message || 'حدث خطأ أثناء حفظ القسم.');
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = isEditing ? 'حفظ التعديل' : 'حفظ القسم';
        }
    });

    // Edit
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.edit-btn');

        if (!button) {
            return;
        }

        editingId.value = button.dataset.id || '';
        nameInput.value = button.dataset.name || '';
        descriptionInput.value = button.dataset.description || '';
        iconInput.value = button.dataset.icon || '📦';

        const row = button.closest('tr');
        const order = row?.querySelector('.order-number');

        orderInput.value = order?.textContent.trim() || '1';

        modalTitle.textContent = 'تعديل القسم';
        saveButton.textContent = 'حفظ التعديل';

        openModal();
        nameInput.focus();
    });

    // Delete
    document.addEventListener('click', async function (event) {
        const button = event.target.closest('.delete-btn');

        if (!button) {
            return;
        }

        const id = button.dataset.id;
        const row = button.closest('tr');

        if (!row || !id) {
            showToast('تعذر تحديد القسم المطلوب.');
            return;
        }

        const categoryName = row.querySelector('.category-name')
            ?.textContent.trim() || 'هذا القسم';

        if (!window.confirm(`هل أنت متأكد من حذف قسم "${categoryName}"؟`)) {
            return;
        }

        button.disabled = true;

        try {
            const urls = await getActionUrls(id);

            await sendRequest(
                urls.delete,
                'DELETE',
                createFormData()
            );

            row.remove();
            updateEmptyState();
            showToast('تم حذف القسم بنجاح.');
        } catch (error) {
            console.error('Category delete failed:', error);
            showToast(error.message || 'تعذر حذف القسم.');
        } finally {
            button.disabled = false;
        }
    });

    // Toggle visibility
    document.addEventListener('change', async function (event) {
        const checkbox = event.target;

        if (!checkbox.matches('.visibility-toggle')) {
            return;
        }

        const row = checkbox.closest('tr');

        if (!row) {
            return;
        }

        const id = row.dataset.id;
        const status = row.querySelector('.status-badge');
        const requestedState = checkbox.checked;

        checkbox.disabled = true;

        try {
            const urls = await getActionUrls(id);

            // Send the requested visibility state to the backend.
            const data = await sendRequest(
                urls.toggle,
                'PATCH',
                createFormData({
                    is_visible: requestedState ? '1' : '0'
                })
            );

            // Accept the server's confirmed state when it is provided.
            const confirmedState = typeof data.is_visible === 'boolean'
                ? data.is_visible
                : requestedState;

            checkbox.checked = confirmedState;

            if (status) {
                status.className = confirmedState
                    ? 'status-badge status-active'
                    : 'status-badge status-hidden';

                status.textContent = confirmedState ? '● نشط' : '● مخفي';
            }

            showToast(data.message || 'تم تحديث ظهور القسم.');
        } catch (error) {
            // Revert the visual change when the request fails.
            checkbox.checked = !requestedState;

            console.error('Category visibility update failed:', error);
            showToast(error.message || 'تعذر تحديث ظهور القسم.');
        } finally {
            checkbox.disabled = false;
        }
    });

    updateEmptyState();
});
