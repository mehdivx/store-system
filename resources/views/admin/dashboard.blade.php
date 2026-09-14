@extends('admin.layout')

@section('title', 'لوحة التحكم')

@section('page-title', 'لوحة التحكم')

@section('page-description', 'نظرة سريعة على أداء متجرك')

@section('styles')

<style>

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        position: relative;
        overflow: hidden;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-title {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .stat-value {
        color: #111827;
        font-size: 26px;
        font-weight: 800;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .stat-change {
        margin-top: 12px;
        font-size: 12px;
        color: #16a34a;
    }

    .stat-change.neutral {
        color: #6b7280;
    }

    .dashboard-columns {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(300px, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
    }

    .panel-header {
        min-height: 68px;
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .panel-header h2 {
        font-size: 16px;
        color: #111827;
    }

    .panel-header p {
        margin-top: 5px;
        font-size: 12px;
        color: #6b7280;
    }

    .panel-link {
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
    }

    .panel-body {
        padding: 20px;
    }

    /* Sales */

    .sales-summary {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .sales-total {
        font-size: 25px;
        font-weight: 800;
        color: #111827;
    }

    .sales-period {
        color: #6b7280;
        font-size: 12px;
        margin-top: 5px;
    }

    .chart {
        height: 230px;
        display: flex;
        align-items: flex-end;
        gap: 12px;
        padding: 15px 5px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .chart-column {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }

    .chart-bar {
        width: min(42px, 75%);
        min-height: 10px;
        background: #2563eb;
        border-radius: 7px 7px 0 0;
        transition: height 0.4s ease;
    }

    .chart-label {
        color: #6b7280;
        font-size: 11px;
    }

    /* Orders */

    .order-list {
        display: flex;
        flex-direction: column;
    }

    .order-item {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid #f0f1f3;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .order-number {
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .order-customer {
        margin-top: 5px;
        color: #6b7280;
        font-size: 12px;
    }

    .order-price {
        text-align: left;
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .order-date {
        margin-top: 5px;
        color: #9ca3af;
        font-size: 11px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        margin-top: 8px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .status.new {
        background: #eff6ff;
        color: #2563eb;
    }

    .status.processing {
        background: #fff7ed;
        color: #ea580c;
    }

    .status.shipping {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .status.delivered {
        background: #f0fdf4;
        color: #16a34a;
    }

    /* Bottom */

    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    /* Products */

    .product-row {
        display: grid;
        grid-template-columns: 44px 1fr auto;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #f0f1f3;
    }

    .product-row:last-child {
        border-bottom: 0;
    }

    .product-image {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .product-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }

    .product-sales {
        margin-top: 4px;
        font-size: 11px;
        color: #6b7280;
    }

    .product-revenue {
        font-size: 12px;
        font-weight: 800;
        color: #111827;
    }

    /* Inventory */

    .inventory-row {
        padding: 14px 0;
        border-bottom: 1px solid #f0f1f3;
    }

    .inventory-row:last-child {
        border-bottom: 0;
    }

    .inventory-top {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 9px;
    }

    .inventory-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }

    .inventory-count {
        font-size: 11px;
        font-weight: 700;
        color: #dc2626;
    }

    .inventory-progress {
        height: 7px;
        background: #f3f4f6;
        border-radius: 99px;
        overflow: hidden;
    }

    .inventory-progress span {
        display: block;
        height: 100%;
        background: #dc2626;
        border-radius: inherit;
    }

    .inventory-note {
        margin-top: 7px;
        font-size: 11px;
        color: #9ca3af;
    }

    /* Responsive */

    @media (max-width: 1150px) {

        .dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-columns {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 700px) {

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .chart {
            gap: 6px;
        }

        .chart-bar {
            width: 60%;
        }

        .panel-header {
            padding: 16px;
        }

        .panel-body {
            padding: 16px;
        }

        .order-item {
            padding: 14px 16px;
        }

    }

</style>

@endsection


@section('content')

    <!-- Statistics -->

    <div class="dashboard-grid">

        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        إجمالي المبيعات
                    </div>

                    <div class="stat-value">
                        2,485,000
                    </div>

                </div>

                <div class="stat-icon">
                    د.ع
                </div>

            </div>

            <div class="stat-change">
                ↑ 12.5% مقارنة بالشهر السابق
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        إجمالي الطلبات
                    </div>

                    <div class="stat-value">
                        128
                    </div>

                </div>

                <div class="stat-icon">
                    ▤
                </div>

            </div>

            <div class="stat-change">
                ↑ 8.2% مقارنة بالشهر السابق
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        العملاء
                    </div>

                    <div class="stat-value">
                        864
                    </div>

                </div>

                <div class="stat-icon">
                    ♙
                </div>

            </div>

            <div class="stat-change">
                ↑ 5.4% مقارنة بالشهر السابق
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-top">

                <div>

                    <div class="stat-title">
                        المنتجات
                    </div>

                    <div class="stat-value">
                        76
                    </div>

                </div>

                <div class="stat-icon">
                    □
                </div>

            </div>

            <div class="stat-change neutral">
                8 منتجات منخفضة المخزون
            </div>

        </div>

    </div>


    <!-- Sales + Orders -->

    <div class="dashboard-columns">

        <!-- Sales -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        المبيعات
                    </h2>

                    <p>
                        أداء المبيعات خلال آخر 7 أيام
                    </p>

                </div>

                <a href="/admin/orders" class="panel-link">
                    عرض الطلبات
                </a>

            </div>


            <div class="panel-body">

                <div class="sales-summary">

                    <div>

                        <div class="sales-total">
                            785,000 د.ع
                        </div>

                        <div class="sales-period">
                            إجمالي المبيعات هذا الأسبوع
                        </div>

                    </div>

                </div>


                <div class="chart">

                    <div class="chart-column">
                        <div class="chart-bar" style="height:45%;"></div>
                        <div class="chart-label">السبت</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:65%;"></div>
                        <div class="chart-label">الأحد</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:52%;"></div>
                        <div class="chart-label">الاثنين</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:78%;"></div>
                        <div class="chart-label">الثلاثاء</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:60%;"></div>
                        <div class="chart-label">الأربعاء</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:88%;"></div>
                        <div class="chart-label">الخميس</div>
                    </div>

                    <div class="chart-column">
                        <div class="chart-bar" style="height:72%;"></div>
                        <div class="chart-label">الجمعة</div>
                    </div>

                </div>

            </div>

        </div>


        <!-- Latest Orders -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        آخر الطلبات
                    </h2>

                    <p>
                        أحدث الطلبات في المتجر
                    </p>

                </div>

                <a href="/admin/orders" class="panel-link">
                    الكل
                </a>

            </div>


            <div class="order-list">

                <div class="order-item">

                    <div>

                        <div class="order-number">
                            #ST-482731
                        </div>

                        <div class="order-customer">
                            أحمد محمد
                        </div>

                        <span class="status new">
                            جديد
                        </span>

                    </div>

                    <div>

                        <div class="order-price">
                            205,000 د.ع
                        </div>

                        <div class="order-date">
                            اليوم
                        </div>

                    </div>

                </div>


                <div class="order-item">

                    <div>

                        <div class="order-number">
                            #ST-391842
                        </div>

                        <div class="order-customer">
                            علي حسن
                        </div>

                        <span class="status processing">
                            قيد التجهيز
                        </span>

                    </div>

                    <div>

                        <div class="order-price">
                            135,000 د.ع
                        </div>

                        <div class="order-date">
                            أمس
                        </div>

                    </div>

                </div>


                <div class="order-item">

                    <div>

                        <div class="order-number">
                            #ST-275416
                        </div>

                        <div class="order-customer">
                            محمد علي
                        </div>

                        <span class="status shipping">
                            قيد التوصيل
                        </span>

                    </div>

                    <div>

                        <div class="order-price">
                            320,000 د.ع
                        </div>

                        <div class="order-date">
                            منذ يومين
                        </div>

                    </div>

                </div>


                <div class="order-item">

                    <div>

                        <div class="order-number">
                            #ST-184205
                        </div>

                        <div class="order-customer">
                            مصطفى كريم
                        </div>

                        <span class="status delivered">
                            تم التسليم
                        </span>

                    </div>

                    <div>

                        <div class="order-price">
                            75,000 د.ع
                        </div>

                        <div class="order-date">
                            منذ 3 أيام
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Products + Inventory -->

    <div class="bottom-grid">

        <!-- Best Selling -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        الأكثر مبيعًا
                    </h2>

                    <p>
                        المنتجات الأعلى مبيعًا
                    </p>

                </div>

                <a href="/admin/products" class="panel-link">
                    المنتجات
                </a>

            </div>


            <div class="panel-body">

                <div class="product-row">

                    <div class="product-image">
                        🎧
                    </div>

                    <div>

                        <div class="product-name">
                            سماعات لاسلكية
                        </div>

                        <div class="product-sales">
                            42 عملية بيع
                        </div>

                    </div>

                    <div class="product-revenue">
                        1,470,000 د.ع
                    </div>

                </div>


                <div class="product-row">

                    <div class="product-image">
                        ⌚
                    </div>

                    <div>

                        <div class="product-name">
                            ساعة ذكية
                        </div>

                        <div class="product-sales">
                            31 عملية بيع
                        </div>

                    </div>

                    <div class="product-revenue">
                        2,325,000 د.ع
                    </div>

                </div>


                <div class="product-row">

                    <div class="product-image">
                        👟
                    </div>

                    <div>

                        <div class="product-name">
                            حذاء رياضي
                        </div>

                        <div class="product-sales">
                            27 عملية بيع
                        </div>

                    </div>

                    <div class="product-revenue">
                        1,215,000 د.ع
                    </div>

                </div>


                <div class="product-row">

                    <div class="product-image">
                        🎒
                    </div>

                    <div>

                        <div class="product-name">
                            حقيبة عملية
                        </div>

                        <div class="product-sales">
                            19 عملية بيع
                        </div>

                    </div>

                    <div class="product-revenue">
                        532,000 د.ع
                    </div>

                </div>

            </div>

        </div>


        <!-- Low Inventory -->

        <div class="panel">

            <div class="panel-header">

                <div>

                    <h2>
                        مخزون منخفض
                    </h2>

                    <p>
                        منتجات تحتاج إلى إعادة تخزين
                    </p>

                </div>

                <a href="/admin/inventory" class="panel-link">
                    إدارة المخزون
                </a>

            </div>


            <div class="panel-body">

                <div class="inventory-row">

                    <div class="inventory-top">

                        <div class="inventory-name">
                            سماعات لاسلكية
                        </div>

                        <div class="inventory-count">
                            3 قطع
                        </div>

                    </div>

                    <div class="inventory-progress">
                        <span style="width:18%;"></span>
                    </div>

                    <div class="inventory-note">
                        المخزون منخفض جدًا
                    </div>

                </div>


                <div class="inventory-row">

                    <div class="inventory-top">

                        <div class="inventory-name">
                            ساعة ذكية
                        </div>

                        <div class="inventory-count">
                            7 قطع
                        </div>

                    </div>

                    <div class="inventory-progress">
                        <span style="width:35%;"></span>
                    </div>

                    <div class="inventory-note">
                        المخزون منخفض
                    </div>

                </div>


                <div class="inventory-row">

                    <div class="inventory-top">

                        <div class="inventory-name">
                            حامل هاتف مكتبي
                        </div>

                        <div class="inventory-count">
                            9 قطع
                        </div>

                    </div>

                    <div class="inventory-progress">
                        <span style="width:42%;"></span>
                    </div>

                    <div class="inventory-note">
                        المخزون منخفض
                    </div>

                </div>


                <div class="inventory-row">

                    <div class="inventory-top">

                        <div class="inventory-name">
                            حقيبة عملية
                        </div>

                        <div class="inventory-count">
                            5 قطع
                        </div>

                    </div>

                    <div class="inventory-progress">
                        <span style="width:25%;"></span>
                    </div>

                    <div class="inventory-note">
                        المخزون منخفض جدًا
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection