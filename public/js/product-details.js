
document.addEventListener('DOMContentLoaded', function () {
    const productDetails = document.querySelector('.product-details');

    if (!productDetails) return;

    const favoriteBtn = document.getElementById('favoriteBtn');
    const quantityInput = document.getElementById('quantityInput');
    const decreaseQuantity = document.getElementById('decreaseQuantity');
    const increaseQuantity = document.getElementById('increaseQuantity');

    const isAuthenticated =
        productDetails.dataset.authenticated === 'true';

    const isEmailVerified =
        productDetails.dataset.emailVerified === 'true';

    const loginUrl = productDetails.dataset.loginUrl;
    const verificationUrl = productDetails.dataset.verificationUrl;

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const stock = Math.max(
        0,
        parseInt(productDetails.dataset.stock || '0', 10) || 0
    );

    const storeAcceptingOrders =
        productDetails.dataset.storeAcceptingOrders === 'true';

    /* TOAST */
    function showProductToast(message, type = 'success') {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type);
            return;
        }

        let toast = document.getElementById('productPageToast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'productPageToast';

            Object.assign(toast.style, {
                position: 'fixed',
                bottom: '25px',
                right: '25px',
                padding: '14px 20px',
                borderRadius: '12px',
                background: '#111',
                color: '#fff',
                fontSize: '14px',
                zIndex: '99999',
                opacity: '0',
                visibility: 'hidden',
                transform: 'translateY(15px)',
                transition: '.25s'
            });

            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.style.background = type === 'error' ? '#b91c1c' : '#111';
        toast.style.opacity = '1';
        toast.style.visibility = 'visible';
        toast.style.transform = 'translateY(0)';

        clearTimeout(toast._hideTimer);

        toast._hideTimer = setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.visibility = 'hidden';
            toast.style.transform = 'translateY(15px)';
        }, 2500);
    }

    /* QUANTITY */
    function updateQuantityButtons() {
        if (!quantityInput) return;

        const quantity = parseInt(quantityInput.value || '1', 10);

        if (decreaseQuantity) {
            decreaseQuantity.disabled = stock < 1 || quantity <= 1;
        }

        if (increaseQuantity) {
            increaseQuantity.disabled = stock < 1 || quantity >= stock;
        }
    }

    function normalizeQuantity() {
        if (!quantityInput) return;

        if (stock < 1) {
            quantityInput.value = 1;
            updateQuantityButtons();
            return;
        }

        let quantity = parseInt(quantityInput.value || '1', 10);

        if (!Number.isInteger(quantity) || quantity < 1) {
            quantity = 1;
        }

        quantity = Math.min(quantity, stock);
        quantityInput.value = quantity;

        updateQuantityButtons();
    }

    if (decreaseQuantity) {
        decreaseQuantity.addEventListener('click', function () {
            if (!quantityInput || stock < 1) return;

            let quantity = parseInt(quantityInput.value || '1', 10);

            if (quantity > 1) {
                quantityInput.value = quantity - 1;
            }

            updateQuantityButtons();
        });
    }

    if (increaseQuantity) {
        increaseQuantity.addEventListener('click', function () {
            if (!quantityInput || stock < 1) return;

            let quantity = parseInt(quantityInput.value || '1', 10);

            if (quantity < stock) {
                quantityInput.value = quantity + 1;
            }

            updateQuantityButtons();
        });
    }

    if (quantityInput) {
        quantityInput.addEventListener('input', normalizeQuantity);
        quantityInput.addEventListener('change', normalizeQuantity);
    }

    normalizeQuantity();

    /* SYNC MAIN PRODUCT QUANTITY WITH CART */
    const addToCartButton =
        productDetails.querySelector('[data-add-to-cart]');

    if (addToCartButton && quantityInput) {
        addToCartButton.addEventListener('click', function () {
            normalizeQuantity();

            if (stock < 1 || !storeAcceptingOrders) {
                return;
            }

            const quantity = parseInt(quantityInput.value || '1', 10);

            addToCartButton.dataset.quantity = Math.min(
                Math.max(quantity, 1),
                stock
            );
        });
    }

    /*
     * FAVORITE
     * Cart and favorite actions are separate.
     */
    if (favoriteBtn) {
        favoriteBtn.addEventListener('click', async function () {
            if (favoriteBtn.disabled) return;

            if (!isAuthenticated) {
                window.location.href = loginUrl;
                return;
            }

            if (!isEmailVerified) {
                window.location.href = verificationUrl;
                return;
            }

            const isCurrentlyFavorite =
                favoriteBtn.classList.contains('active');

            const url = isCurrentlyFavorite
                ? favoriteBtn.dataset.destroyUrl
                : favoriteBtn.dataset.storeUrl;

            if (!url) {
                showProductToast(
                    'تعذر تنفيذ العملية حالياً.',
                    'error'
                );
                return;
            }

            if (!csrfToken) {
                showProductToast(
                    'تعذر التحقق من الجلسة. أعد تحميل الصفحة.',
                    'error'
                );
                return;
            }

            favoriteBtn.disabled = true;

            try {
                const response = await fetch(url, {
                    method: isCurrentlyFavorite ? 'DELETE' : 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.status === 401) {
                    window.location.href = loginUrl;
                    return;
                }

                if (response.status === 419) {
                    showProductToast(
                        'انتهت الجلسة، أعد تحميل الصفحة وحاول مرة أخرى.',
                        'error'
                    );
                    return;
                }

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'تعذر تنفيذ العملية حالياً.'
                    );
                }

                if (data.favorited) {
                    favoriteBtn.classList.add('active');
                    favoriteBtn.textContent = '♥';
                    favoriteBtn.setAttribute(
                        'aria-label',
                        'إزالة من المفضلة'
                    );
                } else {
                    favoriteBtn.classList.remove('active');
                    favoriteBtn.textContent = '♡';
                    favoriteBtn.setAttribute(
                        'aria-label',
                        'إضافة للمفضلة'
                    );
                }

                if (
                    typeof data.favorite_count !== 'undefined'
                    && typeof window.updateFavoriteCount === 'function'
                ) {
                    window.updateFavoriteCount(data.favorite_count);
                }

                showProductToast(
                    data.message || (
                        data.favorited
                            ? 'تمت إضافة المنتج إلى المفضلة'
                            : 'تمت إزالة المنتج من المفضلة'
                    )
                );

            } catch (error) {
                showProductToast(
                    error.message || 'تعذر تنفيذ العملية حالياً.',
                    'error'
                );
            } finally {
                favoriteBtn.disabled = false;
            }
        });
    }
});
