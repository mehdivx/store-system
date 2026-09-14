@extends('admin.layout')

@section('title', 'العملاء')
@section('page-title', 'العملاء')
@section('page-description', 'إدارة ومتابعة عملاء المتجر')

@section('styles')
<style>
    .customers-page {
        padding-bottom: 30px;
    }

    /* Stats */
    .customers-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .customer-stat {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .customer-stat-icon {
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

    .customer-stat-label {
        color: #777;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .customer-stat-value {
        font-size: 21px;
        font-weight: 800;
        color: #171717;
    }

    /* Toolbar */
    .customers-toolbar {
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

    .customers-search {
        position: relative;
        flex: 1;
        min-width: 240px;
    }

    .customers-search input {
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

    .customers-search input:focus {
        border-color: #999;
    }

    .customers-search-icon {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 15px;
        pointer-events: none;
    }

    .customers-filter {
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

    .customers-reset {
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

    .customers-reset:hover {
        background: #f5f5f5;
    }

    /* Table */
    .customers-table-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
    }

    .customers-table-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .customers-table-title {
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .customers-count {
        font-size: 12px;
        color: #777;
    }

    .customers-table-wrapper {
        overflow-x: auto;
    }

    .customers-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .customers-table th {
        background: #fafafa;
        color: #777;
        font-size: 11px;
        font-weight: 700;
        text-align: right;
        padding: 13px 16px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .customers-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        color: #333;
        vertical-align: middle;
    }

    .customers-table tbody tr {
        transition: .15s;
    }

    .customers-table tbody tr:hover {
        background: #fcfcfc;
    }

    .customers-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Customer */
    .customer-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 180px;
    }

    .customer-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        color: #555;
        flex-shrink: 0;
    }

    .customer-name {
        font-weight: 800;
        color: #222;
        margin-bottom: 4px;
    }

    .customer-email {
        color: #888;
        font-size: 10px;
    }

    .customer-phone {
        color: #666;
        white-space: nowrap;
    }

    .orders-number {
        font-weight: 800;
        color: #222;
    }

    .customer-total {
        font-weight: 800;
        color: #171717;
        white-space: nowrap;
    }

    .customer-date {
        color: #666;
        white-space: nowrap;
    }

    .customer-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 28px;
        padding: 0 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .customer-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .customer-status.active {
        background: #eaf7ed;
        color: #237a3b;
    }

    .customer-status.inactive {
        background: #f2f2f2;
        color: #777;
    }

    .customer-actions {
        display: flex;
        gap: 6px;
    }

    .customer-action {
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

    .customer-action:hover {
        background: #f5f5f5;
    }

    .customer-action.primary {
        background: #171717;
        color: #fff;
        border-color: #171717;
    }

    .customer-action.primary:hover {
        background: #333;
    }

    /* Empty */
    .customers-empty {
        display: none;
        text-align: center;
        padding: 60px 20px;
        color: #777;
    }

    .customers-empty-icon {
        font-size: 36px;
        margin-bottom: 12px;
    }

    .customers-empty-title {
        font-size: 15px;
        font-weight: 800;
        color: #333;
        margin-bottom: 6px;
    }

    .customers-empty-text {
        font-size: 12px;
    }

    /* Modal */
    .customer-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .customer-modal {
        width: min(680px, 100%);
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .customer-modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .customer-modal-title {
        font-size: 16px;
        font-weight: 800;
        color: #171717;
    }

    .customer-modal-close {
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

    .customer-modal-close:hover {
        background: #f5f5f5;
    }

    .customer-modal-body {
        padding: 20px;
    }

    .customer-profile {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .customer-profile-avatar {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
        color: #555;
    }

    .customer-profile-name {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .customer-profile-contact {
        color: #888;
        font-size: 11px;
    }

    .customer-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .customer-detail-box {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 13px;
    }

    .customer-detail-label {
        color: #888;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .customer-detail-value {
        color: #222;
        font-size: 12px;
        font-weight: 700;
    }

    .customer-orders-title {
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .customer-order-item {
        border: 1px solid #eee;
        border-radius: 9px;
        padding: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .customer-order-number {
        font-size: 11px;
        font-weight: 800;
    }

    .customer-order-date {
        font-size: 10px;
        color: #888;
        margin-top: 4px;
    }

    .customer-order-total {
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Responsive */
    @media (max-width: 1000px) {
        .customers-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .customers-stats {
            grid-template-columns: 1fr;
        }

        .customers-search {
            width: 100%;
            min-width: 100%;
        }

        .customers-filter,
        .customers-reset {
            width: 100%;
        }

        .customer-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection


@section('content')

<div class="customers-page">

    <!-- Stats -->
    <div class="customers-stats">

        <div class="customer-stat">
            <div class="customer-stat-icon">👥</div>
            <div>
                <div class="customer-stat-label">إجمالي العملاء</div>
                <div class="customer-stat-value">864</div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">🟢</div>
            <div>
                <div class="customer-stat-label">عملاء نشطون</div>
                <div class="customer-stat-value">742</div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">🛒</div>
            <div>
                <div class="customer-stat-label">عملاء اشتروا اليوم</div>
                <div class="customer-stat-value">18</div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">⭐</div>
            <div>
                <div class="customer-stat-label">عملاء متكررون</div>
                <div class="customer-stat-value">326</div>
            </div>
        </div>

    </div>


    <!-- Toolbar -->
    <div class="customers-toolbar">

        <div class="customers-search">
            <span class="customers-search-icon">⌕</span>

            <input
                type="text"
                id="customerSearch"
                placeholder="ابحث بالاسم أو الهاتف أو البريد..."
            >
        </div>

        <select class="customers-filter" id="customerStatusFilter">
            <option value="">كل العملاء</option>
            <option value="active">نشط</option>
            <option value="inactive">غير نشط</option>
        </select>

        <select class="customers-filter" id="customerOrdersFilter">
            <option value="">كل العملاء</option>
            <option value="orders">لديه طلبات</option>
            <option value="no-orders">بدون طلبات</option>
        </select>

        <button
            type="button"
            class="customers-reset"
            onclick="resetCustomerFilters()"
        >
            إعادة ضبط
        </button>

    </div>


    <!-- Table -->
    <div class="customers-table-card">

        <div class="customers-table-header">

            <div class="customers-table-title">
                جميع العملاء
            </div>

            <div class="customers-count">
                عدد النتائج:
                <span id="customersCount">8</span>
            </div>

        </div>


        <div class="customers-table-wrapper">

            <table class="customers-table">

                <thead>
                    <tr>
                        <th>العميل</th>
                        <th>الهاتف</th>
                        <th>الطلبات</th>
                        <th>إجمالي المشتريات</th>
                        <th>آخر طلب</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>

                <tbody id="customersBody">

                    @php
                        $customers = [
                            [
                                'name' => 'أحمد محمد',
                                'email' => 'ahmed@example.com',
                                'phone' => '07701234567',
                                'orders' => 12,
                                'total' => '1,245,000',
                                'last_order' => '12 سبتمبر 2026',
                                'status' => 'active',
                                'initial' => 'أ',
                            ],
                            [
                                'name' => 'علي حسن',
                                'email' => 'ali@example.com',
                                'phone' => '07801234567',
                                'orders' => 8,
                                'total' => '835,000',
                                'last_order' => '9 سبتمبر 2026',
                                'status' => 'active',
                                'initial' => 'ع',
                            ],
                            [
                                'name' => 'محمد علي',
                                'email' => 'mohammed@example.com',
                                'phone' => '07901234567',
                                'orders' => 15,
                                'total' => '2,180,000',
                                'last_order' => '8 سبتمبر 2026',
                                'status' => 'active',
                                'initial' => 'م',
                            ],
                            [
                                'name' => 'مصطفى كريم',
                                'email' => 'mustafa@example.com',
                                'phone' => '07711234567',
                                'orders' => 4,
                                'total' => '320,000',
                                'last_order' => '20 أغسطس 2026',
                                'status' => 'active',
                                'initial' => 'م',
                            ],
                            [
                                'name' => 'حسن جاسم',
                                'email' => 'hassan@example.com',
                                'phone' => '07811234567',
                                'orders' => 0,
                                'total' => '0',
                                'last_order' => 'لا يوجد',
                                'status' => 'active',
                                'initial' => 'ح',
                            ],
                            [
                                'name' => 'سيف أحمد',
                                'email' => 'saif@example.com',
                                'phone' => '07731234567',
                                'orders' => 7,
                                'total' => '640,000',
                                'last_order' => '10 سبتمبر 2026',
                                'status' => 'active',
                                'initial' => 'س',
                            ],
                            [
                                'name' => 'كرار محمود',
                                'email' => 'krar@example.com',
                                'phone' => '07921234567',
                                'orders' => 3,
                                'total' => '185,000',
                                'last_order' => '5 سبتمبر 2026',
                                'status' => 'inactive',
                                'initial' => 'ك',
                            ],
                            [
                                'name' => 'نور علي',
                                'email' => 'noor@example.com',
                                'phone' => '07751234567',
                                'orders' => 1,
                                'total' => '75,000',
                                'last_order' => '28 أغسطس 2026',
                                'status' => 'inactive',
                                'initial' => 'ن',
                            ],
                        ];
                    @endphp


                    @foreach ($customers as $customer)

                        <tr
                            class="customer-row"
                            data-name="{{ $customer['name'] }}"
                            data-email="{{ $customer['email'] }}"
                            data-phone="{{ $customer['phone'] }}"
                            data-status="{{ $customer['status'] }}"
                            data-orders="{{ $customer['orders'] }}"
                        >

                            <td>

                                <div class="customer-cell">

                                    <div class="customer-avatar">
                                        {{ $customer['initial'] }}
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            {{ $customer['name'] }}
                                        </div>

                                        <div class="customer-email">
                                            {{ $customer['email'] }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            <td>
                                <div class="customer-phone">
                                    {{ $customer['phone'] }}
                                </div>
                            </td>


                            <td>
                                <div class="orders-number">
                                    {{ $customer['orders'] }}
                                </div>
                            </td>


                            <td>
                                <div class="customer-total">
                                    {{ $customer['total'] }} د.ع
                                </div>
                            </td>


                            <td>
                                <div class="customer-date">
                                    {{ $customer['last_order'] }}
                                </div>
                            </td>


                            <td>

                                <span class="customer-status {{ $customer['status'] }}">
                                    {{ $customer['status'] === 'active' ? 'نشط' : 'غير نشط' }}
                                </span>

                            </td>


                            <td>

                                <div class="customer-actions">

                                    <button
                                        type="button"
                                        class="customer-action primary"
                                        onclick="openCustomerModal(this)"
                                    >
                                        التفاصيل
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        <div class="customers-empty" id="customersEmpty">

            <div class="customers-empty-icon">
                📭
            </div>

            <div class="customers-empty-title">
                لا يوجد عملاء
            </div>

            <div class="customers-empty-text">
                لم يتم العثور على عملاء مطابقين للبحث أو الفلترة
            </div>

        </div>

    </div>

</div>


<!-- Customer Details Modal -->

<div class="customer-modal-overlay" id="customerModal">

    <div class="customer-modal">

        <div class="customer-modal-header">

            <div class="customer-modal-title">
                تفاصيل العميل
            </div>

            <button
                type="button"
                class="customer-modal-close"
                onclick="closeCustomerModal()"
            >
                ×
            </button>

        </div>


        <div class="customer-modal-body">

            <div class="customer-profile">

                <div
                    class="customer-profile-avatar"
                    id="modalCustomerInitial"
                >
                    —
                </div>

                <div>

                    <div
                        class="customer-profile-name"
                        id="modalCustomerName"
                    >
                        —
                    </div>

                    <div
                        class="customer-profile-contact"
                        id="modalCustomerContact"
                    >
                        —
                    </div>

                </div>

            </div>


            <div class="customer-detail-grid">

                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        رقم الهاتف
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerPhone"
                    >
                        —
                    </div>

                </div>


                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        البريد الإلكتروني
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerEmail"
                    >
                        —
                    </div>

                </div>


                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        عدد الطلبات
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerOrders"
                    >
                        —
                    </div>

                </div>


                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        إجمالي المشتريات
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerTotal"
                    >
                        —
                    </div>

                </div>


                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        آخر طلب
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerLastOrder"
                    >
                        —
                    </div>

                </div>


                <div class="customer-detail-box">

                    <div class="customer-detail-label">
                        الحالة
                    </div>

                    <div
                        class="customer-detail-value"
                        id="modalCustomerStatus"
                    >
                        —
                    </div>

                </div>

            </div>


            <div class="customer-orders-title">
                آخر الطلبات
            </div>


            <div>

                <div class="customer-order-item">

                    <div>
                        <div class="customer-order-number">
                            #ST-482731
                        </div>

                        <div class="customer-order-date">
                            12 سبتمبر 2026
                        </div>
                    </div>

                    <div class="customer-order-total">
                        205,000 د.ع
                    </div>

                </div>


                <div class="customer-order-item">

                    <div>
                        <div class="customer-order-number">
                            #ST-391842
                        </div>

                        <div class="customer-order-date">
                            9 سبتمبر 2026
                        </div>
                    </div>

                    <div class="customer-order-total">
                        135,000 د.ع
                    </div>

                </div>


                <div class="customer-order-item">

                    <div>
                        <div class="customer-order-number">
                            #ST-275416
                        </div>

                        <div class="customer-order-date">
                            8 سبتمبر 2026
                        </div>
                    </div>

                    <div class="customer-order-total">
                        320,000 د.ع
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@section('scripts')
<script>

    const customerSearch =
        document.getElementById('customerSearch');

    const customerStatusFilter =
        document.getElementById('customerStatusFilter');

    const customerOrdersFilter =
        document.getElementById('customerOrdersFilter');


    function filterCustomers() {

        const search =
            customerSearch.value.trim().toLowerCase();

        const status =
            customerStatusFilter.value;

        const ordersFilter =
            customerOrdersFilter.value;

        const rows =
            document.querySelectorAll('.customer-row');

        let visibleCount = 0;


        rows.forEach(row => {

            const name =
                row.dataset.name.toLowerCase();

            const email =
                row.dataset.email.toLowerCase();

            const phone =
                row.dataset.phone.toLowerCase();

            const rowStatus =
                row.dataset.status;

            const orders =
                Number(row.dataset.orders);


            const matchesSearch =
                !search ||
                name.includes(search) ||
                email.includes(search) ||
                phone.includes(search);


            const matchesStatus =
                !status ||
                rowStatus === status;


            let matchesOrders = true;

            if (ordersFilter === 'orders') {
                matchesOrders = orders > 0;
            }

            if (ordersFilter === 'no-orders') {
                matchesOrders = orders === 0;
            }


            if (
                matchesSearch &&
                matchesStatus &&
                matchesOrders
            ) {

                row.style.display = '';
                visibleCount++;

            } else {

                row.style.display = 'none';

            }

        });


        document.getElementById('customersCount')
            .textContent = visibleCount;


        document.getElementById('customersEmpty')
            .style.display =
            visibleCount === 0 ? 'block' : 'none';

    }


    customerSearch.addEventListener(
        'input',
        filterCustomers
    );

    customerStatusFilter.addEventListener(
        'change',
        filterCustomers
    );

    customerOrdersFilter.addEventListener(
        'change',
        filterCustomers
    );


    function resetCustomerFilters() {

        customerSearch.value = '';

        customerStatusFilter.value = '';

        customerOrdersFilter.value = '';

        filterCustomers();

    }


    function openCustomerModal(button) {

        const row =
            button.closest('.customer-row');


        const name =
            row.dataset.name;

        const email =
            row.dataset.email;

        const phone =
            row.dataset.phone;

        const status =
            row.dataset.status;

        const orders =
            row.dataset.orders;


        const initial =
            row.querySelector('.customer-avatar')
                .textContent.trim();


        const total =
            row.querySelector('.customer-total')
                .textContent.trim();


        const lastOrder =
            row.querySelector('.customer-date')
                .textContent.trim();


        document.getElementById(
            'modalCustomerInitial'
        ).textContent = initial;


        document.getElementById(
            'modalCustomerName'
        ).textContent = name;


        document.getElementById(
            'modalCustomerContact'
        ).textContent =
            email + ' · ' + phone;


        document.getElementById(
            'modalCustomerPhone'
        ).textContent = phone;


        document.getElementById(
            'modalCustomerEmail'
        ).textContent = email;


        document.getElementById(
            'modalCustomerOrders'
        ).textContent =
            orders + ' طلب';


        document.getElementById(
            'modalCustomerTotal'
        ).textContent = total;


        document.getElementById(
            'modalCustomerLastOrder'
        ).textContent = lastOrder;


        document.getElementById(
            'modalCustomerStatus'
        ).textContent =
            status === 'active'
                ? 'نشط'
                : 'غير نشط';


        document.getElementById(
            'customerModal'
        ).style.display = 'flex';


        document.body.style.overflow = 'hidden';

    }


    function closeCustomerModal() {

        document.getElementById(
            'customerModal'
        ).style.display = 'none';


        document.body.style.overflow = '';

    }


    /*
     * النافذة لا تغلق عند الضغط خارجها
     * ولا تغلق بزر ESC
     * الإغلاق فقط من زر X
     */

    document.getElementById('customerModal')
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

</script>
@endsection