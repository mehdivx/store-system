
(function () {
    'use strict';

    /*
     * Automatic Search & Filters
     */

    const form = document.getElementById('customersFilterForm');
    const search = document.getElementById('customerSearch');
    const statusFilter = document.getElementById('customerStatusFilter');
    const ordersFilter = document.getElementById('customerOrdersFilter');

    if (form) {
        let searchTimer = null;

        if (search) {
            search.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    form.requestSubmit();
                }, 400);
            });

            // Submit immediately when Enter is pressed.
            search.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    clearTimeout(searchTimer);
                    form.requestSubmit();
                }
            });
        }

        if (statusFilter) {
            statusFilter.addEventListener('change', function () {
                clearTimeout(searchTimer);
                form.requestSubmit();
            });
        }

        if (ordersFilter) {
            ordersFilter.addEventListener('change', function () {
                clearTimeout(searchTimer);
                form.requestSubmit();
            });
        }
    }

    /*
     * Customer Details Modal
     */

    const modal = document.getElementById('customerModal');
    const body = document.getElementById('customerModalBody');

    let previousFocus = null;
    let currentRequest = null;

    window.openCustomerModal = async function (url) {
        if (!modal || !body) return;

        previousFocus = document.activeElement;

        // Cancel a previous request if the user opens another customer.
        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        body.innerHTML = `
            <div class="customer-modal-loading" role="status">
                جاري تحميل بيانات العميل...
            </div>
        `;

        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const closeButton = modal.querySelector('.customer-modal-close');
        if (closeButton) closeButton.focus();

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: currentRequest.signal
            });

            if (!response.ok) {
                throw new Error('تعذر تحميل بيانات العميل');
            }

            const data = await response.json();
            const customer = data.customer;
            const orders = Array.isArray(data.orders) ? data.orders : [];

            if (!customer) {
                throw new Error('بيانات العميل غير متوفرة');
            }

            const statusText = customer.status === 'active'
                ? 'نشط'
                : 'غير نشط';

            const statusClass = customer.status === 'active'
                ? 'active'
                : 'inactive';

            let ordersHtml;

            if (orders.length) {
                ordersHtml = orders.map(function (order) {
                    return `
                        <div class="customer-order-item">
                            <div>
                                <div class="customer-order-number">
                                    #${escapeHtml(order.order_number)}
                                </div>
                                <div class="customer-order-date">
                                    ${escapeHtml(order.date)}
                                </div>
                            </div>
                            <div class="customer-order-total">
                                ${escapeHtml(order.total)} د.ع
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                ordersHtml = `
                    <div class="customer-orders-empty">
                        لا توجد طلبات لهذا العميل
                    </div>
                `;
            }

            body.innerHTML = `
                <div class="customer-profile">
                    <div class="customer-profile-avatar">
                        ${escapeHtml(customer.initial)}
                    </div>

                    <div>
                        <div class="customer-profile-name">
                            ${escapeHtml(customer.name)}
                        </div>

                        <div class="customer-profile-contact">
                            ${escapeHtml(customer.email)}
                            ·
                            ${escapeHtml(customer.phone || 'لا يوجد هاتف')}
                        </div>
                    </div>
                </div>

                <div class="customer-detail-grid">
                    <div class="customer-detail-box">
                        <div class="customer-detail-label">رقم الهاتف</div>
                        <div class="customer-detail-value">
                            ${escapeHtml(customer.phone || 'لا يوجد')}
                        </div>
                    </div>

                    <div class="customer-detail-box">
                        <div class="customer-detail-label">البريد الإلكتروني</div>
                        <div class="customer-detail-value">
                            ${escapeHtml(customer.email)}
                        </div>
                    </div>

                    <div class="customer-detail-box">
                        <div class="customer-detail-label">عدد الطلبات</div>
                        <div class="customer-detail-value">
                            ${escapeHtml(String(customer.orders_count ?? 0))}
                            طلب
                        </div>
                    </div>

                    <div class="customer-detail-box">
                        <div class="customer-detail-label">إجمالي المشتريات</div>
                        <div class="customer-detail-value">
                            ${escapeHtml(customer.total_purchases ?? 0)} د.ع
                        </div>
                    </div>

                    <div class="customer-detail-box">
                        <div class="customer-detail-label">آخر طلب</div>
                        <div class="customer-detail-value">
                            ${escapeHtml(customer.last_order || 'لا يوجد')}
                        </div>
                    </div>

                    <div class="customer-detail-box">
                        <div class="customer-detail-label">الحالة</div>
                        <div class="customer-detail-value">
                            <span class="customer-status ${statusClass}">
                                ${statusText}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="customer-orders-title">آخر الطلبات</div>

                <div class="customer-orders-list">
                    ${ordersHtml}
                </div>
            `;
        } catch (error) {
            if (error.name === 'AbortError') return;

            body.innerHTML = `
                <div class="customer-modal-error" role="alert">
                    تعذر تحميل بيانات العميل. حاول مرة أخرى.
                </div>
            `;

            console.error('Customer details error:', error);
        } finally {
            currentRequest = null;
        }
    };

    window.closeCustomerModal = function () {
        if (!modal) return;

        if (currentRequest) {
            currentRequest.abort();
            currentRequest = null;
        }

        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    };

    /*
     * Clicking the overlay does not close the modal.
     */

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                event.stopPropagation();
            }
        });
    }

    /*
     * ESC does not close the modal, matching the original behavior.
     */

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal &&
            modal.style.display === 'flex'
        ) {
            event.preventDefault();
            event.stopPropagation();
        }
    });

    /*
     * Escape untrusted values before inserting them into HTML.
     */

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
})();
