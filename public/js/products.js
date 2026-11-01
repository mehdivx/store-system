
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('productsFilterForm');
    const filterBody = document.getElementById('productsFilterBody');
    const mobileFilterBtn = document.getElementById('mobileFilterBtn');
    const mobileFilterLabel = document.getElementById('mobileFilterLabel');

    const searchInput = document.getElementById('productSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const sortProducts = document.getElementById('sortProducts');

    // Configuration supplied by the Laravel Blade view.
    const pageConfig = document.getElementById('productsPageConfig');

    const isAuthenticated =
        pageConfig?.dataset.authenticated === '1';

    const isEmailVerified =
        pageConfig?.dataset.emailVerified === '1';

    const loginUrl =
        pageConfig?.dataset.loginUrl || '/login';

    const verificationUrl =
        pageConfig?.dataset.verificationUrl || '/email/verify';

    const csrfToken =
        pageConfig?.dataset.csrfToken || '';

    const toast = document.getElementById('productsToast');
    const toastIcon = document.getElementById('productsToastIcon');
    const toastTitle = document.getElementById('productsToastTitle');
    const toastMessage = document.getElementById('productsToastMessage');

    let toastTimer = null;
    let searchTimer = null;

    function showProductsToast(message, type = 'success', title = null) {
        if (!toast) return;

        clearTimeout(toastTimer);

        toast.classList.toggle('error', type === 'error');

        if (toastIcon) {
            toastIcon.textContent = type === 'error' ? '!' : '✓';
        }

        if (toastTitle) {
            toastTitle.textContent =
                title || (type === 'error' ? 'تعذر تنفيذ العملية' : 'تمت العملية');
        }

        if (toastMessage) {
            toastMessage.textContent = message;
        }

        toast.classList.add('show');

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3200);
    }

    function submitFilters() {
        if (!filterForm) return;

        const pageInput = filterForm.querySelector('input[name="page"]');

        if (pageInput) {
            pageInput.remove();
        }

        filterForm.requestSubmit();
    }

    // Mobile filters toggle.
    function updateFilterToggle(expanded) {
        if (!filterBody || !mobileFilterBtn) return;

        filterBody.classList.toggle('is-collapsed', !expanded);

        mobileFilterBtn.setAttribute(
            'aria-expanded',
            String(expanded)
        );

        if (mobileFilterLabel) {
            mobileFilterLabel.textContent = expanded ? 'إخفاء' : 'إظهار';
        }
    }

    function syncFilterLayout() {
        if (window.matchMedia('(min-width: 761px)').matches) {
            updateFilterToggle(true);
        } else {
            updateFilterToggle(false);
        }
    }

    mobileFilterBtn?.addEventListener('click', function () {
        const expanded =
            mobileFilterBtn.getAttribute('aria-expanded') === 'true';

        updateFilterToggle(!expanded);
    });

    syncFilterLayout();

    window.addEventListener('resize', syncFilterLayout);

    // Automatic category and sorting filters.
    categoryFilter?.addEventListener('change', submitFilters);
    sortProducts?.addEventListener('change', submitFilters);

    // Search debounce.
    if (searchInput && filterForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                submitFilters();
            }, 700);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                clearTimeout(searchTimer);

                submitFilters();
            }
        });
    }

    // Clear search.
    document.getElementById('searchClear')?.addEventListener('click', function () {
        if (!searchInput) return;

        clearTimeout(searchTimer);

        searchInput.value = '';

        submitFilters();
    });

    // Navigate to product details.
    document.addEventListener('click', function (event) {
        const image = event.target.closest('.product-image');

        if (!image || event.target.closest('.product-favorite')) {
            return;
        }

        const detailsUrl = image.dataset.detailsUrl;

        if (detailsUrl) {
            window.location.href = detailsUrl;
        }
    });

    // Keyboard navigation for product details.
    document.addEventListener('keydown', function (event) {
        const image = event.target.closest('.product-image');

        if (!image || event.target.closest('.product-favorite')) {
            return;
        }

        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }

        event.preventDefault();

        const detailsUrl = image.dataset.detailsUrl;

        if (detailsUrl) {
            window.location.href = detailsUrl;
        }
    });

    // Favorites.
    const favoriteRequests = new Set();

    document.addEventListener('click', async function (event) {
        const button = event.target.closest('.product-favorite');

        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        if (!isAuthenticated) {
            window.location.href = loginUrl;
            return;
        }

        if (!isEmailVerified) {
            window.location.href = verificationUrl;
            return;
        }

        const productId = button.dataset.productId;

        if (!productId || favoriteRequests.has(productId)) {
            return;
        }

        const wasFavorite = button.classList.contains('active');

        const url = wasFavorite
            ? button.dataset.destroyUrl
            : button.dataset.storeUrl;

        if (!url) {
            showProductsToast('تعذر تنفيذ العملية حالياً', 'error');
            return;
        }

        favoriteRequests.add(productId);

        const matchingButtons = Array.from(
            document.querySelectorAll('.product-favorite')
        ).filter(function (item) {
            return item.dataset.productId === productId;
        });

        matchingButtons.forEach(function (item) {
            item.disabled = true;
        });

        try {
            const response = await fetch(url, {
                method: wasFavorite ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.status === 401 || response.status === 419) {
                window.location.href = loginUrl;
                return;
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'تعذر تنفيذ العملية'
                );
            }

            matchingButtons.forEach(function (item) {
                item.classList.toggle(
                    'active',
                    Boolean(data.favorited)
                );

                item.textContent = data.favorited ? '♥' : '♡';

                item.setAttribute(
                    'aria-label',
                    data.favorited
                        ? 'إزالة المنتج من المفضلة'
                        : 'إضافة المنتج إلى المفضلة'
                );
            });

            if (
                typeof data.favorite_count !== 'undefined' &&
                typeof window.updateFavoriteCount === 'function'
            ) {
                window.updateFavoriteCount(data.favorite_count);
            }

            showProductsToast(
                data.message ||
                    (
                        data.favorited
                            ? 'تمت إضافة المنتج إلى المفضلة'
                            : 'تمت إزالة المنتج من المفضلة'
                    )
            );
        } catch (error) {
            showProductsToast(
                error.message || 'تعذر تنفيذ العملية حالياً',
                'error'
            );
        } finally {
            favoriteRequests.delete(productId);

            matchingButtons.forEach(function (item) {
                item.disabled = false;
            });
        }
    });

    // Infinite scroll.
    const grid = document.getElementById('productsGrid');
    const loadMore = document.getElementById('productsLoadMore');
    const loadStatus = document.getElementById('productsLoadStatus');
    const spinner = document.getElementById('productsLoadSpinner');
    const loadButton = document.getElementById('productsLoadButton');
    const pagination = document.getElementById('productsPagination');
    const resultText = document.getElementById('productsResultText');

    let loading = false;
    let observer = null;

    let finished = !loadMore || !loadMore.dataset.nextUrl;

    if (grid && loadMore && !finished) {
        if (pagination) {
            pagination.hidden = true;
        }

        function finishLoading() {
            finished = true;

            loadMore.dataset.nextUrl = '';

            if (loadStatus) {
                loadStatus.textContent = 'وصلت إلى نهاية المنتجات';
            }

            if (loadButton) {
                loadButton.hidden = true;
            }

            if (observer) {
                observer.disconnect();
            }
        }

        async function loadNextPage() {
            if (loading || finished) return;

            const nextUrl = loadMore.dataset.nextUrl;

            if (!nextUrl) {
                finishLoading();
                return;
            }

            loading = true;

            if (spinner) {
                spinner.hidden = false;
            }

            if (loadButton) {
                loadButton.disabled = true;
            }

            if (loadStatus) {
                loadStatus.textContent = 'جارٍ تحميل المنتجات...';
            }

            try {
                const response = await fetch(nextUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (!response.ok) {
                    throw new Error('تعذر تحميل المنتجات');
                }

                const html = await response.text();

                const parsed = new DOMParser().parseFromString(
                    html,
                    'text/html'
                );

                const newCards = parsed.querySelectorAll(
                    '#productsGrid > .product-card'
                );

                const nextContainer = parsed.querySelector(
                    '#productsLoadMore'
                );

                const nextUrlFromResponse =
                    nextContainer?.dataset.nextUrl || '';

                if (!newCards.length) {
                    finishLoading();
                    return;
                }

                const existingIds = new Set(
                    Array.from(
                        grid.querySelectorAll('.product-card')
                    ).map(function (card) {
                        return card.dataset.productId;
                    })
                );

                let appended = 0;

                newCards.forEach(function (card) {
                    const id = card.dataset.productId;

                    if (!id || existingIds.has(id)) {
                        return;
                    }

                    grid.appendChild(
                        document.importNode(card, true)
                    );

                    existingIds.add(id);
                    appended++;
                });

                const loaded =
                    Number(loadMore.dataset.loaded || 0) + appended;

                const total =
                    Number(loadMore.dataset.total || 0);

                loadMore.dataset.loaded = String(loaded);

                if (resultText) {
                    const visible = Math.min(loaded, total);

                    resultText.innerHTML =
                        'عرض <strong>1–' +
                        visible +
                        '</strong> من أصل <strong>' +
                        total +
                        '</strong> منتج';
                }

                if (
                    !nextUrlFromResponse ||
                    nextUrlFromResponse === nextUrl
                ) {
                    finishLoading();
                } else {
                    loadMore.dataset.nextUrl = nextUrlFromResponse;

                    if (loadStatus) {
                        loadStatus.textContent =
                            'انزل للأسفل لعرض المزيد من المنتجات';
                    }
                }
            } catch (error) {
                if (loadStatus) {
                    loadStatus.textContent =
                        'تعذر التحميل. اضغط «تحميل المزيد» للمحاولة مرة أخرى.';
                }

                showProductsToast(
                    error.message || 'تعذر تحميل المنتجات',
                    'error'
                );
            } finally {
                loading = false;

                if (spinner) {
                    spinner.hidden = true;
                }

                if (loadButton && !finished) {
                    loadButton.disabled = false;
                }
            }
        }

        loadButton?.addEventListener('click', loadNextPage);

        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(
                function (entries) {
                    if (entries.some(function (entry) {
                        return entry.isIntersecting;
                    })) {
                        loadNextPage();
                    }
                },
                {
                    rootMargin: '350px 0px'
                }
            );

            observer.observe(loadMore);
        }
    }

    // Close notification toast.
    document.getElementById('productsToastClose')?.addEventListener(
        'click',
        function () {
            clearTimeout(toastTimer);

            toast?.classList.remove('show');
        }
    );
});
