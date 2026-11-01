  (() => {
        'use strict';

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

     const homeConfig = document.getElementById('home-config');

const userIsAuthenticated =
    homeConfig?.dataset.authenticated === '1';

const loadMoreUrls = {
    categories: homeConfig?.dataset.categoriesUrl,
    products: homeConfig?.dataset.productsUrl,
    featured: homeConfig?.dataset.productsUrl,
};

      

        let toastTimer;

        function showStoreToast(message, type = 'success') {
            const toast = document.getElementById('storeToast');
            const icon = document.getElementById('storeToastIcon');
            const text = document.getElementById('storeToastText');

            if (!toast || !icon || !text) return;

            clearTimeout(toastTimer);

            text.textContent = message;
            toast.classList.toggle('error', type === 'error');
            icon.textContent = type === 'error' ? '!' : '✓';
            toast.classList.add('show');

            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const serverStatus = document.getElementById('serverStatusMessage');
            const emailVerified = document.getElementById('emailVerifiedMessage');

            if (serverStatus?.dataset.message) {
                showStoreToast(serverStatus.dataset.message);
            } else if (emailVerified?.dataset.message) {
                showStoreToast(emailVerified.dataset.message);
            }
        });

        function createElement(tag, className, text = null) {
            const element = document.createElement(tag);

            if (className) {
                element.className = className;
            }

            if (text !== null && text !== undefined) {
                element.textContent = String(text);
            }

            return element;
        }

        function createCategoryCard(category) {
            const link = createElement('a', 'store-category-card');
            link.href = category.url;

            const icon = createElement(
                'div',
                'store-category-icon',
                category.icon || '📦'
            );

            const info = createElement('div', 'store-category-info');
            const title = createElement('h3', '', category.name);
            const count = createElement(
                'span',
                '',
                `${category.products_count} منتج`
            );

            const arrow = createElement(
                'span',
                'store-category-arrow',
                '←'
            );

            arrow.setAttribute('aria-hidden', 'true');
            info.append(title, count);
            link.append(icon, info, arrow);

            return link;
        }

        function createProductCard(product) {
            const card = createElement('article', 'store-product-card');

            const imageLink = createElement('a', 'store-product-link');
            imageLink.href = product.url;
            imageLink.setAttribute('aria-label', `عرض تفاصيل ${product.name}`);

            if (product.image_url) {
                const image = document.createElement('img');
                image.src = product.image_url;
                image.alt = product.name;
                image.loading = 'lazy';
                image.decoding = 'async';
                imageLink.append(image);
            } else {
                imageLink.append(
                    createElement(
                        'span',
                        'store-product-placeholder',
                        product.icon || '📦'
                    )
                );
            }

            if (product.discount) {
                imageLink.append(
                    createElement(
                        'span',
                        'store-product-discount',
                        product.discount
                    )
                );
            }

            const favorite = createElement(
                'button',
                `store-favorite-btn${product.is_favorite ? ' active' : ''}`,
                product.is_favorite ? '♥' : '♡'
            );

            favorite.type = 'button';
            favorite.dataset.productId = product.id;
            favorite.dataset.storeUrl = product.favorite_store_url;
            favorite.dataset.destroyUrl = product.favorite_destroy_url;
            favorite.dataset.loginUrl = product.login_url;
            favorite.setAttribute(
                'aria-label',
                product.is_favorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة'
            );

            const content = createElement('div', 'store-product-content');
            const category = createElement(
                'div',
                'store-product-category',
                product.category_name || 'بدون قسم'
            );

            const title = createElement('h3', 'store-product-title', product.name);
            const prices = createElement('div', 'store-product-prices');

            prices.append(
                createElement(
                    'span',
                    'store-price-current',
                    `${product.final_price} د.ع`
                )
            );

            if (product.old_price) {
                prices.append(
                    createElement(
                        'span',
                        'store-price-old',
                        `${product.old_price} د.ع`
                    )
                );
            }

            const cartButton = createElement(
                'button',
                'store-add-cart',
                product.cart_label
            );

            cartButton.type = 'button';
            cartButton.setAttribute('data-add-to-cart', '');
            cartButton.dataset.product = product.name;
            cartButton.dataset.productId = product.id;
            cartButton.dataset.quantity = product.can_add_to_cart ? '1' : '0';
            cartButton.disabled = !product.can_add_to_cart;

            content.append(category, title, prices, cartButton);
            card.append(imageLink, favorite, content);

            return card;
        }

        async function loadMore(button) {
            const type = button.dataset.loadMore;
            const targetId = button.dataset.target;
            const slider = document.getElementById(targetId);
            const errorBox = document.querySelector(
                `[data-load-error="${type}"]`
            );

            if (!slider || !loadMoreUrls[type] || button.disabled) return;

            if (errorBox) {
                errorBox.hidden = true;
                errorBox.textContent = '';
            }

            const page = Number.parseInt(
                slider.dataset.nextPage || '2',
                10
            );

            button.disabled = true;
            const originalText = button.textContent.trim();
            button.textContent = 'جارٍ التحميل...';

            try {
                const url = new URL(
                    loadMoreUrls[type],
                    window.location.origin
                );

                url.searchParams.set('page', String(page));

                if (type === 'featured') {
                    url.searchParams.set('type', 'featured');
                } else if (type === 'products') {
                    url.searchParams.set('type', 'all');
                }

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error('تعذر تحميل المزيد من العناصر.');
                }

                const data = await response.json();

                if (!Array.isArray(data.data)) {
                    throw new Error('استجابة الخادم غير صحيحة.');
                }

                data.data.forEach(item => {
                    slider.append(
                        type === 'categories'
                            ? createCategoryCard(item)
                            : createProductCard(item)
                    );
                });

                slider.dataset.nextPage = String(
                    data.next_page || page + 1
                );

                slider.dataset.hasMore = data.has_more ? '1' : '0';
                button.hidden = !data.has_more;

                if (data.data.length === 0 && data.has_more) {
                    throw new Error('لم يتم العثور على عناصر في هذه الصفحة.');
                }
            } catch (error) {
                if (errorBox) {
                    errorBox.textContent =
                        error.message || 'حدث خطأ أثناء التحميل.';
                    errorBox.hidden = false;
                } else {
                    showStoreToast(
                        error.message || 'حدث خطأ أثناء التحميل.',
                        'error'
                    );
                }
            } finally {
                button.disabled = false;

                if (!button.hidden) {
                    button.textContent = originalText;
                }
            }
        }

        document.querySelectorAll('[data-load-more]').forEach(button => {
            button.addEventListener('click', () => loadMore(button));
        });
document.addEventListener('click', async event => {
    const favoriteButton = event.target.closest(
        '.store-favorite-btn, .favorite-btn'
    );

    if (!favoriteButton) return;

    event.preventDefault();
    event.stopPropagation();

    const homeConfig = document.getElementById('home-config');

    const loginUrl =
        favoriteButton.dataset.loginUrl ||
        homeConfig?.dataset.loginUrl;

    if (!userIsAuthenticated) {
        window.location.href = loginUrl;
        return;
    }

    if (favoriteButton.classList.contains('loading')) return;

    const isFavorite = favoriteButton.classList.contains('active');

    const url = isFavorite
        ? favoriteButton.dataset.destroyUrl
        : favoriteButton.dataset.storeUrl;

    if (!url) {
        showStoreToast('تعذر تنفيذ عملية المفضلة.', 'error');
        return;
    }

    favoriteButton.classList.add('loading');

    try {
        const response = await fetch(url, {
            method: isFavorite ? 'DELETE' : 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken || '',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });

        if (response.status === 401) {
            window.location.href = loginUrl;
            return;
        }

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            showStoreToast(
                data.message || 'تعذر تنفيذ العملية. حاول مرة أخرى.',
                'error'
            );
            return;
        }

        if (data.favorited === true) {
            favoriteButton.classList.add('active');
            favoriteButton.textContent = '♥';
            favoriteButton.setAttribute(
                'aria-label',
                'إزالة من المفضلة'
            );
        } else {
            favoriteButton.classList.remove('active');
            favoriteButton.textContent = '♡';
            favoriteButton.setAttribute(
                'aria-label',
                'إضافة إلى المفضلة'
            );
        }

        if (
            typeof data.favorite_count !== 'undefined' &&
            typeof window.updateFavoriteCount === 'function'
        ) {
            window.updateFavoriteCount(data.favorite_count);
        }

        if (data.message) {
            showStoreToast(data.message);
        }
    } catch (error) {
        showStoreToast(
            'تعذر الاتصال بالخادم. حاول مرة أخرى.',
            'error'
        );
    } finally {
        favoriteButton.classList.remove('loading');
    }
});
        document.querySelectorAll('.store-slider-arrow').forEach(button => {
            button.addEventListener('click', () => {
                const slider = document.getElementById(
                    button.dataset.target
                );

                if (!slider) return;

                const amount = Math.min(
                    550,
                    Math.max(280, slider.clientWidth * .8)
                );

                slider.scrollBy({
                    left: button.dataset.direction === 'next'
                        ? -amount
                        : amount,
                    behavior: window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches ? 'auto' : 'smooth'
                });
            });
        });

        /*
         * سحب الشرائح بالماوس على الأجهزة المكتبية.
         * لا يتدخل هذا السلوك في الأزرار أو الروابط.
         */
        document.querySelectorAll('.store-slider').forEach(slider => {
            let isDown = false;
            let startX = 0;
            let scrollLeft = 0;
            let moved = false;

            slider.addEventListener('mousedown', event => {
                if (event.button !== 0 || event.target.closest('button, a')) {
                    return;
                }

                isDown = true;
                moved = false;
                slider.classList.add('dragging');
                startX = event.pageX;
                scrollLeft = slider.scrollLeft;
            });

            window.addEventListener('mouseup', () => {
                isDown = false;
                slider.classList.remove('dragging');
            });

            slider.addEventListener('mouseleave', () => {
                isDown = false;
                slider.classList.remove('dragging');
            });

            slider.addEventListener('mousemove', event => {
                if (!isDown) return;

                const distance = event.pageX - startX;

                if (Math.abs(distance) > 4) {
                    moved = true;
                }

                if (!moved) return;

                event.preventDefault();
                slider.scrollLeft = scrollLeft - distance;
            });
        });
    })();
