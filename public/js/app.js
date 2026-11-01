'use strict';

document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;

    // إعدادات يولّدها Laravel داخل خصائص body.
    const cartStoreUrl = body.dataset.cartStoreUrl;
    const loginUrl = body.dataset.loginUrl;
    const verificationUrl = body.dataset.verificationUrl;

    const isAuthenticated = body.dataset.authenticated === 'true';
    const isEmailVerified = body.dataset.emailVerified === 'true';

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    /*
    |--------------------------------------------------------------------------
    | Mobile navigation
    |--------------------------------------------------------------------------
    */

    const menuBtn = document.getElementById('menuBtn');
    const navLinks = document.getElementById('navLinks');

    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = navLinks.classList.toggle('active');

            menuBtn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('active');
                menuBtn.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', function (event) {
            if (
                !navLinks.contains(event.target) &&
                !menuBtn.contains(event.target)
            ) {
                navLinks.classList.remove('active');
                menuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | User account dropdown
    |--------------------------------------------------------------------------
    */

    const userMenuButton = document.getElementById('userMenuButton');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    function closeUserMenu() {
        if (!userMenuDropdown || !userMenuButton) {
            return;
        }

        userMenuDropdown.classList.remove('active');
        userMenuButton.setAttribute('aria-expanded', 'false');
    }

    if (userMenuButton && userMenuDropdown) {
        userMenuButton.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = userMenuDropdown.classList.toggle('active');

            userMenuButton.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        userMenuDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', closeUserMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeUserMenu();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Cart and favorite counters
    |--------------------------------------------------------------------------
    */

    function updateCartCount(count) {
        document.querySelectorAll('[data-cart-count]').forEach(function (badge) {
            badge.textContent = String(count);
        });
    }

    function updateFavoriteCount(count) {
        document.querySelectorAll('[data-favorite-count]').forEach(function (badge) {
            badge.textContent = String(count);
        });
    }

    // حتى تتمكن ملفات الصفحات الأخرى من تحديث الأعداد عند الحاجة.
    window.updateCartCount = updateCartCount;
    window.updateFavoriteCount = updateFavoriteCount;

    /*
    |--------------------------------------------------------------------------
    | Small toast for cart actions
    |--------------------------------------------------------------------------
    */

    let cartToastTimer = null;

    function showCartToast(message, isError = false) {
        let toast = document.getElementById('globalCartToast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'globalCartToast';

            Object.assign(toast.style, {
                position: 'fixed',
                bottom: '24px',
                right: '24px',
                maxWidth: 'calc(100vw - 48px)',
                padding: '14px 20px',
                borderRadius: '12px',
                color: '#fff',
                fontSize: '14px',
                lineHeight: '1.7',
                boxShadow: '0 8px 25px rgba(0,0,0,.18)',
                opacity: '0',
                visibility: 'hidden',
                transform: 'translateY(12px)',
                transition: 'opacity .25s ease, transform .25s ease',
                zIndex: '99999'
            });

            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.style.background = isError ? '#b91c1c' : '#111827';
        toast.style.opacity = '1';
        toast.style.visibility = 'visible';
        toast.style.transform = 'translateY(0)';

        if (cartToastTimer) {
            clearTimeout(cartToastTimer);
        }

        cartToastTimer = setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.visibility = 'hidden';
            toast.style.transform = 'translateY(12px)';
        }, 3000);
    }

    /*
    |--------------------------------------------------------------------------
    | Add product to cart
    |--------------------------------------------------------------------------
    |
    | الأزرار التي تريد استخدام هذا السلوك معها تحتاج:
    | data-add-to-cart
    | data-product-id="معرّف المنتج"
    | data-quantity="1" (اختياري)
    |
    */

    document.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-add-to-cart]');

        if (!button) {
            return;
        }

        event.preventDefault();

        if (
            button.disabled ||
            button.dataset.loading === 'true'
        ) {
            return;
        }

        if (!isAuthenticated) {
            window.location.href = loginUrl;
            return;
        }

        if (!isEmailVerified) {
            window.location.href = verificationUrl;
            return;
        }

        const productId = button.dataset.productId;
        const quantity = Number.parseInt(
            button.dataset.quantity || '1',
            10
        );

        if (!productId) {
            showCartToast('تعذر تحديد المنتج.', true);
            return;
        }

        if (!Number.isInteger(quantity) || quantity < 1) {
            showCartToast('الكمية غير صحيحة.', true);
            return;
        }

        if (!cartStoreUrl) {
            showCartToast('رابط إضافة المنتج إلى السلة غير مضبوط.', true);
            return;
        }

        const originalText = button.textContent;

        button.dataset.loading = 'true';
        button.disabled = true;
        button.textContent = 'جاري الإضافة...';

        try {
            const response = await fetch(cartStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            });

            if (response.status === 401) {
                window.location.href = loginUrl;
                return;
            }

            if (response.status === 419) {
                showCartToast(
                    'انتهت الجلسة. حدّث الصفحة وحاول مرة أخرى.',
                    true
                );
                return;
            }

            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error(
                    'استجابة الخادم غير متوقعة. تحقق من مسار السلة.'
                );
            }

            const data = await response.json();

            if (!response.ok) {
                let message =
                    data.message || 'تعذر إضافة المنتج إلى السلة.';

                if (data.errors && typeof data.errors === 'object') {
                    const firstError = Object.values(data.errors)[0];

                    if (Array.isArray(firstError) && firstError.length > 0) {
                        message = firstError[0];
                    }
                }

                throw new Error(message);
            }

            if (typeof data.cart_count !== 'undefined') {
                updateCartCount(data.cart_count);
            }

            showCartToast(data.message || 'تمت إضافة المنتج إلى السلة.');
        } catch (error) {
            showCartToast(
                error.message || 'حدث خطأ أثناء إضافة المنتج.',
                true
            );
        } finally {
            button.dataset.loading = 'false';
            button.disabled = false;
            button.textContent = originalText;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Flash notification dismissal
    |--------------------------------------------------------------------------
    */

    const flashNotifications = document.getElementById('flashNotifications');

    if (flashNotifications) {
        flashNotifications.querySelectorAll('.flash-toast').forEach(function (toast) {
            let removed = false;
            let dismissTimer;

            function dismissToast() {
                if (removed) {
                    return;
                }

                removed = true;
                clearTimeout(dismissTimer);

                toast.classList.add('is-leaving');

                setTimeout(function () {
                    toast.remove();

                    if (
                        flashNotifications.isConnected &&
                        !flashNotifications.querySelector('.flash-toast')
                    ) {
                        flashNotifications.remove();
                    }
                }, 260);
            }

            const closeButton = toast.querySelector('.flash-toast__close');

            if (closeButton) {
                closeButton.addEventListener('click', dismissToast);
            }

            dismissTimer = setTimeout(dismissToast, 5000);
        });
    }
});