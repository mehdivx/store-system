@extends('layouts.app')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    .product-page {
        direction: rtl;
        background: #f8fafc;
        min-height: 100vh;
        padding: 30px 0 70px;
    }

    .product-container {
        width: min(1180px, calc(100% - 32px));
        margin: 0 auto;
    }

    /* Breadcrumb */
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        font-size: 13px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .breadcrumb a {
        color: #64748b;
        text-decoration: none;
        transition: .2s;
    }

    .breadcrumb a:hover {
        color: #111827;
    }

    .breadcrumb .current {
        color: #111827;
        font-weight: 700;
    }

    /* Main product */
    .product-main {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 42px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, .04);
    }

    /* Gallery */
    .gallery {
        min-width: 0;
    }

    .main-image-wrapper {
        position: relative;
        height: 500px;
        background: #f8fafc;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        background: rgba(255, 255, 255, .95);
        color: #111827;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        z-index: 2;
        transition: .2s;
    }

    .gallery-nav:hover {
        background: #111827;
        color: #fff;
    }

    .gallery-prev {
        right: 14px;
    }

    .gallery-next {
        left: 14px;
    }

    .thumbnails {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 12px;
    }

    .thumbnail {
        height: 90px;
        border: 2px solid transparent;
        border-radius: 12px;
        overflow: hidden;
        background: #f8fafc;
        cursor: pointer;
        padding: 0;
        transition: .2s;
    }

    .thumbnail:hover {
        border-color: #cbd5e1;
    }

    .thumbnail.active {
        border-color: #111827;
    }

    .thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Product info */
    .product-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .product-category {
        display: inline-flex;
        width: fit-content;
        padding: 6px 11px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 13px;
    }

    .product-title {
        font-size: 32px;
        line-height: 1.35;
        color: #111827;
        margin: 0 0 18px;
        font-weight: 800;
    }

    .product-description {
        color: #64748b;
        font-size: 15px;
        line-height: 1.9;
        margin: 0 0 24px;
    }

    .price-box {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 18px 0;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 22px;
    }

    .current-price {
        font-size: 30px;
        font-weight: 900;
        color: #111827;
    }

    .old-price {
        color: #94a3b8;
        text-decoration: line-through;
        font-size: 16px;
    }

    .discount-badge {
        background: #111827;
        color: #fff;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 800;
    }

    .stock-status {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #15803d;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .stock-dot {
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
    }

    .features {
        display: grid;
        gap: 11px;
        margin-bottom: 26px;
    }

    .feature {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
        font-size: 14px;
    }

    .feature-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #334155;
        font-size: 13px;
    }

    .purchase-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: auto;
        flex-wrap: wrap;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        height: 48px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        overflow: hidden;
        background: #fff;
    }

    .quantity-btn {
        width: 42px;
        height: 100%;
        border: 0;
        background: #f8fafc;
        color: #111827;
        cursor: pointer;
        font-size: 18px;
        transition: .2s;
    }

    .quantity-btn:hover {
        background: #e2e8f0;
    }

    .quantity-value {
        width: 42px;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
        color: #111827;
    }

    .add-cart-large {
        flex: 1;
        min-width: 180px;
        height: 48px;
        border: 0;
        border-radius: 11px;
        background: #111827;
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .add-cart-large:hover {
        background: #000;
        transform: translateY(-1px);
    }

    .favorite-large {
        width: 48px;
        height: 48px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 11px;
        cursor: pointer;
        font-size: 22px;
        transition: .2s;
    }

    .favorite-large:hover,
    .favorite-large.active {
        color: #dc2626;
        border-color: #fecaca;
        background: #fff7f7;
    }

    .product-meta {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 22px;
    }

    .meta-item {
        padding: 12px;
        border-radius: 10px;
        background: #f8fafc;
    }

    .meta-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .meta-value {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    /* Details */
    .details-section {
        margin-top: 28px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
    }

    .details-tabs {
        display: flex;
        border-bottom: 1px solid #e5e7eb;
        padding: 0 24px;
        overflow-x: auto;
    }

    .detail-tab {
        position: relative;
        border: 0;
        background: transparent;
        color: #64748b;
        padding: 18px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .detail-tab.active {
        color: #111827;
    }

    .detail-tab.active::after {
        content: "";
        position: absolute;
        bottom: -1px;
        right: 20px;
        left: 20px;
        height: 2px;
        background: #111827;
        border-radius: 3px 3px 0 0;
    }

    .details-content {
        padding: 28px;
    }

    .tab-panel {
        display: none;
    }

    .tab-panel.active {
        display: block;
    }

    .tab-panel h3 {
        color: #111827;
        font-size: 18px;
        margin: 0 0 13px;
    }

    .tab-panel p {
        color: #64748b;
        font-size: 14px;
        line-height: 2;
        margin: 0;
    }

    .specifications {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .spec-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 16px;
        background: #f8fafc;
        border-radius: 10px;
    }

    .spec-row span:first-child {
        color: #94a3b8;
        font-size: 13px;
    }

    .spec-row span:last-child {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    /* Suspended reviews */
    .detail-tab.disabled {
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .detail-tab.disabled::after {
        display: none;
    }

    /* Related products */
    .related-section {
        margin-top: 28px;
    }

    .section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .section-heading h2 {
        margin: 0;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .related-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        transition: .2s;
    }

    .related-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
    }

    .related-image-link {
        display: block;
        text-decoration: none;
    }

    .related-image {
        height: 220px;
        background: #f8fafc;
        overflow: hidden;
        cursor: pointer;
    }

    .related-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: .3s;
    }

    .related-card:hover .related-image img {
        transform: scale(1.03);
    }

    .related-body {
        padding: 15px;
    }

    .related-body h3 {
        margin: 0 0 10px;
        color: #111827;
        font-size: 14px;
        font-weight: 800;
    }

    .related-body h3 a {
        color: inherit;
        text-decoration: none;
    }

    .related-price {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 13px;
    }

    .related-price strong {
        color: #111827;
        font-size: 15px;
    }

    .related-price span {
        color: #94a3b8;
        font-size: 12px;
        text-decoration: line-through;
    }

    .related-actions {
        display: flex;
        gap: 8px;
    }

    .related-cart-btn {
        flex: 1;
        height: 38px;
        border: 0;
        border-radius: 9px;
        background: #111827;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .related-cart-btn:hover {
        background: #000;
    }

    .related-favorite-btn {
        width: 38px;
        height: 38px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 9px;
        cursor: pointer;
        color: #64748b;
        font-size: 18px;
        transition: .2s;
    }

    .related-favorite-btn:hover,
    .related-favorite-btn.active {
        color: #dc2626;
        border-color: #fecaca;
        background: #fff7f7;
    }

    /* Toast */
    .product-toast {
        position: fixed;
        top: 90px;
        right: 24px;
        z-index: 9999;
        min-width: 310px;
        max-width: 390px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 18px 45px rgba(15, 23, 42, .14);
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        direction: rtl;
        opacity: 0;
        visibility: hidden;
        transform: translateX(30px);
        transition: .25s ease;
    }

    .product-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }

    .product-toast.success .product-toast-icon {
        background: #dcfce7;
        color: #15803d;
    }

    .product-toast.error .product-toast-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    .product-toast-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        flex-shrink: 0;
    }

    .product-toast-content {
        display: flex;
        flex-direction: column;
        gap: 3px;
        flex: 1;
    }

    .product-toast-content strong {
        font-size: 13px;
        color: #111827;
    }

    .product-toast-content span {
        font-size: 12px;
        color: #6b7280;
        line-height: 1.6;
    }

    .product-toast-close {
        border: 0;
        background: transparent;
        color: #9ca3af;
        font-size: 22px;
        cursor: pointer;
        line-height: 1;
        padding: 0;
    }

    .product-toast-close:hover {
        color: #111827;
    }

    /* Responsive */
    @media (max-width: 1000px) {
        .product-main {
            grid-template-columns: 1fr;
        }

        .related-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 650px) {
        .product-page {
            padding-top: 20px;
        }

        .product-container {
            width: min(100% - 20px, 1180px);
        }

        .product-main {
            padding: 15px;
            gap: 25px;
            border-radius: 15px;
        }

        .main-image-wrapper {
            height: 350px;
        }

        .product-title {
            font-size: 25px;
        }

        .current-price {
            font-size: 25px;
        }

        .product-meta {
            grid-template-columns: 1fr;
        }

        .purchase-row {
            display: grid;
            grid-template-columns: auto 1fr auto;
        }

        .add-cart-large {
            min-width: 0;
        }

        .details-tabs {
            padding: 0 8px;
        }

        .details-content {
            padding: 20px 15px;
        }

        .specifications {
            grid-template-columns: 1fr;
        }

        .related-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .related-image {
            height: 170px;
        }

        .related-body {
            padding: 11px;
        }

        .related-body h3 {
            font-size: 13px;
        }

        .product-toast {
            right: 12px;
            left: 12px;
            top: 75px;
            min-width: 0;
            max-width: none;
        }
    }

    @media (max-width: 430px) {
        .related-grid {
            grid-template-columns: 1fr;
        }

        .related-image {
            height: 220px;
        }

        .purchase-row {
            grid-template-columns: 1fr 1fr;
        }

        .quantity-control {
            grid-column: 1 / -1;
            justify-content: center;
        }

        .add-cart-large {
            width: 100%;
        }
    }
</style>

<div class="product-page">

    <div class="product-container">

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="/">الرئيسية</a>
            <span>‹</span>
            <a href="/products">المنتجات</a>
            <span>‹</span>
            <span class="current">سماعات لاسلكية</span>
        </div>

        <!-- Main Product -->
        <section class="product-main">

            <!-- Gallery -->
            <div class="gallery">

                <div class="main-image-wrapper">

                    <button type="button"
                            class="gallery-nav gallery-prev"
                            id="galleryPrev"
                            aria-label="الصورة السابقة">
                        ›
                    </button>

                    <img
                        id="mainProductImage"
                        class="main-image"
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=85"
                        alt="سماعات لاسلكية"
                    >

                    <button type="button"
                            class="gallery-nav gallery-next"
                            id="galleryNext"
                            aria-label="الصورة التالية">
                        ‹
                    </button>

                </div>

                <div class="thumbnails">

                    <button class="thumbnail active" type="button">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=300&q=80" alt="">
                    </button>

                    <button class="thumbnail" type="button">
                        <img src="https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=300&q=80" alt="">
                    </button>

                    <button class="thumbnail" type="button">
                        <img src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=300&q=80" alt="">
                    </button>

                    <button class="thumbnail" type="button">
                        <img src="https://images.unsplash.com/photo-1577174881658-0f30ed549adc?auto=format&fit=crop&w=300&q=80" alt="">
                    </button>

                </div>

            </div>

            <!-- Product Information -->
            <div class="product-info">

                <span class="product-category">إلكترونيات</span>

                <h1 class="product-title">
                    سماعات لاسلكية
                </h1>

                <p class="product-description">
                    سماعات لاسلكية عملية بتصميم عصري وصوت واضح
                    مناسبة للاستخدام اليومي والاستماع للموسيقى والمكالمات.
                </p>

                <div class="price-box">
                    <span class="current-price">35,000 د.ع</span>
                    <span class="old-price">44,000 د.ع</span>
                    <span class="discount-badge">-20%</span>
                </div>

                <div class="stock-status">
                    <span class="stock-dot"></span>
                    متوفر حالياً
                </div>

                <div class="features">

                    <div class="feature">
                        <span class="feature-icon">✓</span>
                        جودة صوت واضحة ونقية
                    </div>

                    <div class="feature">
                        <span class="feature-icon">✓</span>
                        اتصال لاسلكي سريع
                    </div>

                    <div class="feature">
                        <span class="feature-icon">✓</span>
                        تصميم مريح للاستخدام اليومي
                    </div>

                </div>

                <div class="purchase-row">

                    <div class="quantity-control">
                        <button type="button"
                                class="quantity-btn"
                                id="quantityPlus">
                            +
                        </button>

                        <span class="quantity-value" id="quantityValue">
                            1
                        </span>

                        <button type="button"
                                class="quantity-btn"
                                id="quantityMinus">
                            −
                        </button>
                    </div>

                    <button type="button"
                            class="add-cart-large"
                            id="mainAddCart">
                        أضف للسلة
                    </button>

                    <button type="button"
                            class="favorite-large"
                            id="mainFavorite"
                            aria-label="إضافة للمفضلة">
                        ♡
                    </button>

                </div>

                <div class="product-meta">

                    <div class="meta-item">
                        <span class="meta-label">رمز المنتج</span>
                        <span class="meta-value">PRD-001</span>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label">القسم</span>
                        <span class="meta-value">إلكترونيات</span>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label">الحالة</span>
                        <span class="meta-value">متوفر</span>
                    </div>

                </div>

            </div>

        </section>

        <!-- Details -->
        <section class="details-section">

            <div class="details-tabs">

                <button type="button"
                        class="detail-tab active"
                        data-tab="description">
                    تفاصيل المنتج
                </button>

                <button type="button"
                        class="detail-tab"
                        data-tab="specifications">
                    المواصفات
                </button>

                <!-- Reviews intentionally suspended -->
                <button type="button"
                        class="detail-tab disabled"
                        disabled
                        title="التقييمات غير متوفرة حالياً">
                    التقييمات
                </button>

            </div>

            <div class="details-content">

                <div class="tab-panel active" id="description">

                    <h3>عن المنتج</h3>

                    <p>
                        سماعات لاسلكية مصممة للاستخدام اليومي وتوفر
                        تجربة استماع مريحة وسهلة. تتميز بتصميم عملي
                        وحجم مناسب للاستخدام أثناء التنقل والعمل والدراسة.
                    </p>

                </div>

                <div class="tab-panel" id="specifications">

                    <div class="specifications">

                        <div class="spec-row">
                            <span>نوع الاتصال</span>
                            <span>Bluetooth</span>
                        </div>

                        <div class="spec-row">
                            <span>نوع الاستخدام</span>
                            <span>يومي</span>
                        </div>

                        <div class="spec-row">
                            <span>التصميم</span>
                            <span>لاسلكي</span>
                        </div>

                        <div class="spec-row">
                            <span>الشحن</span>
                            <span>USB</span>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Related Products -->
        <section class="related-section">

            <div class="section-heading">

                <div>
                    <h2>منتجات مشابهة</h2>
                    <p>منتجات قد تناسبك أيضاً</p>
                </div>

            </div>

            <div class="related-grid">

                <!-- Product 3 -->
                <article class="related-card">

                    <a href="/products/3"
                       class="related-image-link">

                        <div class="related-image">

                            <img
                                src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=85"
                                alt="ساعة ذكية"
                            >

                        </div>

                    </a>

                    <div class="related-body">

                        <h3>
                            <a href="/products/3">
                                ساعة ذكية
                            </a>
                        </h3>

                        <div class="related-price">
                            <strong>75,000 د.ع</strong>
                            <span>100,000 د.ع</span>
                        </div>

                        <div class="related-actions">

                            <button type="button"
                                    class="related-cart-btn"
                                    data-product-name="ساعة ذكية">
                                أضف للسلة
                            </button>

                            <button type="button"
                                    class="related-favorite-btn"
                                    data-product-name="ساعة ذكية"
                                    aria-label="إضافة ساعة ذكية للمفضلة">
                                ♡
                            </button>

                        </div>

                    </div>

                </article>

                <!-- Product 5 -->
                <article class="related-card">

                    <a href="/products/5"
                       class="related-image-link">

                        <div class="related-image">

                            <img
                                src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?auto=format&fit=crop&w=700&q=85"
                                alt="حامل هاتف مكتبي"
                            >

                        </div>

                    </a>

                    <div class="related-body">

                        <h3>
                            <a href="/products/5">
                                حامل هاتف مكتبي
                            </a>
                        </h3>

                        <div class="related-price">
                            <strong>18,000 د.ع</strong>
                            <span>20,000 د.ع</span>
                        </div>

                        <div class="related-actions">

                            <button type="button"
                                    class="related-cart-btn"
                                    data-product-name="حامل هاتف مكتبي">
                                أضف للسلة
                            </button>

                            <button type="button"
                                    class="related-favorite-btn"
                                    data-product-name="حامل هاتف مكتبي"
                                    aria-label="إضافة حامل الهاتف للمفضلة">
                                ♡
                            </button>

                        </div>

                    </div>

                </article>

                <!-- Product 13 -->
                <article class="related-card">

                    <a href="/products/13"
                       class="related-image-link">

                        <div class="related-image">

                            <img
                                src="https://images.unsplash.com/photo-1600080972464-8e5f35f63d08?auto=format&fit=crop&w=700&q=85"
                                alt="يد تحكم لاسلكية"
                            >

                        </div>

                    </a>

                    <div class="related-body">

                        <h3>
                            <a href="/products/13">
                                يد تحكم لاسلكية
                            </a>
                        </h3>

                        <div class="related-price">
                            <strong>48,000 د.ع</strong>
                            <span>53,000 د.ع</span>
                        </div>

                        <div class="related-actions">

                            <button type="button"
                                    class="related-cart-btn"
                                    data-product-name="يد تحكم لاسلكية">
                                أضف للسلة
                            </button>

                            <button type="button"
                                    class="related-favorite-btn"
                                    data-product-name="يد تحكم لاسلكية"
                                    aria-label="إضافة يد التحكم للمفضلة">
                                ♡
                            </button>

                        </div>

                    </div>

                </article>

                <!-- Product 7 -->
                <article class="related-card">

                    <a href="/products/7"
                       class="related-image-link">

                        <div class="related-image">

                            <img
                                src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=700&q=85"
                                alt="شاشة مكتبية"
                            >

                        </div>

                    </a>

                    <div class="related-body">

                        <h3>
                            <a href="/products/7">
                                شاشة مكتبية
                            </a>
                        </h3>

                        <div class="related-price">
                            <strong>180,000 د.ع</strong>
                            <span>220,000 د.ع</span>
                        </div>

                        <div class="related-actions">

                            <button type="button"
                                    class="related-cart-btn"
                                    data-product-name="شاشة مكتبية">
                                أضف للسلة
                            </button>

                            <button type="button"
                                    class="related-favorite-btn"
                                    data-product-name="شاشة مكتبية"
                                    aria-label="إضافة الشاشة للمفضلة">
                                ♡
                            </button>

                        </div>

                    </div>

                </article>

            </div>

        </section>

    </div>

</div>

<!-- Toast -->
<div id="productToast"
     class="product-toast"
     role="status"
     aria-live="polite">

    <div class="product-toast-icon"
         id="productToastIcon">
        ✓
    </div>

    <div class="product-toast-content">

        <strong id="productToastTitle">
            تمت العملية
        </strong>

        <span id="productToastMessage">
            تمت العملية بنجاح
        </span>

    </div>

    <button type="button"
            class="product-toast-close"
            id="productToastClose"
            aria-label="إغلاق">
        ×
    </button>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================
       Toast
    ========================= */

    const toast = document.getElementById('productToast');
    const toastIcon = document.getElementById('productToastIcon');
    const toastTitle = document.getElementById('productToastTitle');
    const toastMessage = document.getElementById('productToastMessage');
    const toastClose = document.getElementById('productToastClose');

    let toastTimer;

    function showProductToast(type, title, message) {

        clearTimeout(toastTimer);

        toast.classList.remove('success', 'error');
        toast.classList.add(type, 'show');

        toastIcon.textContent = type === 'success' ? '✓' : '!';
        toastTitle.textContent = title;
        toastMessage.textContent = message;

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3000);
    }

    toastClose.addEventListener('click', function () {
        clearTimeout(toastTimer);
        toast.classList.remove('show');
    });


    /* =========================
       Quantity
    ========================= */

    const quantityValue = document.getElementById('quantityValue');
    const quantityPlus = document.getElementById('quantityPlus');
    const quantityMinus = document.getElementById('quantityMinus');

    let quantity = 1;

    quantityPlus.addEventListener('click', function () {

        if (quantity < 99) {
            quantity++;
            quantityValue.textContent = quantity;
        }

    });

    quantityMinus.addEventListener('click', function () {

        if (quantity > 1) {
            quantity--;
            quantityValue.textContent = quantity;
        }

    });


    /* =========================
       Main Add To Cart
    ========================= */

    const mainAddCart = document.getElementById('mainAddCart');

    mainAddCart.addEventListener('click', function () {

        showProductToast(
            'success',
            'تمت الإضافة للسلة',
            'تمت إضافة سماعات لاسلكية × ' + quantity + ' إلى سلة التسوق'
        );

    });


    /* =========================
       Main Favorite
    ========================= */

    const mainFavorite = document.getElementById('mainFavorite');

    mainFavorite.addEventListener('click', function () {

        const active = this.classList.toggle('active');

        this.textContent = active ? '♥' : '♡';

        if (active) {

            showProductToast(
                'success',
                'تمت الإضافة للمفضلة',
                'تمت إضافة سماعات لاسلكية إلى المفضلة'
            );

        } else {

            showProductToast(
                'success',
                'تمت الإزالة من المفضلة',
                'تمت إزالة سماعات لاسلكية من المفضلة'
            );

        }

    });


    /* =========================
       Related Products Cart
    ========================= */

    document.querySelectorAll('.related-cart-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const productName = this.dataset.productName || 'المنتج';

            showProductToast(
                'success',
                'تمت الإضافة للسلة',
                'تمت إضافة ' + productName + ' × 1 إلى سلة التسوق'
            );

        });

    });


    /* =========================
       Related Products Favorite
    ========================= */

    document.querySelectorAll('.related-favorite-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const productName = this.dataset.productName || 'المنتج';
            const active = this.classList.toggle('active');

            this.textContent = active ? '♥' : '♡';

            if (active) {

                showProductToast(
                    'success',
                    'تمت الإضافة للمفضلة',
                    'تمت إضافة ' + productName + ' إلى المفضلة'
                );

            } else {

                showProductToast(
                    'success',
                    'تمت الإزالة من المفضلة',
                    'تمت إزالة ' + productName + ' من المفضلة'
                );

            }

        });

    });


    /* =========================
       Gallery
    ========================= */

    const mainImage = document.getElementById('mainProductImage');
    const thumbnails = Array.from(document.querySelectorAll('.thumbnail'));

    let currentImage = 0;

    const galleryImages = thumbnails.map(function (thumbnail) {
        return thumbnail.querySelector('img').src;
    });

    function changeGalleryImage(index) {

        if (!galleryImages.length) {
            return;
        }

        if (index < 0) {
            index = galleryImages.length - 1;
        }

        if (index >= galleryImages.length) {
            index = 0;
        }

        currentImage = index;

        mainImage.src = galleryImages[currentImage];

        thumbnails.forEach(function (thumbnail, i) {
            thumbnail.classList.toggle(
                'active',
                i === currentImage
            );
        });

    }

    thumbnails.forEach(function (thumbnail, index) {

        thumbnail.addEventListener('click', function () {
            changeGalleryImage(index);
        });

    });

    document.getElementById('galleryPrev').addEventListener(
        'click',
        function () {
            changeGalleryImage(currentImage - 1);
        }
    );

    document.getElementById('galleryNext').addEventListener(
        'click',
        function () {
            changeGalleryImage(currentImage + 1);
        }
    );


    /* =========================
       Product Details Tabs
       Reviews are intentionally
       disabled and unavailable
    ========================= */

    const detailTabs = document.querySelectorAll(
        '.detail-tab:not(.disabled)'
    );

    const tabPanels = document.querySelectorAll('.tab-panel');

    detailTabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            const target = this.dataset.tab;

            detailTabs.forEach(function (item) {
                item.classList.remove('active');
            });

            tabPanels.forEach(function (panel) {
                panel.classList.remove('active');
            });

            this.classList.add('active');

            const targetPanel = document.getElementById(target);

            if (targetPanel) {
                targetPanel.classList.add('active');
            }

        });

    });

});
</script>

@endsection
