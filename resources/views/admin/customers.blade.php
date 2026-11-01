
@extends('admin.layout')

@section('title', 'العملاء')

@section('page-title', 'العملاء')

@section('page-description', 'إدارة ومتابعة عملاء المتجر')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/customers.css') }}">
@endsection

@section('content')

<div class="customers-page">

    {{-- Stats --}}
    <div class="customers-stats">

        <div class="customer-stat">
            <div class="customer-stat-icon">👥</div>
            <div>
                <div class="customer-stat-label">إجمالي العملاء</div>
                <div class="customer-stat-value">
                    {{ number_format($stats['total']) }}
                </div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">🟢</div>
            <div>
                <div class="customer-stat-label">عملاء نشطون</div>
                <div class="customer-stat-value">
                    {{ number_format($stats['active']) }}
                </div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">🛒</div>
            <div>
                <div class="customer-stat-label">عملاء اشتروا اليوم</div>
                <div class="customer-stat-value">
                    {{ number_format($stats['bought_today']) }}
                </div>
            </div>
        </div>

        <div class="customer-stat">
            <div class="customer-stat-icon">⭐</div>
            <div>
                <div class="customer-stat-label">عملاء متكررون</div>
                <div class="customer-stat-value">
                    {{ number_format($stats['repeat']) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Search & Filters --}}
    <form
        method="GET"
        action="{{ route('admin.customers.index') }}"
        class="customers-toolbar"
        id="customersFilterForm"
    >

        <div class="customers-search">
            <span class="customers-search-icon">⌕</span>

            <input
                type="text"
                name="q"
                id="customerSearch"
                value="{{ $filters['q'] }}"
                placeholder="ابحث بالاسم أو الهاتف أو البريد..."
                autocomplete="off"
                aria-label="البحث عن العملاء"
            >
        </div>

        <select
            class="customers-filter"
            name="status"
            id="customerStatusFilter"
            aria-label="فلترة حسب حالة العميل"
        >
            <option value="">كل العملاء</option>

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
            aria-label="فلترة حسب الطلبات"
        >
            <option value="">كل العملاء</option>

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

    {{-- Customers Table --}}
    <div class="customers-table-card">

        <div class="customers-table-header">
            <div class="customers-table-title">جميع العملاء</div>

            <div class="customers-count">
                عدد النتائج:
                <span>{{ number_format($customers->total()) }}</span>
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
                                                ->translatedFormat('j F Y') }}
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
                                            onclick="openCustomerModal({{ Illuminate\Support\Js::from(route('admin.customers.show', $customer)) }})"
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

            {{-- Pagination --}}
            @if($customers->hasPages())
                <div class="customers-pagination">
                    {{ $customers->withQueryString()->links() }}
                </div>
            @endif

        @else

            <div class="customers-empty">
                <div class="customers-empty-icon">📭</div>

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

{{-- Customer Details Modal --}}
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
    <script src="{{ asset('js/admin/customers.js') }}" defer></script>
@endsection
