document.addEventListener('DOMContentLoaded', function () {
    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    const cartConfig = document.getElementById('cart-config');

    const csrf = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    /*
    |--------------------------------------------------------------------------
    | Request Helper
    |--------------------------------------------------------------------------
    */

    async function sendRequest(url, method, body = null) {
        const options = {
            method,
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);

        let data = {};

        try {
            data = await response.json();
        } catch {
            data = {};
        }

        if (!response.ok) {
            throw new Error(
                data.message ||
                data.errors?.quantity?.[0] ||
                'حدث خطأ أثناء تنفيذ العملية.'
            );
        }

        return data;
    }

    /*
    |--------------------------------------------------------------------------
    | Prevent Duplicate Requests
    |--------------------------------------------------------------------------
    */

    async function handleButtonRequest(button, callback) {
        if (button.disabled) {
            return;
        }

        button.disabled = true;

        try {
            await callback();
        } catch (error) {
            alert(error.message || 'حدث خطأ أثناء تنفيذ العملية.');
            button.disabled = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Quantity Increase
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.increase').forEach(function (button) {
        button.addEventListener('click', function () {
            handleButtonRequest(button, async function () {
                const item = button.closest('.cart-item');

                if (!item) {
                    throw new Error('تعذر العثور على المنتج في السلة.');
                }

                const quantityElement = item.querySelector('.quantity');

                if (!quantityElement) {
                    throw new Error('تعذر قراءة كمية المنتج.');
                }

                const current = Number(quantityElement.textContent.trim());
                const stock = Number(item.dataset.stock);

                if (stock > 0 && current >= stock) {
                    throw new Error('الكمية المطلوبة غير متوفرة بهذا العدد.');
                }

                await sendRequest(
                    item.dataset.updateUrl,
                    'PATCH',
                    { quantity: current + 1 }
                );

                window.location.reload();
            });
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Quantity Decrease
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.decrease').forEach(function (button) {
        button.addEventListener('click', function () {
            handleButtonRequest(button, async function () {
                const item = button.closest('.cart-item');

                if (!item) {
                    throw new Error('تعذر العثور على المنتج في السلة.');
                }

                const quantityElement = item.querySelector('.quantity');

                if (!quantityElement) {
                    throw new Error('تعذر قراءة كمية المنتج.');
                }

                const current = Number(quantityElement.textContent.trim());

                if (current <= 1) {
                    return;
                }

                await sendRequest(
                    item.dataset.updateUrl,
                    'PATCH',
                    { quantity: current - 1 }
                );

                window.location.reload();
            });
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Delete Item
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.delete-item').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            handleButtonRequest(button, async function () {
                const item = button.closest('.cart-item');

                if (!item) {
                    throw new Error('تعذر العثور على المنتج في السلة.');
                }

                const destroyUrl = item.dataset.destroyUrl;

                if (!destroyUrl) {
                    throw new Error('تعذر تحديد رابط حذف المنتج.');
                }

                await sendRequest(destroyUrl, 'DELETE');

                window.location.reload();
            });
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Clear Cart
    |--------------------------------------------------------------------------
    */

    const clearButton = document.getElementById('clear-cart');

    if (clearButton) {
        clearButton.addEventListener('click', function (event) {
            event.preventDefault();

            if (clearButton.disabled) {
                return;
            }

            const confirmed = confirm(
                'متأكد تريد تحذف كل المنتجات من السلة؟'
            );

            if (!confirmed) {
                return;
            }

            handleButtonRequest(clearButton, async function () {
                await sendRequest('/cart', 'DELETE');

                window.location.reload();
            });
        });
    }
});
