@extends('layouts.app')

@section('content')

<div class="order-details-page">

    <!-- Header -->
    <div class="page-header">

        <div>
            <span class="header-badge">طلباتي</span>

            <h1>تفاصيل الطلب</h1>

            <p>
                تفاصيل الطلب
                <strong>#ST-482731</strong>
            </p>
        </div>

        <a href="/orders" class="back-link">
            ← العودة إلى طلباتي
        </a>

    </div>


    <!-- Order Status -->
    <div class="status-card">

        <div class="status-header">

            <div>
                <span>حالة الطلب</span>
                <h2>قيد التوصيل</h2>
            </div>

            <div class="status-icon">
                🚚
            </div>

        </div>


        <div class="timeline">

            <div class="timeline-item completed">

                <div class="timeline-dot">
                    ✓
                </div>

                <div>
                    <strong>تم تأكيد الطلب</strong>
                    <span>12 سبتمبر 2026 - 10:20 ص</span>
                </div>

            </div>


            <div class="timeline-item completed">

                <div class="timeline-dot">
                    ✓
                </div>

                <div>
                    <strong>قيد التجهيز</strong>
                    <span>12 سبتمبر 2026 - 11:05 ص</span>
                </div>

            </div>


            <div class="timeline-item active">

                <div class="timeline-dot">
                    ●
                </div>

                <div>
                    <strong>قيد التوصيل</strong>
                    <span>الطلب في طريقه إليك</span>
                </div>

            </div>


            <div class="timeline-item">

                <div class="timeline-dot">
                    4
                </div>

                <div>
                    <strong>تم التسليم</strong>
                    <span>بانتظار التسليم</span>
                </div>

            </div>

        </div>

    </div>


    <!-- Products -->
    <section class="details-section">

        <div class="section-title">
            <h2>المنتجات</h2>
            <span>3 منتجات</span>
        </div>


        <div class="products-card">

            <div class="product-row">

                <div class="product-image">
                    🎧
                </div>

                <div class="product-info">

                    <h3>سماعات لاسلكية</h3>

                    <span>
                        الكمية: 1
                    </span>

                </div>

                <strong class="product-price">
                    35,000 د.ع
                </strong>

            </div>


            <div class="product-row">

                <div class="product-image">
                    👟
                </div>

                <div class="product-info">

                    <h3>حذاء رياضي</h3>

                    <span>
                        الكمية: 1
                    </span>

                </div>

                <strong class="product-price">
                    45,000 د.ع
                </strong>

            </div>


            <div class="product-row">

                <div class="product-image">
                    ⌚
                </div>

                <div class="product-info">

                    <h3>ساعة ذكية</h3>

                    <span>
                        الكمية: 1
                    </span>

                </div>

                <strong class="product-price">
                    75,000 د.ع
                </strong>

            </div>

        </div>

    </section>


    <!-- Order Summary -->
    <section class="details-section">

        <div class="section-title">
            <h2>ملخص الطلب</h2>
        </div>


        <div class="summary-card">

            <div class="summary-row">
                <span>المجموع الفرعي</span>
                <strong>155,000 د.ع</strong>
            </div>

            <div class="summary-row">
                <span>التوصيل</span>
                <strong>5,000 د.ع</strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row total">
                <span>الإجمالي</span>
                <strong>160,000 د.ع</strong>
            </div>

        </div>

    </section>


    <!-- Delivery Information -->
    <section class="details-section">

        <div class="section-title">
            <h2>معلومات التوصيل</h2>
        </div>


        <div class="delivery-grid">

            <div class="info-card">

                <div class="info-icon">
                    📍
                </div>

                <div>
                    <span>عنوان التوصيل</span>

                    <strong>
                        البصرة - الجزائر
                    </strong>

                    <p>
                        شارع 14 تموز، قرب المستشفى
                    </p>
                </div>

            </div>


            <div class="info-card">

                <div class="info-icon">
                    💵
                </div>

                <div>
                    <span>طريقة الدفع</span>

                    <strong>
                        الدفع عند الاستلام
                    </strong>

                    <p>
                        يتم الدفع عند استلام الطلب
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- Customer Information -->
    <section class="details-section">

        <div class="section-title">
            <h2>معلومات العميل</h2>
        </div>


        <div class="customer-card">

            <div>
                <span>الاسم</span>
                <strong>محمد</strong>
            </div>

            <div>
                <span>رقم الهاتف</span>
                <strong dir="ltr">07700000000</strong>
            </div>

            <div>
                <span>تاريخ الطلب</span>
                <strong>12 سبتمبر 2026</strong>
            </div>

        </div>

    </section>


    <!-- Actions -->
    <div class="order-actions">

        <a href="/orders" class="secondary-btn">
            العودة إلى الطلبات
        </a>

    </div>

</div>


<style>

    * {
        box-sizing: border-box;
    }


    .order-details-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        direction: rtl;
    }


    /* Header */

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
    }

    .header-badge {
        display: inline-flex;
        padding: 7px 14px;
        border-radius: 50px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .page-header h1 {
        margin: 0 0 7px;
        color: #111827;
        font-size: 31px;
        font-weight: 800;
    }

    .page-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .page-header p strong {
        color: #374151;
        direction: ltr;
        display: inline-block;
    }

    .back-link {
        color: #4f46e5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }


    /* Status */

    .status-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 35px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04);
    }

    .status-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 25px;
        border-bottom: 1px solid #f0f0f0;
    }

    .status-header span {
        color: #9ca3af;
        font-size: 12px;
    }

    .status-header h2 {
        margin: 5px 0 0;
        color: #2563eb;
        font-size: 21px;
    }

    .status-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: #eff6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }


    /* Timeline */

    .timeline {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding-top: 28px;
    }

    .timeline-item {
        position: relative;
        flex: 1;
        text-align: center;
    }

    .timeline-item:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 15px;
        right: calc(50% + 22px);
        width: calc(100% - 44px);
        height: 2px;
        background: #e5e7eb;
    }

    .timeline-item.completed:not(:last-child)::after {
        background: #6366f1;
    }

    .timeline-dot {
        width: 31px;
        height: 31px;
        border-radius: 50%;
        background: #f3f4f6;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 12px;
        font-weight: 800;
        position: relative;
        z-index: 2;
    }

    .timeline-item.completed .timeline-dot {
        background: #6366f1;
        color: white;
    }

    .timeline-item.active .timeline-dot {
        background: #2563eb;
        color: white;
        box-shadow: 0 0 0 6px #dbeafe;
    }

    .timeline-item strong {
        display: block;
        color: #374151;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .timeline-item.active strong {
        color: #2563eb;
    }

    .timeline-item span {
        display: block;
        color: #9ca3af;
        font-size: 10px;
        line-height: 1.5;
    }


    /* Sections */

    .details-section {
        margin-bottom: 32px;
    }

    .section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .section-title h2 {
        margin: 0;
        color: #111827;
        font-size: 20px;
    }

    .section-title span {
        color: #9ca3af;
        font-size: 13px;
    }


    /* Products */

    .products-card,
    .summary-card,
    .customer-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 0 22px;
        box-shadow: 0 7px 25px rgba(15, 23, 42, 0.03);
    }

    .product-row {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 18px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .product-row:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 62px;
        height: 62px;
        border-radius: 15px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .product-info {
        flex: 1;
    }

    .product-info h3 {
        margin: 0 0 6px;
        color: #111827;
        font-size: 15px;
    }

    .product-info span {
        color: #9ca3af;
        font-size: 12px;
    }

    .product-price {
        color: #374151;
        font-size: 14px;
        white-space: nowrap;
    }


    /* Summary */

    .summary-card {
        padding: 22px;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 9px 0;
        color: #6b7280;
        font-size: 14px;
    }

    .summary-row strong {
        color: #374151;
    }

    .summary-divider {
        height: 1px;
        background: #e5e7eb;
        margin: 10px 0;
    }

    .summary-row.total {
        padding-top: 15px;
        color: #111827;
        font-size: 16px;
    }

    .summary-row.total strong {
        color: #4f46e5;
        font-size: 19px;
    }


    /* Delivery */

    .delivery-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .info-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 17px;
        padding: 20px;
    }

    .info-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .info-card div:last-child {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .info-card span {
        color: #9ca3af;
        font-size: 11px;
    }

    .info-card strong {
        color: #374151;
        font-size: 14px;
    }

    .info-card p {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.6;
    }


    /* Customer */

    .customer-card {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding: 22px;
    }

    .customer-card div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .customer-card span {
        color: #9ca3af;
        font-size: 11px;
    }

    .customer-card strong {
        color: #374151;
        font-size: 14px;
    }


    /* Actions */

    .order-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 35px;
    }

    .secondary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        border-radius: 11px;
        border: 1px solid #d1d5db;
        color: #374151;
        background: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s;
    }

    .secondary-btn:hover {
        border-color: #6366f1;
        color: #4f46e5;
    }


    /* Responsive */

    @media (max-width: 700px) {

        .order-details-page {
            padding: 30px 15px 60px;
        }

        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h1 {
            font-size: 27px;
        }

        .timeline {
            flex-direction: column;
            gap: 18px;
            padding-right: 5px;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: right;
        }

        .timeline-item:not(:last-child)::after {
            top: 31px;
            right: 15px;
            width: 2px;
            height: calc(100% + 18px);
        }

        .timeline-dot {
            margin: 0;
            flex-shrink: 0;
        }

        .timeline-item span {
            text-align: right;
        }

        .delivery-grid {
            grid-template-columns: 1fr;
        }

        .customer-card {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 480px) {

        .status-card {
            padding: 18px;
        }

        .products-card {
            padding: 0 15px;
        }

        .product-row {
            gap: 12px;
        }

        .product-image {
            width: 52px;
            height: 52px;
            font-size: 22px;
        }

        .product-price {
            font-size: 12px;
        }

    }

</style>

@endsection