@extends('admin.layout')

@section('title', 'الطلبات')
@section('page-title', 'الطلبات')
@section('page-description', 'إدارة ومتابعة جميع طلبات المتجر')

@section('styles')
<style>
    .orders-page {
        padding-bottom: 30px;
    }
.order-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 10000;

    background: #171717;
    color: #fff;

    padding: 13px 18px;
    border-radius: 10px;

    font-size: 12px;
    font-weight: 700;

    box-shadow: 0 10px 30px rgba(0,0,0,.18);

    opacity: 0;
    transform: translateY(15px);
    pointer-events: none;

    transition: .55s;
}

.order-toast.show {
    opacity: 1;
    transform: translateY(0);
}
    /* Stats */
    .orders-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .order-stat {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .order-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .order-stat-content {
        min-width: 0;
    }

    .order-stat-label {
        color: #777;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .order-stat-value {
        font-size: 21px;
        font-weight: 800;
        color: #171717;
    }

    /* Toolbar */
    .orders-toolbar {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .orders-search {
        position: relative;
        flex: 1;
        min-width: 230px;
    }

    .orders-search input {
        width: 100%;
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 0 40px 0 13px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
        transition: .2s;
    }

    .orders-search input:focus {
        border-color: #999;
    }

    .orders-search-icon {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 15px;
        pointer-events: none;
    }

    .orders-filter {
        height: 42px;
        min-width: 160px;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 0 12px;
        font-family: inherit;
        font-size: 13px;
        background: #fff;
        outline: none;
        cursor: pointer;
    }

    .orders-reset {
        height: 42px;
        padding: 0 15px;
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .orders-reset:hover {
        background: #f5f5f5;
    }

    /* Table */
    .orders-table-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
    }

    .orders-table-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .orders-table-title {
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .orders-count {
        font-size: 12px;
        color: #777;
    }

    .orders-table-wrapper {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .orders-table th {
        background: #fafafa;
        color: #777;
        font-size: 11px;
        font-weight: 700;
        text-align: right;
        padding: 13px 16px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        color: #333;
        vertical-align: middle;
    }

    .orders-table tbody tr {
        transition: .15s;
    }

    .orders-table tbody tr:hover {
        background: #fcfcfc;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-number {
        font-weight: 800;
        color: #171717;
        white-space: nowrap;
    }

    .customer-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .customer-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #555;
        flex-shrink: 0;
    }

    .customer-name {
        font-weight: 700;
        color: #222;
    }

    .customer-phone {
        color: #888;
        font-size: 10px;
        margin-top: 3px;
    }

    .order-total {
        font-weight: 800;
        color: #171717;
        white-space: nowrap;
    }

    .order-date {
        color: #666;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 28px;
        padding: 0 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-new {
        background: #eef4ff;
        color: #4267b2;
    }

    .status-processing {
        background: #fff6df;
        color: #a36b00;
    }

    .status-shipping {
        background: #edf8f1;
        color: #26834b;
    }

    .status-delivered {
        background: #eaf7ed;
        color: #237a3b;
    }

    .status-cancelled {
        background: #fff0f0;
        color: #c33b3b;
    }

    .order-actions {
        display: flex;
        gap: 6px;
    }

    .order-action {
        height: 31px;
        min-width: 34px;
        padding: 0 9px;
        border: 1px solid #ddd;
        border-radius: 7px;
        background: #fff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .order-action:hover {
        background: #f5f5f5;
    }

    .order-action.primary {
        background: #171717;
        color: #fff;
        border-color: #171717;
    }

    .order-action.primary:hover {
        background: #333;
    }

    /* Empty */
    .orders-empty {
        display: none;
        text-align: center;
        padding: 60px 20px;
        color: #777;
    }

    .orders-empty-icon {
        font-size: 36px;
        margin-bottom: 12px;
    }

    .orders-empty-title {
        font-size: 15px;
        font-weight: 800;
        color: #333;
        margin-bottom: 6px;
    }

    .orders-empty-text {
        font-size: 12px;
    }

    /* Modal */
    .order-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .order-modal {
        width: min(700px, 100%);
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .order-modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .order-modal-title {
        font-size: 16px;
        font-weight: 800;
        color: #171717;
    }

    .order-modal-close {
        width: 34px;
        height: 34px;
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .order-modal-close:hover {
        background: #f5f5f5;
    }

    .order-modal-body {
        padding: 20px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .detail-box {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 13px;
    }

    .detail-label {
        color: #888;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .detail-value {
        color: #222;
        font-size: 12px;
        font-weight: 700;
    }

    .detail-section-title {
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .order-products {
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .order-product {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .order-product:last-child {
        border-bottom: none;
    }

    .order-product-icon {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .order-product-info {
        flex: 1;
    }

    .order-product-name {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .order-product-meta {
        font-size: 10px;
        color: #888;
    }

    .order-product-price {
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-summary {
        border-top: 1px solid #eee;
        padding-top: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        font-size: 12px;
        margin-bottom: 9px;
        color: #666;
    }

    .summary-row.total {
        color: #171717;
        font-size: 14px;
        font-weight: 800;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #eee;
    }

    .status-change {
        margin-top: 20px;
    }

    .status-change label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .status-change select {
        width: 100%;
        height: 40px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 0 10px;
        font-family: inherit;
        outline: none;
    }

    /* Responsive */
    @media (max-width: 1000px) {
        .orders-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .orders-stats {
            grid-template-columns: 1fr;
        }

        .orders-toolbar {
            align-items: stretch;
        }

        .orders-search {
            width: 100%;
            min-width: 100%;
        }

        .orders-filter {
            width: 100%;
        }

        .orders-reset {
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')

<div class="orders-page">

    <!-- Stats -->
    <div class="orders-stats">

        <div class="order-stat">
            <div class="order-stat-icon">🛒</div>
            <div class="order-stat-content">
                <div class="order-stat-label">إجمالي الطلبات</div>
                <div class="order-stat-value" id="totalOrders">128</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">🆕</div>
            <div class="order-stat-content">
                <div class="order-stat-label">طلبات جديدة</div>
                <div class="order-stat-value" id="newOrders">12</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">🚚</div>
            <div class="order-stat-content">
                <div class="order-stat-label">قيد الشحن</div>
                <div class="order-stat-value" id="shippingOrders">18</div>
            </div>
        </div>

        <div class="order-stat">
            <div class="order-stat-icon">✓</div>
            <div class="order-stat-content">
                <div class="order-stat-label">تم التوصيل</div>
                <div class="order-stat-value" id="deliveredOrders">86</div>
            </div>
        </div>

    </div>


    <!-- Toolbar -->
    <div class="orders-toolbar">

        <div class="orders-search">
            <span class="orders-search-icon">⌕</span>
            <input
                type="text"
                id="orderSearch"
                placeholder="ابحث برقم الطلب أو اسم العميل أو الهاتف..."
            >
        </div>

        <select class="orders-filter" id="statusFilter">
            <option value="">كل الحالات</option>
            <option value="new">جديد</option>
            <option value="processing">قيد المعالجة</option>
            <option value="shipping">قيد الشحن</option>
            <option value="delivered">تم التوصيل</option>
            <option value="cancelled">ملغي</option>
        </select>

        <select class="orders-filter" id="dateFilter">
            <option value="">كل التواريخ</option>
            <option value="today">اليوم</option>
            <option value="week">آخر 7 أيام</option>
            <option value="month">هذا الشهر</option>
        </select>

        <button type="button" class="orders-reset" onclick="resetOrderFilters()">
            إعادة ضبط
        </button>

    </div>


    <!-- Table -->
    <div class="orders-table-card">

        <div class="orders-table-header">
            <div class="orders-table-title">جميع الطلبات</div>
            <div class="orders-count">
                عدد النتائج: <span id="ordersCount">8</span>
            </div>
        </div>

        <div class="orders-table-wrapper">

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

                <tbody id="ordersBody">

                    <tr
                        class="order-row"
                        data-order="ST-482731"
                        data-customer="أحمد محمد"
                        data-phone="07701234567"
                        data-status="new"
                        data-date="today"
                    >
                        <td>
                            <div class="order-number">#ST-482731</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">أ</div>
                                <div>
                                    <div class="customer-name">أحمد محمد</div>
                                    <div class="customer-phone">07701234567</div>
                                </div>
                            </div>
                        </td>

                        <td>3 منتجات</td>

                        <td>
                            <div class="order-total">205,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">12 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-new">جديد</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-391842"
                        data-customer="علي حسن"
                        data-phone="07801234567"
                        data-status="processing"
                        data-date="week"
                    >
                        <td>
                            <div class="order-number">#ST-391842</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">ع</div>
                                <div>
                                    <div class="customer-name">علي حسن</div>
                                    <div class="customer-phone">07801234567</div>
                                </div>
                            </div>
                        </td>

                        <td>2 منتجات</td>

                        <td>
                            <div class="order-total">135,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">9 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-processing">قيد المعالجة</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-275416"
                        data-customer="محمد علي"
                        data-phone="07901234567"
                        data-status="shipping"
                        data-date="week"
                    >
                        <td>
                            <div class="order-number">#ST-275416</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">م</div>
                                <div>
                                    <div class="customer-name">محمد علي</div>
                                    <div class="customer-phone">07901234567</div>
                                </div>
                            </div>
                        </td>

                        <td>4 منتجات</td>

                        <td>
                            <div class="order-total">320,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">8 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-shipping">قيد الشحن</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-184205"
                        data-customer="مصطفى كريم"
                        data-phone="07711234567"
                        data-status="delivered"
                        data-date="month"
                    >
                        <td>
                            <div class="order-number">#ST-184205</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">م</div>
                                <div>
                                    <div class="customer-name">مصطفى كريم</div>
                                    <div class="customer-phone">07711234567</div>
                                </div>
                            </div>
                        </td>

                        <td>1 منتج</td>

                        <td>
                            <div class="order-total">75,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">20 أغسطس 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-delivered">تم التوصيل</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-751924"
                        data-customer="حسن جاسم"
                        data-phone="07811234567"
                        data-status="new"
                        data-date="today"
                    >
                        <td>
                            <div class="order-number">#ST-751924</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">ح</div>
                                <div>
                                    <div class="customer-name">حسن جاسم</div>
                                    <div class="customer-phone">07811234567</div>
                                </div>
                            </div>
                        </td>

                        <td>2 منتجات</td>

                        <td>
                            <div class="order-total">98,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">12 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-new">جديد</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-638217"
                        data-customer="سيف أحمد"
                        data-phone="07731234567"
                        data-status="processing"
                        data-date="week"
                    >
                        <td>
                            <div class="order-number">#ST-638217</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">س</div>
                                <div>
                                    <div class="customer-name">سيف أحمد</div>
                                    <div class="customer-phone">07731234567</div>
                                </div>
                            </div>
                        </td>

                        <td>5 منتجات</td>

                        <td>
                            <div class="order-total">410,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">10 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-processing">قيد المعالجة</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-529463"
                        data-customer="كرار محمود"
                        data-phone="07921234567"
                        data-status="shipping"
                        data-date="month"
                    >
                        <td>
                            <div class="order-number">#ST-529463</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">ك</div>
                                <div>
                                    <div class="customer-name">كرار محمود</div>
                                    <div class="customer-phone">07921234567</div>
                                </div>
                            </div>
                        </td>

                        <td>3 منتجات</td>

                        <td>
                            <div class="order-total">185,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">5 سبتمبر 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-shipping">قيد الشحن</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>


                    <tr
                        class="order-row"
                        data-order="ST-417835"
                        data-customer="نور علي"
                        data-phone="07751234567"
                        data-status="cancelled"
                        data-date="month"
                    >
                        <td>
                            <div class="order-number">#ST-417835</div>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">ن</div>
                                <div>
                                    <div class="customer-name">نور علي</div>
                                    <div class="customer-phone">07751234567</div>
                                </div>
                            </div>
                        </td>

                        <td>1 منتج</td>

                        <td>
                            <div class="order-total">75,000 د.ع</div>
                        </td>

                        <td>
                            <div class="order-date">28 أغسطس 2026</div>
                        </td>

                        <td>
                            <span class="status-badge status-cancelled">ملغي</span>
                        </td>

                        <td>
                            <div class="order-actions">
                                <button
                                    type="button"
                                    class="order-action primary"
                                    onclick="openOrderModal(this)"
                                >
                                    التفاصيل
                                </button>
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="orders-empty" id="ordersEmpty">
            <div class="orders-empty-icon">📭</div>
            <div class="orders-empty-title">لا توجد طلبات</div>
            <div class="orders-empty-text">
                لم يتم العثور على طلبات مطابقة للبحث أو الفلترة
            </div>
        </div>

    </div>

</div>


<!-- Order Details Modal -->
<div class="order-modal-overlay" id="orderModal">

    <div class="order-modal">

        <div class="order-modal-header">

            <div class="order-modal-title" id="modalOrderNumber">
                تفاصيل الطلب
            </div>

            <button
                type="button"
                class="order-modal-close"
                onclick="closeOrderModal()"
            >
                ×
            </button>

        </div>

        <div class="order-modal-body">

            <div class="detail-grid">

                <div class="detail-box">
                    <div class="detail-label">العميل</div>
                    <div class="detail-value" id="modalCustomer">
                        —
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">رقم الهاتف</div>
                    <div class="detail-value" id="modalPhone">
                        —
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">العنوان</div>
                    <div class="detail-value">
                        البصرة - الجزائر
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">طريقة الدفع</div>
                    <div class="detail-value">
                        الدفع عند الاستلام
                    </div>
                </div>

            </div>


            <div class="detail-section-title">
                المنتجات
            </div>

            <div class="order-products">

                <div class="order-product">

                    <div class="order-product-icon">🎧</div>

                    <div class="order-product-info">
                        <div class="order-product-name">
                            سماعات لاسلكية
                        </div>

                        <div class="order-product-meta">
                            الكمية: 1 × 35,000 د.ع
                        </div>
                    </div>

                    <div class="order-product-price">
                        35,000 د.ع
                    </div>

                </div>


                <div class="order-product">

                    <div class="order-product-icon">👟</div>

                    <div class="order-product-info">
                        <div class="order-product-name">
                            حذاء رياضي
                        </div>

                        <div class="order-product-meta">
                            الكمية: 1 × 45,000 د.ع
                        </div>
                    </div>

                    <div class="order-product-price">
                        45,000 د.ع
                    </div>

                </div>


                <div class="order-product">

                    <div class="order-product-icon">⌚</div>

                    <div class="order-product-info">
                        <div class="order-product-name">
                            ساعة ذكية
                        </div>

                        <div class="order-product-meta">
                            الكمية: 1 × 75,000 د.ع
                        </div>
                    </div>

                    <div class="order-product-price">
                        75,000 د.ع
                    </div>

                </div>

            </div>


            <div class="order-summary">

                <div class="summary-row">
                    <span>المجموع الفرعي</span>
                    <span>155,000 د.ع</span>
                </div>

                <div class="summary-row">
                    <span>التوصيل</span>
                    <span>5,000 د.ع</span>
                </div>

                <div class="summary-row">
                    <span>الخصم</span>
                    <span>0 د.ع</span>
                </div>

                <div class="summary-row total">
                    <span>الإجمالي</span>
                    <span>160,000 د.ع</span>
                </div>

            </div>


            <div class="status-change">

                <label for="orderStatus">
                    تغيير حالة الطلب
                </label>

                <select id="orderStatus">
                    <option value="new">جديد</option>
                    <option value="processing">قيد المعالجة</option>
                    <option value="shipping">قيد الشحن</option>
                    <option value="delivered">تم التوصيل</option>
                    <option value="cancelled">ملغي</option>
                </select>

            </div>

        </div>

    </div>

</div>
<div class="order-toast" id="orderToast"></div>

@endsection


@section('scripts')
<script>

    const searchInput = document.getElementById('orderSearch');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');

    function filterOrders() {

        const search = searchInput.value.trim().toLowerCase();
        const status = statusFilter.value;
        const date = dateFilter.value;

        const rows = document.querySelectorAll('.order-row');

        let visibleCount = 0;

        rows.forEach(row => {

            const order = row.dataset.order.toLowerCase();
            const customer = row.dataset.customer.toLowerCase();
            const phone = row.dataset.phone.toLowerCase();

            const rowStatus = row.dataset.status;
            const rowDate = row.dataset.date;

            const matchesSearch =
                !search ||
                order.includes(search) ||
                customer.includes(search) ||
                phone.includes(search);

            const matchesStatus =
                !status || rowStatus === status;

            const matchesDate =
                !date || rowDate === date;

            if (
                matchesSearch &&
                matchesStatus &&
                matchesDate
            ) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }

        });

        document.getElementById('ordersCount').textContent = visibleCount;

        document.getElementById('ordersEmpty').style.display =
            visibleCount === 0 ? 'block' : 'none';
    }


    searchInput.addEventListener('input', filterOrders);
    statusFilter.addEventListener('change', filterOrders);
    dateFilter.addEventListener('change', filterOrders);


    function resetOrderFilters() {

        searchInput.value = '';
        statusFilter.value = '';
        dateFilter.value = '';

        filterOrders();
    }


    function openOrderModal(button) {

        const row = button.closest('.order-row');

        const orderNumber =
            row.dataset.order;

        const customer =
            row.dataset.customer;

        const phone =
            row.dataset.phone;

        document.getElementById('modalOrderNumber').textContent =
            'تفاصيل الطلب #' + orderNumber;

        document.getElementById('modalCustomer').textContent =
            customer;

        document.getElementById('modalPhone').textContent =
            phone;

        document.getElementById('orderModal').style.display =
            'flex';

        document.body.style.overflow = 'hidden';
    }


    function closeOrderModal() {

        document.getElementById('orderModal').style.display =
            'none';

        document.body.style.overflow = '';
    }


    /*
     * النافذة لا تغلق عند الضغط خارجها
     * ولا تغلق بزر ESC
     * الإغلاق فقط من زر X
     */

    document.getElementById('orderModal')
        .addEventListener('click', function(event) {

            if (event.target === this) {
                event.stopPropagation();
            }

        });


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
        }

    });
const orderStatus = document.getElementById('orderStatus');
const orderToast = document.getElementById('orderToast');

orderStatus.addEventListener('change', function () {

    const selectedText =
        this.options[this.selectedIndex].text;

    orderToast.textContent =
        'تم تغيير حالة الطلب إلى ' + selectedText + ' بنجاح';

    orderToast.classList.add('show');

    setTimeout(() => {
        orderToast.classList.remove('show');
    }, 2500);

});
</script>
@endsection