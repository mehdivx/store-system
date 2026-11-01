
(() => {
    'use strict';

    function initializeCouponsPage() {
        const page = document.getElementById('couponPage');

        if (!page) {
            return;
        }

        const modal = document.getElementById('couponModal');
        const form = document.getElementById('couponForm');
        const methodInput = document.getElementById('couponMethod');
        const editingIdInput = document.getElementById('editingCouponId');
        const modalTitle = document.getElementById('couponModalTitle');
        const saveButton = document.getElementById('couponSaveBtn');

        const codeInput = document.getElementById('couponCode');
        const typeInput = document.getElementById('couponType');
        const valueInput = document.getElementById('couponValue');
        const minOrderInput = document.getElementById('couponMinOrder');
        const usageLimitInput = document.getElementById('couponUsageLimit');
        const customerLimitInput = document.getElementById('couponCustomerLimit');
        const startDateInput = document.getElementById('couponStartDate');
        const endDateInput = document.getElementById('couponEndDate');
        const toast = document.getElementById('couponToast');

        if (
            !modal ||
            !form ||
            !methodInput ||
            !editingIdInput ||
            !modalTitle ||
            !saveButton ||
            !codeInput ||
            !typeInput ||
            !valueInput ||
            !minOrderInput ||
            !usageLimitInput ||
            !customerLimitInput ||
            !startDateInput ||
            !endDateInput ||
            !toast
        ) {
            console.error('تعذر تهيئة صفحة أكواد الخصم: بعض العناصر غير موجودة.');
            return;
        }

        const storeUrl = form.action;
        const updateUrlTemplate = form.dataset.updateUrl;

        let toastTimer = null;

        function showToast(message, type = 'success') {
            toast.textContent = message;

            toast.classList.remove('show', 'error', 'success');
            toast.classList.add('show', type);

            window.clearTimeout(toastTimer);

            toastTimer = window.setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function removeProtectedHiddenInputs() {
            form.querySelectorAll(
                '[data-protected-coupon-field="true"]'
            ).forEach((input) => input.remove());
        }

        function clearDisabledFields() {
            removeProtectedHiddenInputs();

            codeInput.disabled = false;
            typeInput.disabled = false;
            valueInput.disabled = false;
            minOrderInput.disabled = false;
            usageLimitInput.disabled = false;
            customerLimitInput.disabled = false;
        }

        function resetForm() {
            form.reset();

            codeInput.value = '';
            typeInput.value = 'percentage';
            valueInput.value = '';
            minOrderInput.value = '0';
            usageLimitInput.value = '100';
            customerLimitInput.value = '1';
            startDateInput.value = '';
            endDateInput.value = '';

            clearDisabledFields();
            saveButton.disabled = false;
        }

        function openModal() {
            editingIdInput.value = '';
            methodInput.value = 'POST';
            form.action = storeUrl;

            modalTitle.textContent = 'إضافة كود خصم';
            saveButton.textContent = 'حفظ الكود';

            resetForm();

            modal.classList.add('show');

            window.setTimeout(() => {
                codeInput.focus();
            }, 100);
        }

        function closeModal() {
            modal.classList.remove('show');
        }

        function ensureHiddenProtectedValues(button) {
            removeProtectedHiddenInputs();

            const values = {
                code: button.dataset.code || '',
                type: button.dataset.type || 'percentage',
                value: button.dataset.value || '',
                minimum_order: button.dataset.minimumOrder || '0',
                usage_limit: button.dataset.usageLimit || '100',
                customer_usage_limit: button.dataset.customerLimit || '1',
            };

            Object.entries(values).forEach(([name, value]) => {
                const input = document.createElement('input');

                input.type = 'hidden';
                input.name = name;
                input.value = value;
                input.dataset.protectedCouponField = 'true';

                form.appendChild(input);
            });
        }

        function editCoupon(button) {
            const id = button.dataset.id;

            if (!id || !updateUrlTemplate) {
                showToast('تعذر تحديد رابط تعديل الكود.', 'error');
                return;
            }

            resetForm();

            editingIdInput.value = id;
            methodInput.value = 'PUT';

            form.action = updateUrlTemplate.replace(
                '__COUPON__',
                encodeURIComponent(id)
            );

            modalTitle.textContent = 'تعديل كود الخصم';
            saveButton.textContent = 'حفظ التعديلات';

            codeInput.value = button.dataset.code || '';
            typeInput.value = button.dataset.type || 'percentage';
            valueInput.value = button.dataset.value || '';
            minOrderInput.value = button.dataset.minimumOrder || '0';
            usageLimitInput.value = button.dataset.usageLimit || '100';
            customerLimitInput.value = button.dataset.customerLimit || '1';
            startDateInput.value = button.dataset.start || '';
            endDateInput.value = button.dataset.end || '';

            const used = Number(button.dataset.used || 0);

            if (used > 0) {
                codeInput.disabled = true;
                typeInput.disabled = true;
                valueInput.disabled = true;
                minOrderInput.disabled = true;
                usageLimitInput.disabled = true;
                customerLimitInput.disabled = true;

                ensureHiddenProtectedValues(button);
            }

            modal.classList.add('show');
        }

        window.openCouponModal = openModal;
        window.closeCouponModal = closeModal;
        window.editCoupon = editCoupon;

        window.confirmDeleteCoupon = function (formElement, code) {
            return window.confirm(
                `هل أنت متأكد من حذف الكود ${code}؟`
            );
        };

        window.confirmToggleCoupon = function (
            formElement,
            code,
            currentlyEnabled
        ) {
            const action = currentlyEnabled ? 'تعطيل' : 'تفعيل';

            return window.confirm(
                `هل تريد ${action} الكود ${code}؟`
            );
        };

        codeInput.addEventListener('input', function () {
            if (this.disabled) {
                return;
            }

            this.value = this.value
                .toUpperCase()
                .replace(/[^A-Z0-9_-]/g, '');
        });

        form.addEventListener('submit', function (event) {
            if (saveButton.disabled) {
                event.preventDefault();
                return;
            }

            saveButton.disabled = true;

            saveButton.textContent =
                methodInput.value === 'PUT'
                    ? 'جاري التعديل...'
                    : 'جاري الإنشاء...';
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                modal.classList.contains('show')
            ) {
                closeModal();
            }
        });

        const serverMessage = page.dataset.successMessage;

        if (serverMessage) {
            showToast(serverMessage, 'success');
        }

        const hasServerErrors = page.dataset.hasErrors === '1';
        const oldEditingId = page.dataset.oldEditingId || '';

        if (hasServerErrors) {
            saveButton.disabled = false;

            if (oldEditingId && updateUrlTemplate) {
                editingIdInput.value = oldEditingId;
                methodInput.value = 'PUT';

                form.action = updateUrlTemplate.replace(
                    '__COUPON__',
                    encodeURIComponent(oldEditingId)
                );

                modalTitle.textContent = 'تعديل كود الخصم';
                saveButton.textContent = 'حفظ التعديلات';
            } else {
                editingIdInput.value = '';
                methodInput.value = 'POST';
                form.action = storeUrl;

                modalTitle.textContent = 'إضافة كود خصم';
                saveButton.textContent = 'حفظ الكود';
            }

            modal.classList.add('show');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeCouponsPage);
    } else {
        initializeCouponsPage();
    }
})();
