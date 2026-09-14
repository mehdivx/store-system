@extends('admin.layout')

@section('title', 'إدارة المخزون')
@section('page-title', 'إدارة المخزون')
@section('page-description', 'تابع مستويات المخزون وحدّث كميات المنتجات بسهولة')

@section('styles')
<style>
    .inventory-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    /* =========================
       Stats
    ========================= */

    .inventory-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .inventory-stat {
        background: #fff;
        border: 1px solid #e9ebef;
        border-radius: 16px;
        padding: 19px 20px;
        transition: .2s ease;
    }

    .inventory-stat:hover {
        border-color: #dfe3e8;
        transform: translateY(-1px);
    }

    .inventory-stat-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .inventory-stat-label {
        color: #737b87;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .inventory-stat-value {
        color: #151922;
        font-size: 25px;
        line-height: 1;
        font-weight: 800;
    }

    .inventory-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f6f7f9;
        font-size: 19px;
    }

    /* =========================
       Toolbar
    ========================= */

    .inventory-toolbar {
        background: #fff;
        border: 1px solid #e9ebef;
        border-radius: 16px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .inventory-search {
        position: relative;
        flex: 1;
    }

    .inventory-search input {
        width: 100%;
        height: 43px;
        border: 1px solid #e0e3e8;
        border-radius: 10px;
        padding: 0 42px 0 14px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #20242c;
        background: #fafbfc;
        transition: .2s;
        box-sizing: border-box;
    }

    .inventory-search input:focus {
        background: #fff;
        border-color: #b9bec7;
    }

    .inventory-search-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ba1aa;
        font-size: 18px;
        pointer-events: none;
    }

    .inventory-filter {
        height: 43px;
        min-width: 155px;
        border: 1px solid #e0e3e8;
        border-radius: 10px;
        padding: 0 12px;
        background: #fafbfc;
        color: #454b55;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        cursor: pointer;
    }

    .inventory-reset {
        height: 43px;
        padding: 0 15px;
        border: 1px solid #e0e3e8;
        border-radius: 10px;
        background: #fff;
        color: #555c67;
        font-family: inherit;
        font-size: 13px;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .inventory-reset:hover {
        background: #f7f8fa;
    }

    /* =========================
       Table Card
    ========================= */

    .inventory-table-card {
        background: #fff;
        border: 1px solid #e9ebef;
        border-radius: 16px;
        overflow: hidden;
    }

    .inventory-table-header {
        padding: 19px 21px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #edf0f3;
    }

    .inventory-table-title {
        color: #151922;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .inventory-table-description {
        color: #8a919b;
        font-size: 12px;
    }

    .inventory-table-count {
        background: #f5f6f8;
        color: #68707b;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 920px;
    }

    .inventory-table th {
        background: #fafbfc;
        color: #8a919b;
        font-size: 11px;
        font-weight: 700;
        padding: 12px 20px;
        text-align: right;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f3;
    }

    .inventory-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f2f5;
        color: #424852;
        font-size: 13px;
        vertical-align: middle;
    }

    .inventory-table tbody tr {
        transition: background .18s ease;
    }

    .inventory-table tbody tr:hover {
        background: #fafbfc;
    }

    .inventory-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* =========================
       Product
    ========================= */

    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 250px;
    }

    .product-image {
        width: 46px;
        height: 46px;
        border: 1px solid #eceef1;
        border-radius: 11px;
        background: #f7f8fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .product-name {
        color: #171b22;
        font-size: 13px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .product-sku {
        color: #9aa1aa;
        font-size: 11px;
        direction: ltr;
        text-align: right;
    }

    .category-name {
        color: #606772;
        font-size: 12px;
    }

    /* =========================
       Stock
    ========================= */

    .stock-box {
        width: 150px;
    }

    .stock-top {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 7px;
    }

    .stock-number {
        color: #171b22;
        font-size: 14px;
        font-weight: 800;
    }

    .stock-unit {
        color: #9aa1aa;
        font-size: 10px;
        margin-right: 3px;
    }

    .stock-bar {
        width: 100%;
        height: 5px;
        border-radius: 20px;
        background: #edf0f2;
        overflow: hidden;
    }

    .stock-bar-fill {
        height: 100%;
        border-radius: inherit;
        background: #31363f;
        transition: width .25s ease;
    }

    .stock-bar-fill.low {
        background: #a77919;
    }

    .stock-bar-fill.out {
        background: #b94a4a;
    }

    /* =========================
       Status
    ========================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-available {
        color: #367052;
        background: #f0f7f3;
    }

    .status-available .status-dot {
        background: #5c9b76;
    }

    .status-low {
        color: #8a681f;
        background: #fbf7eb;
    }

    .status-low .status-dot {
        background: #bd8d27;
    }

    .status-out {
        color: #9a4747;
        background: #fbf0f0;
    }

    .status-out .status-dot {
        background: #be6060;
    }

    /* =========================
       Actions
    ========================= */

    .stock-actions {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 6px;
    }

    .stock-action-btn {
        height: 32px;
        min-width: 32px;
        border: 1px solid #e0e3e7;
        border-radius: 8px;
        background: #fff;
        color: #555c66;
        cursor: pointer;
        font-family: inherit;
        font-size: 15px;
        transition: .18s;
    }

    .stock-action-btn:hover {
        background: #f7f8fa;
        border-color: #cfd3d9;
    }

.stock-action-btn.main {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    height: 32px !important;
    min-height: 32px !important;
    max-height: 32px !important;

    min-width: 52px !important;
    padding: 0 10px !important;

    font-size: 11px !important;
    font-weight: 700 !important;
    line-height: 1 !important;

    margin: 0 !important;
    box-sizing: border-box !important;
}

    /* =========================
       Empty
    ========================= */

    .empty-inventory {
        display: none;
        text-align: center;
        padding: 70px 20px;
    }

    .empty-inventory-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #f5f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        font-size: 25px;
    }

    .empty-inventory-title {
        color: #343942;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .empty-inventory-text {
        color: #969ca5;
        font-size: 12px;
    }

    /* =========================
       Modal
    ========================= */

    .inventory-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 18, 24, .52);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }

    .inventory-modal.show {
        display: flex;
    }

    .inventory-modal-box {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border-radius: 17px;
        box-shadow: 0 24px 70px rgba(0,0,0,.18);
        overflow: hidden;
    }

    .inventory-modal-header {
        padding: 17px 19px;
        border-bottom: 1px solid #edf0f3;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .inventory-modal-title {
        color: #171b22;
        font-size: 15px;
        font-weight: 800;
    }

    .inventory-modal-close {
        width: 33px;
        height: 33px;
        border: 0;
        border-radius: 8px;
        background: #f4f5f7;
        color: #555b65;
        cursor: pointer;
        font-size: 19px;
        line-height: 1;
    }

    .inventory-modal-close:hover {
        background: #e9ebee;
    }

    .inventory-modal-body {
        padding: 19px;
    }

    .modal-product {
        display: flex;
        align-items: center;
        gap: 11px;
        background: #f8f9fa;
        border: 1px solid #edf0f2;
        border-radius: 11px;
        padding: 11px;
        margin-bottom: 18px;
    }

    .modal-product-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid #eceef1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .modal-product-name {
        color: #171b22;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .modal-product-stock {
        color: #8b929b;
        font-size: 11px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        color: #4b525d;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .form-input {
        width: 100%;
        height: 43px;
        border: 1px solid #dfe2e6;
        border-radius: 9px;
        padding: 0 12px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #aeb4bc;
    }

    .modal-submit {
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 9px;
        background: #171b22;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .modal-submit:hover {
        background: #252a32;
    }

    .modal-submit:disabled {
        opacity: .65;
        cursor: wait;
    }

    /* =========================
       Toast
    ========================= */

    .inventory-toast {
        position: fixed;
        left: 24px;
        bottom: 24px;
        background: #171b22;
        color: #fff;
        padding: 11px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: .22s;
        z-index: 10000;
    }

    .inventory-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* =========================
       Responsive
    ========================= */

    @media (max-width: 1100px) {
        .inventory-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .inventory-stats {
            grid-template-columns: 1fr;
        }

        .inventory-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .inventory-search {
            width: 100%;
        }

        .inventory-filter,
        .inventory-reset {
            width: 100%;
        }

        .inventory-table-header {
            align-items: flex-start;
        }

        .inventory-toast {
            left: 15px;
            right: 15px;
            bottom: 15px;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="inventory-page">

    {{-- Stats --}}
    <div class="inventory-stats">

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">إجمالي المنتجات</div>
                    <div class="inventory-stat-value" id="totalProducts">8</div>
                </div>
                <div class="inventory-stat-icon">📦</div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">متوفر</div>
                    <div class="inventory-stat-value" id="availableProducts">5</div>
                </div>
                <div class="inventory-stat-icon">✓</div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">مخزون منخفض</div>
                    <div class="inventory-stat-value" id="lowProducts">2</div>
                </div>
                <div class="inventory-stat-icon">!</div>
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-inner">
                <div>
                    <div class="inventory-stat-label">نافد</div>
                    <div class="inventory-stat-value" id="outProducts">1</div>
                </div>
                <div class="inventory-stat-icon">×</div>
            </div>
        </div>

    </div>

    {{-- Toolbar --}}
    <div class="inventory-toolbar">

        <div class="inventory-search">
            <input
                type="text"
                id="inventorySearch"
                placeholder="ابحث باسم المنتج أو SKU..."
            >
            <span class="inventory-search-icon">⌕</span>
        </div>

        <select id="stockFilter" class="inventory-filter">
            <option value="all">كل حالات المخزون</option>
            <option value="available">متوفر</option>
            <option value="low">مخزون منخفض</option>
            <option value="out">نافد</option>
        </select>

        <select id="categoryFilter" class="inventory-filter">
            <option value="all">كل الأقسام</option>
            <option value="إلكترونيات">إلكترونيات</option>
            <option value="ملابس">ملابس</option>
            <option value="إكسسوارات">إكسسوارات</option>
            <option value="المنزل">المنزل</option>
            <option value="ألعاب">ألعاب</option>
        </select>

        <button type="button" class="inventory-reset" id="resetInventory">
            إعادة ضبط
        </button>

    </div>

    {{-- Table --}}
    <div class="inventory-table-card">

        <div class="inventory-table-header">

            <div>
                <div class="inventory-table-title">مخزون المنتجات</div>
                <div class="inventory-table-description">
                    راقب الكميات وحالة المخزون لكل منتج
                </div>
            </div>

            <div class="inventory-table-count" id="visibleCount">
                8 منتجات
            </div>

        </div>

        <div class="table-wrapper">

            <table class="inventory-table" id="inventoryTable">

                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>القسم</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>

                <tbody id="inventoryBody">

                    @php
                        $inventoryProducts = [
                            [
                                'name' => 'سماعات لاسلكية',
                                'sku' => 'WH-001',
                                'category' => 'إلكترونيات',
                                'stock' => 3,
                                'icon' => '🎧'
                            ],
                            [
                                'name' => 'حذاء رياضي',
                                'sku' => 'SH-002',
                                'category' => 'ملابس',
                                'stock' => 28,
                                'icon' => '👟'
                            ],
                            [
                                'name' => 'ساعة ذكية',
                                'sku' => 'WT-003',
                                'category' => 'إكسسوارات',
                                'stock' => 7,
                                'icon' => '⌚'
                            ],
                            [
                                'name' => 'حقيبة عملية',
                                'sku' => 'BG-004',
                                'category' => 'إكسسوارات',
                                'stock' => 5,
                                'icon' => '🎒'
                            ],
                            [
                                'name' => 'حامل هاتف مكتبي',
                                'sku' => 'PH-005',
                                'category' => 'إلكترونيات',
                                'stock' => 9,
                                'icon' => '📱'
                            ],
                            [
                                'name' => 'منتج منزلي عملي',
                                'sku' => 'HM-006',
                                'category' => 'المنزل',
                                'stock' => 0,
                                'icon' => '🧴'
                            ],
                            [
                                'name' => 'شاشة مكتبية',
                                'sku' => 'MN-007',
                                'category' => 'إلكترونيات',
                                'stock' => 16,
                                'icon' => '🖥️'
                            ],
                            [
                                'name' => 'تيشيرت عصري',
                                'sku' => 'TS-008',
                                'category' => 'ملابس',
                                'stock' => 12,
                                'icon' => '👕'
                            ]
                        ];
                    @endphp

                    @foreach($inventoryProducts as $product)

                        <tr
                            data-name="{{ $product['name'] }}"
                            data-sku="{{ $product['sku'] }}"
                            data-category="{{ $product['category'] }}"
                            data-stock="{{ $product['stock'] }}"
                        >

                            <td>
                                <div class="product-info">

                                    <div class="product-image">
                                        {{ $product['icon'] }}
                                    </div>

                                    <div>
                                        <div class="product-name">
                                            {{ $product['name'] }}
                                        </div>

                                        <div class="product-sku">
                                            {{ $product['sku'] }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="category-name">
                                    {{ $product['category'] }}
                                </span>
                            </td>

                            <td>
                                <div class="stock-box">

                                    <div class="stock-top">
                                        <div>
                                            <span class="stock-number">
                                                {{ $product['stock'] }}
                                            </span>
                                            <span class="stock-unit">قطعة</span>
                                        </div>
                                    </div>

                                    <div class="stock-bar">
                                        <div class="stock-bar-fill"></div>
                                    </div>

                                </div>
                            </td>

                            <td class="status-cell"></td>

                            <td>

                                <div class="stock-actions">

                                    <button
                                        type="button"
                                        class="stock-action-btn"
                                        onclick="quickStock(this, -1)"
                                        title="تقليل"
                                    >
                                        −
                                    </button>

                                    <button
                                        type="button"
                                        class="stock-action-btn"
                                        onclick="quickStock(this, 1)"
                                        title="زيادة"
                                    >
                                        +
                                    </button>

                                    <button
                                        type="button"
                                        class="stock-action-btn main"
                                        onclick="openStockModal(this)"
                                    >
                                        تعديل
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="empty-inventory" id="emptyInventory">
            <div class="empty-inventory-icon">📦</div>

            <div class="empty-inventory-title">
                ماكو منتجات مطابقة
            </div>

            <div class="empty-inventory-text">
                جرب تغير البحث أو الفلاتر
            </div>
        </div>

    </div>

</div>


{{-- Modal --}}
<div class="inventory-modal" id="stockModal">

    <div class="inventory-modal-box">

        <div class="inventory-modal-header">

            <div class="inventory-modal-title">
                تعديل المخزون
            </div>

            <button
                type="button"
                class="inventory-modal-close"
                id="closeStockModal"
            >
                ×
            </button>

        </div>

        <div class="inventory-modal-body">

            <div class="modal-product">

                <div class="modal-product-icon" id="modalProductIcon">
                    📦
                </div>

                <div>
                    <div class="modal-product-name" id="modalProductName">
                        المنتج
                    </div>

                    <div class="modal-product-stock">
                        المخزون الحالي:
                        <strong id="modalCurrentStock">0</strong>
                        قطعة
                    </div>
                </div>

            </div>

            <div class="form-group">

                <label class="form-label" for="newStock">
                    الكمية الجديدة
                </label>

                <input
                    type="number"
                    id="newStock"
                    class="form-input"
                    min="0"
                    step="1"
                >

            </div>

            <button
                type="button"
                class="modal-submit"
                id="saveStock"
            >
                حفظ الكمية
            </button>

        </div>

    </div>

</div>

<div class="inventory-toast" id="inventoryToast"></div>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const rows = Array.from(
        document.querySelectorAll('#inventoryBody tr')
    );

    const searchInput = document.getElementById('inventorySearch');
    const stockFilter = document.getElementById('stockFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const resetButton = document.getElementById('resetInventory');

    const inventoryTable = document.getElementById('inventoryTable');
    const emptyInventory = document.getElementById('emptyInventory');
    const visibleCount = document.getElementById('visibleCount');

    const totalProducts = document.getElementById('totalProducts');
    const availableProducts = document.getElementById('availableProducts');
    const lowProducts = document.getElementById('lowProducts');
    const outProducts = document.getElementById('outProducts');

    const modal = document.getElementById('stockModal');
    const closeModalButton = document.getElementById('closeStockModal');

    const modalProductName = document.getElementById('modalProductName');
    const modalProductIcon = document.getElementById('modalProductIcon');
    const modalCurrentStock = document.getElementById('modalCurrentStock');
    const newStockInput = document.getElementById('newStock');
    const saveStockButton = document.getElementById('saveStock');

    let selectedRow = null;


    function getStatus(stock) {

        stock = Number(stock);

        if (stock <= 0) {
            return 'out';
        }

        if (stock <= 5) {
            return 'low';
        }

        return 'available';
    }


    function getStatusHTML(status) {

        if (status === 'out') {
            return `
                <span class="status-badge status-out">
                    <span class="status-dot"></span>
                    نافد
                </span>
            `;
        }

        if (status === 'low') {
            return `
                <span class="status-badge status-low">
                    <span class="status-dot"></span>
                    مخزون منخفض
                </span>
            `;
        }

        return `
            <span class="status-badge status-available">
                <span class="status-dot"></span>
                متوفر
            </span>
        `;
    }


    function updateRow(row) {

        const stock = Number(row.dataset.stock);
        const status = getStatus(stock);

        const stockNumber = row.querySelector('.stock-number');
        const statusCell = row.querySelector('.status-cell');
        const bar = row.querySelector('.stock-bar-fill');

        stockNumber.textContent = stock;
        statusCell.innerHTML = getStatusHTML(status);

        let percentage = Math.min((stock / 30) * 100, 100);

        if (stock === 0) {
            percentage = 0;
        }

        bar.style.width = percentage + '%';

        bar.classList.remove('low', 'out');

        if (status === 'low') {
            bar.classList.add('low');
        }

        if (status === 'out') {
            bar.classList.add('out');
        }
    }


    function updateStats() {

        let available = 0;
        let low = 0;
        let out = 0;

        rows.forEach(row => {

            const status = getStatus(
                Number(row.dataset.stock)
            );

            if (status === 'available') {
                available++;
            }

            if (status === 'low') {
                low++;
            }

            if (status === 'out') {
                out++;
            }
        });

        totalProducts.textContent = rows.length;
        availableProducts.textContent = available;
        lowProducts.textContent = low;
        outProducts.textContent = out;
    }


    function applyFilters() {

        const search = searchInput.value
            .trim()
            .toLowerCase();

        const stockStatus = stockFilter.value;
        const category = categoryFilter.value;

        let visible = 0;

        rows.forEach(row => {

            const name = row.dataset.name.toLowerCase();
            const sku = row.dataset.sku.toLowerCase();

            const rowCategory = row.dataset.category;

            const stock = Number(row.dataset.stock);

            const status = getStatus(stock);

            const matchesSearch =
                name.includes(search) ||
                sku.includes(search);

            const matchesStatus =
                stockStatus === 'all' ||
                stockStatus === status;

            const matchesCategory =
                category === 'all' ||
                category === rowCategory;

            const show =
                matchesSearch &&
                matchesStatus &&
                matchesCategory;

            row.style.display = show ? '' : 'none';

            if (show) {
                visible++;
            }
        });

        visibleCount.textContent =
            visible + ' منتجات';

        if (visible === 0) {

            inventoryTable.style.display = 'none';
            emptyInventory.style.display = 'block';

        } else {

            inventoryTable.style.display = '';
            emptyInventory.style.display = 'none';

        }
    }


    function showToast(message) {

        const toast =
            document.getElementById('inventoryToast');

        toast.textContent = message;

        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }


    window.quickStock = function (button, amount) {

        const row = button.closest('tr');

        if (!row) {
            return;
        }

        let stock = Number(row.dataset.stock);

        stock += amount;

        if (stock < 0) {
            stock = 0;
        }

        row.dataset.stock = stock;

        updateRow(row);
        updateStats();
        applyFilters();

        showToast('تم تحديث المخزون');
    };


    window.openStockModal = function (button) {

        selectedRow = button.closest('tr');

        if (!selectedRow) {
            return;
        }

        const stock =
            Number(selectedRow.dataset.stock);

        const name =
            selectedRow.dataset.name;

        const icon =
            selectedRow
                .querySelector('.product-image')
                .textContent
                .trim();

        modalProductName.textContent = name;
        modalProductIcon.textContent = icon;
        modalCurrentStock.textContent = stock;
        newStockInput.value = stock;

        modal.classList.add('show');

        setTimeout(() => {
            newStockInput.focus();
        }, 50);
    };


    closeModalButton.addEventListener(
        'click',
        function () {

            modal.classList.remove('show');

            selectedRow = null;
        }
    );


    saveStockButton.addEventListener(
        'click',
        function () {

            if (!selectedRow) {
                return;
            }

            const value =
                Number(newStockInput.value);

            if (
                !Number.isInteger(value) ||
                value < 0
            ) {

                showToast('أدخل كمية صحيحة');

                return;
            }

            saveStockButton.disabled = true;
            saveStockButton.textContent =
                'جاري الحفظ...';

            setTimeout(() => {

                selectedRow.dataset.stock = value;

                updateRow(selectedRow);
                updateStats();
                applyFilters();

                modal.classList.remove('show');

                selectedRow = null;

                saveStockButton.disabled = false;
                saveStockButton.textContent =
                    'حفظ الكمية';

                showToast(
                    'تم تحديث كمية المخزون بنجاح'
                );

            }, 450);
        }
    );


    searchInput.addEventListener(
        'input',
        applyFilters
    );

    stockFilter.addEventListener(
        'change',
        applyFilters
    );

    categoryFilter.addEventListener(
        'change',
        applyFilters
    );


    resetButton.addEventListener(
        'click',
        function () {

            searchInput.value = '';
            stockFilter.value = 'all';
            categoryFilter.value = 'all';

            applyFilters();
        }
    );


    // لا تغلق النافذة عند الضغط خارجها
    modal.addEventListener(
        'click',
        function (event) {

            if (event.target === modal) {
                event.stopPropagation();
            }
        }
    );


    // لا تغلق النافذة بزر ESC
    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                modal.classList.contains('show')
            ) {
                event.preventDefault();
            }
        }
    );


    rows.forEach(row => {
        updateRow(row);
    });

    updateStats();
    applyFilters();

});
</script>
@endsection