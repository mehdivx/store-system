
'use strict';

/*
|--------------------------------------------------------------------------
| Discounts Page Data
|--------------------------------------------------------------------------
| These values are provided by the Blade view through window.discountPageData.
*/

const discountPageData = window.discountPageData ?? {};

const discountProducts = Array.isArray(discountPageData.products)
    ? discountPageData.products
    : [];

const discounts = Array.isArray(discountPageData.discounts)
    ? discountPageData.discounts
    : [];

const discountRoutes = discountPageData.routes ?? {};

const csrfToken = discountPageData.csrfToken ?? null;

/*
|--------------------------------------------------------------------------
| DOM Elements
|--------------------------------------------------------------------------
*/

const productSearchInput = document.getElementById('productSearchInput');
const productSearchResults = document.getElementById('productSearchResults');

const selectedProduct = document.getElementById('selectedProduct');
const selectedProductBox = document.getElementById('selectedProductBox');
const selectedProductName = document.getElementById('selectedProductName');
const selectedProductSku = document.getElementById('selectedProductSku');

const editingDiscountId = document.getElementById('editingDiscountId');
const discountValue = document.getElementById('discountValue');

const startDate = document.getElementById('startDate');
const endDate = document.getElementById('endDate');

const saveDiscountButton = document.getElementById('saveDiscountButton');

const discountModal = document.getElementById('discountModal');
const modalTitle = document.getElementById('modalTitle');

const previewOld = document.getElementById('previewOld');
const previewNew = document.getElementById('previewNew');

const tableSearch = document.getElementById('tableSearch');
const statusFilter = document.getElementById('statusFilter');

const discountToast = document.getElementById('discountToast');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function routeWithId(routeTemplate, id) {
    if (!routeTemplate) {
        throw new Error('رابط العملية غير موجود.');
    }

    return routeTemplate.replace(
        '__ID__',
        encodeURIComponent(id)
    );
}

function findProduct(productId) {
    return discountProducts.find(
        product => String(product.id) === String(productId)
    );
}

function findDiscount(discountId) {
    return discounts.find(
        discount => String(discount.id) === String(discountId)
    );
}

function formatPrice(value) {
    return Number(value).toLocaleString('en-US') + ' د.ع';
}

function getSelectedDiscountType() {
    return document.querySelector(
        'input[name="discountType"]:checked'
    )?.value;
}

/*
|--------------------------------------------------------------------------
| Product Search
|--------------------------------------------------------------------------
*/

if (productSearchInput && productSearchResults) {
    productSearchInput.addEventListener('input', function () {
        const search = this.value.trim().toLowerCase();

        if (!search) {
            productSearchResults.innerHTML = '';
            productSearchResults.classList.remove('show');
            return;
        }

        const results = discountProducts.filter(product => {
            const name = String(product.name ?? '').toLowerCase();
            const sku = String(product.sku ?? '').toLowerCase();

            return name.includes(search) || sku.includes(search);
        });

        productSearchResults.innerHTML = '';

        if (results.length === 0) {
            const emptyMessage = document.createElement('div');

            emptyMessage.className = 'no-product-results';
            emptyMessage.textContent = 'لا توجد منتجات مطابقة';

            productSearchResults.appendChild(emptyMessage);
        } else {
            results.forEach(product => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'product-search-result';

                const info = document.createElement('div');
                info.className = 'product-result-info';

                const name = document.createElement('span');
                name.className = 'product-result-name';
                name.textContent = product.name ?? '';

                const sku = document.createElement('span');
                sku.className = 'product-result-sku';
                sku.textContent = product.sku
                    ? 'SKU: ' + product.sku
                    : 'بدون SKU';

                const price = document.createElement('span');
                price.className = 'product-result-price';
                price.textContent = formatPrice(product.price);

                info.appendChild(name);
                info.appendChild(sku);

                button.appendChild(info);
                button.appendChild(price);

                button.addEventListener('click', function () {
                    selectDiscountProduct(product);
                });

                productSearchResults.appendChild(button);
            });
        }

        productSearchResults.classList.add('show');
    });
}

/*
|--------------------------------------------------------------------------
| Select / Clear Product
|--------------------------------------------------------------------------
*/

function selectDiscountProduct(product) {
    if (
        !selectedProduct ||
        !selectedProductName ||
        !selectedProductSku ||
        !selectedProductBox
    ) {
        return;
    }

    selectedProduct.value = product.id;
    selectedProductName.textContent = product.name ?? '';

    selectedProductSku.textContent = product.sku
        ? 'SKU: ' + product.sku
        : 'بدون SKU';

    selectedProductBox.style.display = 'flex';

    if (productSearchInput) {
        productSearchInput.value = '';
    }

    if (productSearchResults) {
        productSearchResults.innerHTML = '';
        productSearchResults.classList.remove('show');
    }

    updateDiscountPreview();
}

function clearSelectedProduct() {
    if (selectedProduct) {
        selectedProduct.value = '';
    }

    if (selectedProductName) {
        selectedProductName.textContent = '';
    }

    if (selectedProductSku) {
        selectedProductSku.textContent = '';
    }

    if (selectedProductBox) {
        selectedProductBox.style.display = 'none';
    }

    if (productSearchInput) {
        productSearchInput.value = '';
    }

    if (productSearchResults) {
        productSearchResults.innerHTML = '';
        productSearchResults.classList.remove('show');
    }

    updateDiscountPreview();
}

document.addEventListener('click', function (event) {
    const box = document.querySelector('.product-search-box');

    if (
        box &&
        !box.contains(event.target) &&
        productSearchResults
    ) {
        productSearchResults.classList.remove('show');
    }
});

/*
|--------------------------------------------------------------------------
| Modal
|--------------------------------------------------------------------------
*/

function openDiscountModal() {
    if (modalTitle) {
        modalTitle.textContent = 'إضافة خصم';
    }

    if (editingDiscountId) {
        editingDiscountId.value = '';
    }

    resetDiscountForm();

    if (discountModal) {
        discountModal.classList.add('show');
    }
}

function closeDiscountModal() {
    if (discountModal) {
        discountModal.classList.remove('show');
    }
}

function resetDiscountForm() {
    clearSelectedProduct();

    if (discountValue) {
        discountValue.value = '';
    }

    if (startDate) {
        startDate.value = '';
    }

    if (endDate) {
        endDate.value = '';
    }

    const percentageRadio = document.querySelector(
        'input[name="discountType"][value="percentage"]'
    );

    if (percentageRadio) {
        percentageRadio.checked = true;
    }

    if (previewOld) {
        previewOld.textContent = '-';
    }

    if (previewNew) {
        previewNew.textContent = '-';
    }

    if (saveDiscountButton) {
        saveDiscountButton.disabled = false;
        saveDiscountButton.textContent = 'حفظ الخصم';
    }
}

/*
|--------------------------------------------------------------------------
| Discount Preview
|--------------------------------------------------------------------------
*/

function updateDiscountPreview() {
    const productId = selectedProduct?.value;
    const product = findProduct(productId);

    const value = Number.parseInt(discountValue?.value, 10);
    const type = getSelectedDiscountType();

    if (!previewOld || !previewNew) {
        return;
    }

    if (!product) {
        previewOld.textContent = '-';
        previewNew.textContent = '-';
        return;
    }

    const price = Number(product.price);

    previewOld.textContent = formatPrice(price);

    if (!Number.isInteger(value) || value <= 0) {
        previewNew.textContent = formatPrice(price);
        return;
    }

    let newPrice;

    if (type === 'percentage') {
        newPrice = price - (price * value / 100);
    } else {
        newPrice = price - value;
    }

    previewNew.textContent = formatPrice(Math.round(Math.max(0, newPrice)));
}

/*
|--------------------------------------------------------------------------
| API Error Handling
|--------------------------------------------------------------------------
*/

async function getErrorMessage(response) {
    try {
        const data = await response.json();

        if (data.errors && typeof data.errors === 'object') {
            const firstError = Object.values(data.errors)[0];

            if (Array.isArray(firstError) && firstError.length > 0) {
                return firstError[0];
            }
        }

        if (data.message) {
            return data.message;
        }
    } catch (error) {
        // The response might not contain JSON.
    }

    return 'حدث خطأ غير متوقع. حاول مرة ثانية.';
}

/*
|--------------------------------------------------------------------------
| Request Headers
|--------------------------------------------------------------------------
*/

function getRequestHeaders() {
    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json'
    };

    if (csrfToken) {
        headers['X-CSRF-TOKEN'] = csrfToken;
    }

    return headers;
}

/*
|--------------------------------------------------------------------------
| Save / Create / Update Discount
|--------------------------------------------------------------------------
*/

async function saveDiscount() {
    const productId = selectedProduct?.value;
    const value = Number.parseInt(discountValue?.value, 10);
    const type = getSelectedDiscountType();

    const start = startDate?.value;
    const end = endDate?.value;

    if (!productId) {
        showToast('يرجى اختيار المنتج', true);
        return;
    }

    if (!Number.isInteger(value) || value < 1) {
        showToast('يرجى إدخال قيمة خصم صحيحة', true);
        return;
    }

    if (!start) {
        showToast('يرجى تحديد تاريخ البداية', true);
        return;
    }

    if (!end) {
        showToast('يرجى تحديد تاريخ النهاية', true);
        return;
    }

    if (end < start) {
        showToast('تاريخ النهاية يجب أن يكون بعد تاريخ البداية', true);
        return;
    }

    if (type === 'percentage' && value > 100) {
        showToast('نسبة الخصم لا يمكن أن تتجاوز 100%', true);
        return;
    }

    const product = findProduct(productId);

    if (
        type === 'fixed' &&
        product &&
        value >= Number(product.price)
    ) {
        showToast('قيمة الخصم يجب أن تكون أقل من سعر المنتج', true);
        return;
    }

    const editingId = editingDiscountId?.value;
    const isEditing = Boolean(editingId);

    const url = isEditing
        ? routeWithId(discountRoutes.update, editingId)
        : discountRoutes.store;

    const method = isEditing ? 'PUT' : 'POST';

    if (!url || !saveDiscountButton) {
        showToast('تعذر تجهيز طلب حفظ الخصم', true);
        return;
    }

    saveDiscountButton.disabled = true;
    saveDiscountButton.textContent = isEditing
        ? 'جاري التحديث...'
        : 'جاري الحفظ...';

    try {
        const response = await fetch(url, {
            method,
            headers: getRequestHeaders(),
            body: JSON.stringify({
                product_id: productId,
                type,
                value,
                start_date: start,
                end_date: end
            })
        });

        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        showToast(
            isEditing
                ? 'تم تعديل الخصم بنجاح'
                : 'تم إضافة الخصم بنجاح'
        );

        closeDiscountModal();

        window.setTimeout(() => {
            window.location.reload();
        }, 500);
    } catch (error) {
        showToast(error.message || 'تعذر حفظ الخصم', true);
    } finally {
        saveDiscountButton.disabled = false;

        saveDiscountButton.textContent = isEditing
            ? 'حفظ التعديل'
            : 'حفظ الخصم';
    }
}

/*
|--------------------------------------------------------------------------
| Edit Discount
|--------------------------------------------------------------------------
*/

function editDiscount(discountId) {
    const discount = findDiscount(discountId);

    if (!discount) {
        showToast('تعذر العثور على الخصم', true);
        return;
    }

    const product = findProduct(discount.product_id);

    if (!product) {
        showToast('تعذر العثور على المنتج', true);
        return;
    }

    if (modalTitle) {
        modalTitle.textContent = 'تعديل الخصم';
    }

    if (editingDiscountId) {
        editingDiscountId.value = discount.id;
    }

    selectDiscountProduct(product);

    const typeRadio = document.querySelector(
        `input[name="discountType"][value="${discount.type}"]`
    );

    if (typeRadio) {
        typeRadio.checked = true;
    }

    if (discountValue) {
        discountValue.value = discount.value;
    }

    if (startDate) {
        startDate.value = String(discount.starts_at ?? '').substring(0, 10);
    }

    if (endDate) {
        endDate.value = String(discount.ends_at ?? '').substring(0, 10);
    }

    if (saveDiscountButton) {
        saveDiscountButton.textContent = 'حفظ التعديل';
    }

    updateDiscountPreview();

    if (discountModal) {
        discountModal.classList.add('show');
    }
}

/*
|--------------------------------------------------------------------------
| Delete Discount
|--------------------------------------------------------------------------
*/

async function deleteDiscount(discountId) {
    const discount = findDiscount(discountId);

    if (!discount) {
        showToast('تعذر العثور على الخصم', true);
        return;
    }

    const product = findProduct(discount.product_id);
    const productName = product?.name || 'هذا المنتج';

    const confirmed = window.confirm(
        'هل أنت متأكد من حذف الخصم عن ' + productName + '؟'
    );

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(
            routeWithId(discountRoutes.destroy, discountId),
            {
                method: 'DELETE',
                headers: getRequestHeaders()
            }
        );

        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        const data = await response.json();

        showToast(data.message || 'تم حذف الخصم بنجاح');

        window.setTimeout(() => {
            window.location.reload();
        }, 500);
    } catch (error) {
        showToast(error.message || 'تعذر حذف الخصم', true);
    }
}

/*
|--------------------------------------------------------------------------
| Enable / Disable Discount
|--------------------------------------------------------------------------
*/

async function toggleDiscount(discountId) {
    const discount = findDiscount(discountId);

    if (!discount) {
        showToast('تعذر العثور على الخصم', true);
        return;
    }

    if (discount.status === 'expired') {
        showToast('الخصم منتهي. عدل تاريخ النهاية أولا.', true);
        return;
    }

    const action = discount.status === 'disabled'
        ? 'تشغيل'
        : 'إطفاء';

    const confirmed = window.confirm(
        'هل تريد ' + action + ' هذا الخصم؟'
    );

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(
            routeWithId(discountRoutes.toggle, discountId),
            {
                method: 'PATCH',
                headers: getRequestHeaders()
            }
        );

        if (!response.ok) {
            throw new Error(await getErrorMessage(response));
        }

        const data = await response.json();

        showToast(data.message || 'تم تغيير حالة الخصم');

        window.setTimeout(() => {
            window.location.reload();
        }, 500);
    } catch (error) {
        showToast(error.message || 'تعذر تغيير حالة الخصم', true);
    }
}

/*
|--------------------------------------------------------------------------
| Table Filters
|--------------------------------------------------------------------------
*/

function filterDiscounts() {
    if (!tableSearch || !statusFilter) {
        return;
    }

    const search = tableSearch.value.trim().toLowerCase();
    const status = statusFilter.value;

    const rows = document.querySelectorAll(
        '#discountTableBody tr[data-id]'
    );

    rows.forEach(row => {
        const product = (row.dataset.product || '').toLowerCase();
        const sku = (row.dataset.sku || '').toLowerCase();
        const rowStatus = row.dataset.status || '';

        const matchesSearch = (
            !search ||
            product.includes(search) ||
            sku.includes(search)
        );

        const matchesStatus = !status || rowStatus === status;

        row.style.display = matchesSearch && matchesStatus
            ? ''
            : 'none';
    });
}

function resetFilters() {
    if (tableSearch) {
        tableSearch.value = '';
    }

    if (statusFilter) {
        statusFilter.value = '';
    }

    filterDiscounts();
}

if (tableSearch) {
    tableSearch.addEventListener('input', filterDiscounts);
}

if (statusFilter) {
    statusFilter.addEventListener('change', filterDiscounts);
}

/*
|--------------------------------------------------------------------------
| Toast Notifications
|--------------------------------------------------------------------------
*/

let toastTimer;

function showToast(message, isError = false) {
    if (!discountToast) {
        window.alert(message);
        return;
    }

    discountToast.textContent = message;

    discountToast.classList.toggle('error', isError);
    discountToast.classList.add('show');

    window.clearTimeout(toastTimer);

    toastTimer = window.setTimeout(() => {
        discountToast.classList.remove('show');
    }, 3000);
}

/*
|--------------------------------------------------------------------------
| Modal Close Protection
|--------------------------------------------------------------------------
*/

if (discountModal) {
    discountModal.addEventListener('click', function (event) {
        if (event.target === this) {
            closeDiscountModal();
        }
    });
}

document.addEventListener('keydown', function (event) {
    if (
        event.key === 'Escape' &&
        discountModal?.classList.contains('show')
    ) {
        closeDiscountModal();
    }
});

/*
|--------------------------------------------------------------------------
| Preview Updates
|--------------------------------------------------------------------------
*/

if (discountValue) {
    discountValue.addEventListener('input', updateDiscountPreview);
}

document.querySelectorAll('input[name="discountType"]').forEach(input => {
    input.addEventListener('change', updateDiscountPreview);
});

/*
|--------------------------------------------------------------------------
| Expose Functions Used by Blade onclick Attributes
|--------------------------------------------------------------------------
| Required if the Blade HTML uses onclick="openDiscountModal()",
| onclick="saveDiscount()", editDiscount(id), deleteDiscount(id), etc.
*/

Object.assign(window, {
    openDiscountModal,
    closeDiscountModal,
    resetDiscountForm,
    clearSelectedProduct,
    selectDiscountProduct,
    updateDiscountPreview,
    saveDiscount,
    editDiscount,
    deleteDiscount,
    toggleDiscount,
    filterDiscounts,
    resetFilters,
    showToast
});
