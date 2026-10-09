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

    .customers-filter:focus {
        border-color: #999;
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
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        color: #333;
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

    /* Pagination */

    .customers-pagination {
        padding: 16px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: center;
    }

    .customers-pagination nav {
        display: flex;
        justify-content: center;
    }

    .customers-pagination svg {
        width: 16px;
        height: 16px;
    }

    .customers-pagination a,
    .customers-pagination span {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid #ddd;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 3px;
        font-size: 11px;
        text-decoration: none;
        color: #333;
        background: #fff;
        box-sizing: border-box;
    }

    .customers-pagination span[aria-current="page"] {
        background: #171717;
        color: #fff;
        border-color: #171717;
    }

    .customers-pagination a:hover {
        background: #f5f5f5;
    }

    /* Empty */

    .customers-empty {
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
        direction: ltr;
        text-align: right;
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

    .customer-orders-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .customer-order-item {
        border: 1px solid #eee;
        border-radius: 9px;
        padding: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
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

    .customer-orders-empty {
        border: 1px solid #eee;
        border-radius: 9px;
        padding: 18px;
        text-align: center;
        color: #888;
        font-size: 11px;
    }

    .customer-modal-loading {
        text-align: center;
        padding: 40px 20px;
        color: #777;
        font-size: 12px;
    }

    .customer-modal-error {
        text-align: center;
        padding: 40px 20px;
        color: #b42318;
        font-size: 12px;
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

            <div class="customer-stat-icon">
                👥
            </div>

            <div>

                <div class="customer-stat-label">
                    إجمالي العملاء
                </div>

                <div class="customer-stat-value">
                    {{ number_format($stats['total']) }}
                </div>

            </div>

        </div>


        <div class="customer-stat">

            <div class="customer-stat-icon">
                🟢
            </div>

            <div>

                <div class="customer-stat-label">
                    عملاء نشطون
                </div>

                <div class="customer-stat-value">
                    {{ number_format($stats['active']) }}
                </div>

            </div>

        </div>


        <div class="customer-stat">

            <div class="customer-stat-icon">
                🛒
            </div>

            <div>

                <div class="customer-stat-label">
                    عملاء اشتروا اليوم
                </div>

                <div class="customer-stat-value">
                    {{ number_format($stats['bought_today']) }}
                </div>

            </div>

        </div>


        <div class="customer-stat">

            <div class="customer-stat-icon">
                ⭐
            </div>

            <div>

                <div class="customer-stat-label">
                    عملاء متكررون
                </div>

                <div class="customer-stat-value">
                    {{ number_format($stats['repeat']) }}
                </div>

            </div>

        </div>

    </div>


    <!-- Toolbar -->

    <form
        method="GET"
        action="{{ route('admin.customers.index') }}"
        class="customers-toolbar"
        id="customersFilterForm"
    >

        <div class="customers-search">

            <span class="customers-search-icon">
                ⌕
            </span>

            <input
                type="text"
                name="q"
                id="customerSearch"
                value="{{ $filters['q'] }}"
                placeholder="ابحث بالاسم أو الهاتف أو البريد..."
                autocomplete="off"
            >

        </div>


        <select
            class="customers-filter"
            name="status"
            id="customerStatusFilter"
        >

            <option value="">
                كل العملاء
            </option>

            <option
                value="active"
                @selected($filters['status'] === 'active')
            >
                نشط
            </option>

            <option
                value="inactive"
                @selected($filters['status'] === 'inactive')
            >
                غير نشط
            </option>

        </select>


        <select
            class="customers-filter"
            name="orders"
            id="customerOrdersFilter"
        >

            <option value="">
                كل العملاء
            </option>

            <option
                value="orders"
                @selected($filters['orders'] === 'orders')
            >
                لديه طلبات
            </option>

            <option
                value="no-orders"
                @selected($filters['orders'] === 'no-orders')
            >
                بدون طلبات
            </option>

        </select>


        @if(
            $filters['q'] !== '' ||
            $filters['status'] !== '' ||
            $filters['orders'] !== ''
        )

            <a
                href="{{ route('admin.customers.index') }}"
                class="customers-reset"
            >
                إعادة ضبط
            </a>

        @endif

    </form>


    <!-- Table -->

    <div class="customers-table-card">

        <div class="customers-table-header">

            <div class="customers-table-title">
                جميع العملاء
            </div>

            <div class="customers-count">

                عدد النتائج:

                <span>
                    {{ number_format($customers->total()) }}
                </span>

            </div>

        </div>


        @if($customers->count())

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

                        @foreach($customers as $customer)

                            @php

                                $name = trim($customer->name ?? '');

                                $initial = mb_substr(
                                    $name !== '' ? $name : 'م',
                                    0,
                                    1
                                );

                            @endphp


                            <tr class="customer-row">

                                <td>

                                    <div class="customer-cell">

                                        <div class="customer-avatar">
                                            {{ $initial }}
                                        </div>

                                        <div>

                                            <div class="customer-name">
                                                {{ $name !== '' ? $name : 'مستخدم' }}
                                            </div>

                                            <div class="customer-email">
                                                {{ $customer->email }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td>

                                    <div class="customer-phone">
                                        {{ $customer->phone ?: '—' }}
                                    </div>

                                </td>


                                <td>

                                    <div class="orders-number">
                                        {{ number_format($customer->orders_count) }}
                                    </div>

                                </td>


                                <td>

                                    <div class="customer-total">

                                        {{ number_format((int) ($customer->total_purchases ?? 0)) }}

                                        د.ع

                                    </div>

                                </td>


                                <td>

                                    <div class="customer-date">

                                        @if($customer->last_order_at)

                                            {{ \Carbon\Carbon::parse($customer->last_order_at)
                                                ->locale('ar')
                                                ->translatedFormat('j F Y')
                                            }}

                                        @else

                                            لا يوجد

                                        @endif

                                    </div>

                                </td>


                                <td>

                                    @if($customer->email_verified_at)

                                        <span class="customer-status active">
                                            نشط
                                        </span>

                                    @else

                                        <span class="customer-status inactive">
                                            غير نشط
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <div class="customer-actions">

                                        <button
                                            type="button"
                                            class="customer-action primary"
                                            onclick="openCustomerModal('{{ route('admin.customers.show', $customer) }}')"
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


            <!-- Pagination -->

            @if($customers->hasPages())

                <div class="customers-pagination">

                    {{ $customers->links() }}

                </div>

            @endif


        @else

            <div class="customers-empty">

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

        @endif

    </div>

</div>


<!-- Customer Details Modal -->

<div
    class="customer-modal-overlay"
    id="customerModal"
    aria-hidden="true"
>

    <div
        class="customer-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="customerModalTitle"
    >

        <div class="customer-modal-header">

            <div
                class="customer-modal-title"
                id="customerModalTitle"
            >
                تفاصيل العميل
            </div>

            <button
                type="button"
                class="customer-modal-close"
                onclick="closeCustomerModal()"
                aria-label="إغلاق"
            >
                ×
            </button>

        </div>


        <div
            class="customer-modal-body"
            id="customerModalBody"
        >

            <div class="customer-modal-loading">
                جاري تحميل بيانات العميل...
            </div>

        </div>

    </div>

</div>

@endsection


@section('scripts')

<script>

    /*
     * =========================================================
     * Customer Modal
     * =========================================================
     */

    async function openCustomerModal(url) {

        const modal =
            document.getElementById('customerModal');

        const body =
            document.getElementById('customerModalBody');


        body.innerHTML = `

            <div class="customer-modal-loading">
                جاري تحميل بيانات العميل...
            </div>

        `;


        modal.style.display = 'flex';

        modal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow = 'hidden';


        try {

            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }

            });


            if (!response.ok) {

                throw new Error(
                    'تعذر تحميل بيانات العميل'
                );

            }


            const data =
                await response.json();


            const customer =
                data.customer;


            const orders =
                data.orders || [];


            const statusText =
                customer.status === 'active'
                    ? 'نشط'
                    : 'غير نشط';


            const statusClass =
                customer.status === 'active'
                    ? 'active'
                    : 'inactive';


            let ordersHtml = '';


            if (orders.length) {

                ordersHtml = orders.map(order => {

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

                            ${escapeHtml(
                                customer.phone || 'لا يوجد هاتف'
                            )}

                        </div>

                    </div>

                </div>


                <div class="customer-detail-grid">

                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            رقم الهاتف
                        </div>

                        <div class="customer-detail-value">
                            ${escapeHtml(
                                customer.phone || 'لا يوجد'
                            )}
                        </div>

                    </div>


                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            البريد الإلكتروني
                        </div>

                        <div class="customer-detail-value">
                            ${escapeHtml(customer.email)}
                        </div>

                    </div>


                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            عدد الطلبات
                        </div>

                        <div class="customer-detail-value">

                            ${escapeHtml(
                                String(customer.orders_count)
                            )}

                            طلب

                        </div>

                    </div>


                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            إجمالي المشتريات
                        </div>

                        <div class="customer-detail-value">

                            ${escapeHtml(
                                customer.total_purchases
                            )}

                            د.ع

                        </div>

                    </div>


                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            آخر طلب
                        </div>

                        <div class="customer-detail-value">

                            ${escapeHtml(
                                customer.last_order || 'لا يوجد'
                            )}

                        </div>

                    </div>


                    <div class="customer-detail-box">

                        <div class="customer-detail-label">
                            الحالة
                        </div>

                        <div class="customer-detail-value">

                            <span class="customer-status ${statusClass}">
                                ${statusText}
                            </span>

                        </div>

                    </div>

                </div>


                <div class="customer-orders-title">
                    آخر الطلبات
                </div>


                <div class="customer-orders-list">

                    ${ordersHtml}

                </div>

            `;

        } catch (error) {

            body.innerHTML = `

                <div class="customer-modal-error">

                    تعذر تحميل بيانات العميل.
                    حاول مرة أخرى.

                </div>

            `;

            console.error(error);

        }

    }


    function closeCustomerModal() {

        const modal =
            document.getElementById('customerModal');


        modal.style.display = 'none';

        modal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow = '';

    }


    /*
     * =========================================================
     * Prevent closing by outside click
     * =========================================================
     */

    const customerModal =
        document.getElementById('customerModal');


    if (customerModal) {

        customerModal.addEventListener(
            'click',
            function(event) {

                if (event.target === this) {

                    event.stopPropagation();

                }

            }
        );

    }


    /*
     * =========================================================
     * ESC does not close modal
     * =========================================================
     */

    document.addEventListener(
        'keydown',
        function(event) {

            if (event.key === 'Escape') {

                const modal =
                    document.getElementById('customerModal');


                if (
                    modal &&
                    modal.style.display === 'flex'
                ) {

                    event.preventDefault();

                    event.stopPropagation();

                }

            }

        }
    );


    /*
     * =========================================================
     * Basic HTML escaping
     * =========================================================
     */

    function escapeHtml(value) {

        return String(value ?? '')

            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }


    /*
     * =========================================================
     * Automatic Search & Filters
     * =========================================================
     */

    (function () {

        const form =
            document.getElementById('customersFilterForm');

        const search =
            document.getElementById('customerSearch');

        const statusFilter =
            document.getElementById('customerStatusFilter');

        const ordersFilter =
            document.getElementById('customerOrdersFilter');


        if (!form) {
            return;
        }


        let searchTimer = null;


        /*
         * =====================================================
         * البحث تلقائياً أثناء الكتابة
         * =====================================================
         */

        if (search) {

            search.addEventListener(
                'input',
                function () {

                    clearTimeout(searchTimer);


                    searchTimer = setTimeout(
                        function () {

                            form.submit();

                        },
                        400
                    );

                }
            );


            /*
             * =================================================
             * بعد إعادة تحميل الصفحة
             * رجع التركيز لحقل البحث
             * =================================================
             */

            if (search.value.trim() !== '') {

                search.focus();


                /*
                 * خلي المؤشر بنهاية النص
                 */

                const length =
                    search.value.length;

                search.setSelectionRange(
                    length,
                    length
                );

            }

        }


        /*
         * =====================================================
         * فلتر الحالة
         * =====================================================
         */

        if (statusFilter) {

            statusFilter.addEventListener(
                'change',
                function () {

                    form.submit();

                }
            );

        }


        /*
         * =====================================================
         * فلتر الطلبات
         * =====================================================
         */

        if (ordersFilter) {

            ordersFilter.addEventListener(
                'change',
                function () {

                    form.submit();

                }
            );

        }

    })();

</script>

@endsection