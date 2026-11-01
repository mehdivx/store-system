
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
    document.getElementById('productsConfig')?.dataset.storeUrl || '';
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

