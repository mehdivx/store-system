(() => {
    'use strict';

    const ordersFilters = document.getElementById('ordersFilters');
    const ordersSearch = document.getElementById('ordersSearch');
    const ordersStatusFilter = document.getElementById('ordersStatusFilter');
    const ordersDateFilter = document.getElementById('ordersDateFilter');
    const ordersReset = document.getElementById('ordersReset');
    const ordersTableCard = document.getElementById('ordersTableCard');
    const ordersTableWrapper = document.getElementById('ordersTableWrapper');
    const ordersPagination = document.getElementById('ordersPagination');
    const ordersCount = document.getElementById('ordersCount');

    const statTotal = document.getElementById('statTotal');
    const statProcessing = document.getElementById('statProcessing');
    const statShipping = document.getElementById('statShipping');
    const statDelivered = document.getElementById('statDelivered');

    const orderModal = document.getElementById('orderModal');
    const orderModalBody = document.getElementById('orderModalBody');
    const modalOrderNumber = document.getElementById('modalOrderNumber');
    const orderToast = document.getElementById('orderToast');

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') ?? '';

    let searchTimer = null;
    let currentOrder = null;
    let currentPage = 1;
    let activeRequest = null;
    let modalRequest = null;
    let modalRequestId = 0;
    let toastTimer = null;

    const statusLabels = {
        pending: 'جديد',
        processing: 'قيد المعالجة',
        shipping: 'قيد الشحن',
        delivered: 'تم التوصيل',
        cancelled: 'ملغي'
    };

    /* =====================================================
       Helpers
    ===================================================== */

    function formatMoney(value) {
        const amount = Number(value);

        return new Intl.NumberFormat('en-US', {
            maximumFractionDigits: 2
        }).format(Number.isFinite(amount) ? amount : 0) + ' د.ع';
    }

    function formatNumber(value) {
        const number = Number(value);

        return new Intl.NumberFormat('en-US', {
            maximumFractionDigits: 2
        }).format(Number.isFinite(number) ? number : 0);
    }

    function escapeHtml(value) {
        if (value === null || value === undefined || value === '') {
            return '—';
        }

        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function showToast(message) {
        if (!orderToast) return;

        orderToast.textContent = message;
        orderToast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {
            orderToast.classList.remove('show');
        }, 2800);
    }

    function buildOrdersUrl(page = 1) {
        const url = new URL(ordersFilters.action, window.location.origin);
        const search = ordersSearch.value.trim();

        if (search) {
            url.searchParams.set('search', search);
        }

        if (ordersStatusFilter.value) {
            url.searchParams.set('status', ordersStatusFilter.value);
        }

        if (ordersDateFilter.value) {
            url.searchParams.set('date', ordersDateFilter.value);
        }

        if (page > 1) {
            url.searchParams.set('page', page);
        }

        return url;
    }

    function updateBrowserUrl(page = 1) {
        window.history.replaceState(
            {},
            '',
            buildOrdersUrl(page).toString()
        );
    }

    function setOrdersLoading(loading) {
        if (ordersTableCard) {
            ordersTableCard.classList.toggle('orders-loading', loading);
        }
    }

    /* =====================================================
       Statistics
    ===================================================== */

    function renderStats(stats = {}) {
        if (statTotal) {
            statTotal.textContent = formatNumber(stats.total || 0);
        }

        if (statProcessing) {
            statProcessing.textContent = formatNumber(stats.processing || 0);
        }

        if (statShipping) {
            statShipping.textContent = formatNumber(stats.shipping || 0);
        }

        if (statDelivered) {
            statDelivered.textContent = formatNumber(stats.delivered || 0);
        }
    }

    /* =====================================================
       Empty state
    ===================================================== */

    function renderEmpty() {
        ordersTableWrapper.innerHTML = `
            <div class="orders-empty">
                <div class="orders-empty-icon">📭</div>
                <div class="orders-empty-title">لا توجد طلبات</div>
                <div class="orders-empty-text">
                    لم يتم العثور على طلبات مطابقة للبحث أو الفلترة
                </div>
            </div>
        `;
    }

    /* =====================================================
       Status menu
    ===================================================== */

    function renderStatusMenu(order) {
        return Object.entries(statusLabels).map(([statusKey, label]) => {
            const isCurrent = order.status === statusKey;

            return `
                <button
                    type="button"
                    data-status-option="${statusKey}"
                    class="${isCurrent ? 'current' : ''}"
                    onclick="changeOrderStatus(
                        '${escapeHtml(order.id)}',
                        '${escapeHtml(order.status_url)}',
                        '${statusKey}',
                        this
                    )"
                    ${isCurrent ? 'disabled' : ''}
                >${label}</button>
            `;
        }).join('');
    }

    /* =====================================================
       Render orders table
    ===================================================== */

    function renderOrders(orders) {
        if (!Array.isArray(orders) || orders.length === 0) {
            renderEmpty();
            return;
        }

        const rows = orders.map(order => {
            const label = statusLabels[order.status] ?? order.status;

            const itemText = Number(order.items_count) === 1
                ? 'منتج'
                : 'منتجات';

            return `
                <tr>
                    <td>
                        <div class="order-number">
                            #${escapeHtml(order.order_number)}
                        </div>
                    </td>

                    <td>
                        <div class="customer-cell">
                            <div class="customer-avatar">
                                ${escapeHtml(order.customer_initial)}
                            </div>

                            <div>
                                <div class="customer-name">
                                    ${escapeHtml(order.customer_name)}
                                </div>

                                <div class="customer-phone">
                                    ${escapeHtml(order.customer_phone)}
                                </div>
                            </div>
                        </div>
                    </td>

                    <td>
                        ${formatNumber(order.items_count || 0)}
                        ${itemText}
                    </td>

                    <td>
                        <div class="order-total">
                            ${formatMoney(order.total)}
                        </div>
                    </td>

                    <td>
                        <div class="order-date">
                            ${escapeHtml(order.created_at)}
                        </div>
                    </td>

                    <td>
                        <div class="status-wrapper">

                            <button
                                type="button"
                                class="status-badge status-${escapeHtml(order.status)}"
                                data-status-button="${escapeHtml(order.id)}"
                                data-current-status="${escapeHtml(order.status)}"
                                data-status-url="${escapeHtml(order.status_url)}"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-label="حالة الطلب ${escapeHtml(order.order_number)}: ${escapeHtml(label)}. اضغط لتغيير الحالة"
                                onclick="toggleStatusMenu(this, event)"
                            >
                                <span class="status-main-label">
                                    ${escapeHtml(label)}
                                </span>

                                <span class="status-action-hint">
                                    تغيير
                                </span>

                                <span class="status-chevron" aria-hidden="true">
                                    ⌄
                                </span>
                            </button>

                            <div
                                class="status-menu"
                                data-status-menu="${escapeHtml(order.id)}"
                            >
                                ${renderStatusMenu(order)}
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="order-actions">
                            <button
                                type="button"
                                class="order-action primary"
                                data-show-url="${escapeHtml(order.show_url)}"
                                data-status-url="${escapeHtml(order.status_url)}"
                                onclick="openOrderModal(this)"
                            >
                                التفاصيل
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        ordersTableWrapper.innerHTML = `
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>المنتجات</th>
                        <th>المجموع</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>

                <tbody>
                    ${rows}
                </tbody>
            </table>
        `;
    }

    /* =====================================================
       Pagination
    ===================================================== */

    function renderPagination(pagination) {
        if (!pagination || pagination.last_page <= 1) {
            ordersPagination.innerHTML = '';
            return;
        }

        let html = '';

        if (pagination.current_page > 1) {
            html += `
                <button
                    type="button"
                    class="ajax-page-button"
                    onclick="loadOrders(${pagination.current_page - 1})"
                >السابق</button>
            `;
        }

        for (let page = 1; page <= pagination.last_page; page++) {
            html += `
                <button
                    type="button"
                    class="ajax-page-button ${page === pagination.current_page ? 'active' : ''}"
                    ${page === pagination.current_page ? 'aria-current="page"' : ''}
                    onclick="loadOrders(${page})"
                >${page}</button>
            `;
        }

        if (pagination.current_page < pagination.last_page) {
            html += `
                <button
                    type="button"
                    class="ajax-page-button"
                    onclick="loadOrders(${pagination.current_page + 1})"
                >التالي</button>
            `;
        }

        ordersPagination.innerHTML = html;
    }

    /* =====================================================
       Load orders
    ===================================================== */

    async function loadOrders(page = 1) {
        if (!ordersFilters || !ordersTableWrapper) return;

        currentPage = page;

        if (activeRequest) {
            activeRequest.abort();
        }

        closeAllStatusMenus();
        updateBrowserUrl(page);
        setOrdersLoading(true);

        const controller = new AbortController();
        activeRequest = controller;

        try {
            const response = await fetch(
                buildOrdersUrl(page).toString(),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('تعذر تحميل الطلبات.');
            }

            const data = await response.json();

            if (activeRequest !== controller) return;

            renderStats(data.stats || {});
            renderOrders(data.orders?.data || []);
            renderPagination(data.pagination || {});

            if (ordersCount) {
                ordersCount.textContent =
                    'عدد النتائج: ' +
                    formatNumber(data.pagination?.total || 0);
            }

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error(error);
            showToast('تعذر تحميل الطلبات حالياً.');

        } finally {
            if (activeRequest === controller) {
                activeRequest = null;
                setOrdersLoading(false);
            }
        }
    }

    /* =====================================================
       Filters
    ===================================================== */

    ordersSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            loadOrders(1);
        }, 350);
    });

    ordersStatusFilter.addEventListener('change', () => {
        loadOrders(1);
    });

    ordersDateFilter.addEventListener('change', () => {
        loadOrders(1);
    });

    ordersReset.addEventListener('click', () => {
        ordersSearch.value = '';
        ordersStatusFilter.value = '';
        ordersDateFilter.value = '';

        ordersSearch.focus();
        loadOrders(1);
    });

    /* =====================================================
       Status dropdown controls
    ===================================================== */

    function closeAllStatusMenus(except = null) {
        document.querySelectorAll('.status-menu.open').forEach(menu => {
            if (menu === except) return;

            menu.classList.remove('open');

            const relatedButton = document.querySelector(
                `[data-status-button="${CSS.escape(menu.dataset.statusMenu)}"]`
            );

            if (relatedButton) {
                relatedButton.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function toggleStatusMenu(button, event) {
        event.stopPropagation();

        if (button.disabled) return;

        const orderId = button.dataset.statusButton;

        const menu = document.querySelector(
            `[data-status-menu="${CSS.escape(orderId)}"]`
        );

        if (!menu) return;

        const willOpen = !menu.classList.contains('open');

        closeAllStatusMenus();

        if (willOpen) {
            menu.classList.add('open');
            button.setAttribute('aria-expanded', 'true');
        }
    }

    /* =====================================================
       Change order status
    ===================================================== */

    async function changeOrderStatus(orderId, statusUrl, newStatus, clickedButton) {
        const menu = document.querySelector(
            `[data-status-menu="${CSS.escape(orderId)}"]`
        );

        const statusButton = document.querySelector(
            `[data-status-button="${CSS.escape(orderId)}"]`
        );

        if (!statusButton || statusButton.disabled) return;

        const oldStatus = statusButton.dataset.currentStatus;

        if (oldStatus === newStatus) return;

        const menuButtons = menu
            ? [...menu.querySelectorAll('button')]
            : [];

        menuButtons.forEach(button => {
            button.disabled = true;
        });

        statusButton.disabled = true;

        try {
            const response = await fetch(statusUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    status: newStatus
                })
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(
                    data.message || 'تعذر تحديث حالة الطلب.'
                );
            }

            showToast(data.message || 'تم تحديث حالة الطلب بنجاح.');

            menu?.classList.remove('open');
            statusButton.setAttribute('aria-expanded', 'false');

            await loadOrders(currentPage);

        } catch (error) {
            console.error(error);

            showToast(
                error.message || 'تعذر تحديث حالة الطلب.'
            );

            if (menu) {
                menu.querySelectorAll('button').forEach(button => {
                    button.disabled =
                        button.dataset.statusOption === oldStatus;
                });
            }

        } finally {
            const currentButton = document.querySelector(
                `[data-status-button="${CSS.escape(orderId)}"]`
            );

            if (currentButton) {
                currentButton.disabled = false;
            }
        }
    }

    document.addEventListener('click', () => {
        closeAllStatusMenus();
    });

    /* =====================================================
       Product calculations
    ===================================================== */

    function getProductQuantity(item) {
        const quantity = Number(item.quantity);

        return Number.isFinite(quantity) && quantity > 0
            ? quantity
            : 0;
    }

    function getProductUnitPrice(item) {
        const price = Number(item.unit_price);

        return Number.isFinite(price) ? price : 0;
    }

    function getProductLineTotal(item) {
        const lineTotal = Number(item.line_total);

        if (item.line_total !== null &&
            item.line_total !== undefined &&
            item.line_total !== '' &&
            Number.isFinite(lineTotal)) {
            return lineTotal;
        }

        return getProductQuantity(item) * getProductUnitPrice(item);
    }

    /* =====================================================
       Product card
    ===================================================== */

    function renderProduct(item) {
        const quantity = getProductQuantity(item);
        const unitPrice = getProductUnitPrice(item);
        const lineTotal = getProductLineTotal(item);

        const imageHtml = item.product_image
            ? `
                <img
                    src="${escapeHtml('/storage/' + item.product_image)}"
                    alt="${escapeHtml(item.product_name)}"
                    loading="lazy"
                    onerror="this.style.display='none'"
                >
            `
            : '📦';

        const skuHtml = item.product_sku
            ? `
                <div class="order-product-sku">
                    SKU: ${escapeHtml(item.product_sku)}
                </div>
            `
            : '';

        return `
            <div class="order-product">

                <div class="order-product-icon">
                    ${imageHtml}
                </div>

                <div class="order-product-content">

                    <div class="order-product-name">
                        ${escapeHtml(item.product_name)}
                    </div>

                    <div class="product-pricing">

                        <div class="product-pricing-item">
                            <span>الكمية</span>
                            <strong>${formatNumber(quantity)} قطعة</strong>
                        </div>

                        <div class="product-pricing-item">
                            <span>سعر القطعة الواحدة</span>
                            <strong>${formatMoney(unitPrice)}</strong>
                        </div>

                        <div class="product-pricing-total">
                            <span>مجموع المنتج</span>
                            <strong>${formatMoney(lineTotal)}</strong>
                        </div>

                    </div>

                    ${skuHtml}

                </div>

            </div>
        `;
    }

    /* =====================================================
       Order modal
    ===================================================== */

    async function openOrderModal(button) {
        const showUrl = button.dataset.showUrl;

        if (!showUrl || !orderModal || !orderModalBody) {
            showToast('رابط تفاصيل الطلب غير متوفر.');
            return;
        }

        // إلغاء طلب التفاصيل السابق إن كان لا يزال جارياً.
        if (modalRequest) {
            modalRequest.abort();
        }

        const controller = new AbortController();
        modalRequest = controller;

        const requestId = ++modalRequestId;

        modalOrderNumber.textContent = 'تفاصيل الطلب';

        orderModalBody.innerHTML = `
            <div class="modal-loading">
                جاري تحميل تفاصيل الطلب...
            </div>
        `;

        orderModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        try {
            const response = await fetch(showUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('تعذر تحميل تفاصيل الطلب.');
            }

            const order = await response.json();

            // منع عرض بيانات طلب سابق بعد فتح طلب أحدث.
            if (
                requestId !== modalRequestId ||
                orderModal.style.display === 'none'
            ) {
                return;
            }

            currentOrder = order;
            renderOrderModal(order);

        } catch (error) {
            if (error.name === 'AbortError') return;

            if (requestId !== modalRequestId) return;

            console.error(error);

            orderModalBody.innerHTML = `
                <div class="modal-loading">
                    تعذر تحميل تفاصيل الطلب حالياً.
                </div>
            `;

            showToast('تعذر تحميل تفاصيل الطلب.');

        } finally {
            if (modalRequest === controller) {
                modalRequest = null;
            }
        }
    }

    /* =====================================================
       Render order modal
    ===================================================== */

    function renderOrderModal(order) {
        const status = statusLabels[order.status] ?? order.status;

        modalOrderNumber.textContent =
            'تفاصيل الطلب #' + (order.order_number ?? '');

        const paymentMethod =
            order.payment_method === 'cash_on_delivery'
                ? 'الدفع عند الاستلام'
                : (order.payment_method || '—');

        const notes = order.notes || 'لا توجد ملاحظات';

        const coupon = order.coupon_code
            ? escapeHtml(order.coupon_code)
            : '';

        const items = Array.isArray(order.items)
            ? order.items
            : [];

        // عدد أنواع المنتجات المختلفة في الطلب.
        const productTypesCount = items.length;

        // إجمالي عدد القطع لجميع المنتجات.
        const totalPieces = items.reduce((total, item) => {
            return total + getProductQuantity(item);
        }, 0);

        const productsHtml = items.length
            ? items.map(renderProduct).join('')
            : `
                <div class="modal-loading">
                    لا توجد منتجات مرتبطة بهذا الطلب.
                </div>
            `;

        const detail = (label, value) => `
            <div class="detail-box">
                <div class="detail-label">${escapeHtml(label)}</div>
                <div class="detail-value">${escapeHtml(value)}</div>
            </div>
        `;

        orderModalBody.innerHTML = `

            <!-- Customer details -->

            <div class="detail-grid">

                ${detail('العميل', order.customer_name)}

                ${detail('رقم الهاتف', order.customer_phone)}

                ${detail('البريد الإلكتروني', order.customer_email)}

                ${detail('طريقة الدفع', paymentMethod)}

                ${detail(
                    'المحافظة / المدينة',
                    [order.province, order.city].filter(Boolean).join(' - ')
                )}

                ${detail('العنوان', order.address)}

                ${detail('تاريخ الطلب', order.created_at)}

                ${detail('الحالة', status)}

            </div>

            <!-- Products heading -->

            <div class="detail-section-title">
                المنتجات
            </div>

            <!-- Product overview -->

            <div class="order-items-overview">

                <div class="order-items-overview-card">
                    <span class="order-items-overview-label">
                        أنواع المنتجات
                    </span>

                    <strong class="order-items-overview-value">
                        ${formatNumber(productTypesCount)}
                    </strong>
                </div>

                <div class="order-items-overview-card">
                    <span class="order-items-overview-label">
                        إجمالي القطع
                    </span>

                    <strong class="order-items-overview-value">
                        ${formatNumber(totalPieces)}
                    </strong>
                </div>

            </div>

            <!-- Product list -->

            <div class="order-products">
                ${productsHtml}
            </div>

            <!-- Financial summary -->

            <div class="order-summary">

                <div class="order-summary-title">
                    ملخص الفاتورة
                </div>

                <div class="summary-row">
                    <span>المجموع الفرعي</span>
                    <span>${formatMoney(order.subtotal)}</span>
                </div>

                <div class="summary-row">
                    <span>التوصيل</span>
                    <span>${formatMoney(order.shipping_fee)}</span>
                </div>

                <div class="summary-row discount">
                    <span>
                        الخصم ${coupon ? `(${coupon})` : ''}
                    </span>

                    <span>
                        - ${formatMoney(order.coupon_discount)}
                    </span>
                </div>

                <div class="summary-row total">
                    <span>الإجمالي النهائي</span>
                    <span>${formatMoney(order.total)}</span>
                </div>

            </div>

            <!-- Notes -->

            <div class="order-notes">

                <div class="detail-label">
                    ملاحظات الطلب
                </div>

                <div class="detail-value">
                    ${escapeHtml(notes)}
                </div>

            </div>
        `;
    }

    /* =====================================================
       Close modal
    ===================================================== */

    function closeOrderModal() {
        if (!orderModal) return;

        orderModal.style.display = 'none';
        document.body.style.overflow = '';

        currentOrder = null;

        // إبطال أي استجابة قديمة لم تصل بعد.
        modalRequestId++;

        if (modalRequest) {
            modalRequest.abort();
            modalRequest = null;
        }
    }

    orderModal.addEventListener('click', event => {
        if (event.target === orderModal) {
            closeOrderModal();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeAllStatusMenus();
            closeOrderModal();
        }
    });

    /* =====================================================
       Expose functions for HTML buttons
    ===================================================== */

    window.loadOrders = loadOrders;
    window.toggleStatusMenu = toggleStatusMenu;
    window.changeOrderStatus = changeOrderStatus;
    window.openOrderModal = openOrderModal;
    window.closeOrderModal = closeOrderModal;

})();