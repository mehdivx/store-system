@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

<style>
    /* =========================
       HERO
    ========================= */

    .hero {
        position: relative;
        padding: 85px 0 95px;
        background:
            radial-gradient(circle at 82% 35%, rgba(99, 102, 241, 0.10), transparent 30%),
            radial-gradient(circle at 15% 80%, rgba(34, 197, 94, 0.06), transparent 25%),
            linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
        overflow: hidden;
    }

    .hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.06);
        top: -230px;
        right: -120px;
        filter: blur(8px);
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(34, 197, 94, 0.04);
        bottom: -180px;
        left: -100px;
        filter: blur(10px);
    }

    .hero-container {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 60px;
        align-items: center;
    }

    .hero-content {
        direction: rtl;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(229, 231, 235, 0.9);
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 24px;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
        backdrop-filter: blur(10px);
    }

    .hero-badge span {
        position: relative;
        width: 9px;
        height: 9px;
        background: #22c55e;
        border-radius: 50%;
    }

    .hero-badge span::after {
        content: "";
        position: absolute;
        inset: -4px;
        border: 1px solid rgba(34, 197, 94, 0.35);
        border-radius: 50%;
        animation: heroPulse 2s infinite;
    }

    @keyframes heroPulse {
        0% {
            transform: scale(0.8);
            opacity: 1;
        }

        70% {
            transform: scale(1.5);
            opacity: 0;
        }

        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .hero h1 {
        max-width: 650px;
        font-size: 54px;
        line-height: 1.2;
        color: #111827;
        margin: 0 0 22px;
        font-weight: 900;
        letter-spacing: -1.5px;
    }

    .hero-title-highlight {
        display: inline-block;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-description {
        color: #6b7280;
        font-size: 18px;
        line-height: 1.95;
        max-width: 600px;
        margin-bottom: 32px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        margin-bottom: 32px;
        flex-wrap: wrap;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 52px;
        padding: 0 23px;
        border-radius: 13px;
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
        transition: 0.25s ease;
    }

    .hero-btn-primary {
        background: #111827;
        color: white;
        box-shadow: 0 12px 25px rgba(17, 24, 39, 0.15);
    }

    .hero-btn-primary:hover {
        background: #1f2937;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 16px 30px rgba(17, 24, 39, 0.20);
    }

    .hero-btn-secondary {
        background: rgba(255, 255, 255, 0.9);
        color: #111827;
        border: 1px solid #e5e7eb;
    }

    .hero-btn-secondary:hover {
        background: white;
        color: #111827;
        transform: translateY(-3px);
        border-color: #d1d5db;
    }

    .hero-btn-arrow {
        font-size: 17px;
        transition: transform 0.25s ease;
    }

    .hero-btn:hover .hero-btn-arrow {
        transform: translateX(-4px);
    }

    .hero-benefits {
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        color: #4b5563;
        font-size: 14px;
    }

    .hero-benefit {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hero-benefit-icon {
        width: 28px;
        height: 28px;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
    }

    .hero-showcase {
        position: relative;
        min-height: 450px;
        display: flex;
        justify-content: center;
        align-items: center;
        direction: rtl;
    }

    .hero-showcase::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.11);
        filter: blur(45px);
    }

    .offer-card {
        width: 360px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 28px;
        padding: 16px;
        box-shadow:
            0 30px 75px rgba(15, 23, 42, 0.13),
            0 8px 25px rgba(15, 23, 42, 0.06);
        position: relative;
        direction: rtl;
        backdrop-filter: blur(15px);
        animation: heroFloat 5s ease-in-out infinite;
    }

    @keyframes heroFloat {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    .offer-image {
        position: relative;
        height: 250px;
        background:
            radial-gradient(circle at center, rgba(99, 102, 241, 0.13), transparent 42%),
            linear-gradient(145deg, #f8fafc, #eef2ff);
        border-radius: 21px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 88px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .offer-image::before {
        content: "";
        position: absolute;
        width: 155px;
        height: 155px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.08);
    }

    .offer-image-icon {
        position: relative;
        z-index: 2;
        font-size: 88px;
        filter: drop-shadow(0 14px 18px rgba(15, 23, 42, 0.12));
    }

    .offer-label {
        color: #9ca3af;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .offer-card h3 {
        margin: 0 0 11px;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .offer-prices {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .offer-new-price {
        font-size: 24px;
        font-weight: 900;
        color: #111827;
    }

    .offer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 17px;
        padding-top: 14px;
        border-top: 1px solid #f0f0f0;
    }

    .offer-status {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #16a34a;
        font-size: 11px;
        font-weight: 700;
    }

    .offer-status span {
        width: 7px;
        height: 7px;
        background: #22c55e;
        border-radius: 50%;
    }

    .offer-mini-btn {
        padding: 8px 13px;
        border-radius: 9px;
        background: #111827;
        color: white;
        font-size: 11px;
        font-weight: 700;
    }

    .floating-card {
        position: absolute;
        background: rgba(255, 255, 255, 0.94);
        padding: 13px 16px;
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
        display: flex;
        align-items: center;
        gap: 10px;
        direction: rtl;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        backdrop-filter: blur(12px);
    }

    .floating-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
        border-radius: 9px;
        font-size: 16px;
    }

    .floating-card:first-of-type {
        right: -5px;
        top: 35px;
        animation: floatingOne 4s ease-in-out infinite;
    }

    .floating-card:last-of-type {
        left: -5px;
        bottom: 35px;
        animation: floatingTwo 4.5s ease-in-out infinite;
    }

    @keyframes floatingOne {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-7px);
        }
    }

    @keyframes floatingTwo {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(7px);
        }
    }

    /* =========================
       GENERAL SECTIONS
    ========================= */

    .store-section {
        padding: 70px 0;
    }

    .store-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        direction: rtl;
    }

    .section-heading h2 {
        margin: 0;
        color: #111827;
        font-size: 28px;
        font-weight: 800;
    }

    .view-all {
        text-decoration: none;
        color: #374151;
        font-size: 14px;
        font-weight: 700;
    }

    .view-all:hover {
        color: #111827;
    }

    /* =========================
       SLIDER
    ========================= */

    .slider-wrapper {
        position: relative;
    }

    .slider {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 5px 2px 20px;
        scroll-behavior: smooth;
        scrollbar-width: none;
        cursor: grab;
        -webkit-overflow-scrolling: touch;
        user-select: none;
    }

    .slider::-webkit-scrollbar {
        display: none;
    }

    .slider.dragging {
        cursor: grabbing;
        scroll-behavior: auto;
    }

    /* =========================
       CATEGORY CARDS
    ========================= */

    .category-card {
        flex: 0 0 250px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        justify-content: space-between;
        direction: rtl;
        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease,
            background 0.2s ease;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .category-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .category-text h3 {
        margin: 0 0 5px;
        font-size: 17px;
        color: #111827;
    }

    .category-text span {
        color: #9ca3af;
        font-size: 13px;
    }

    .category-arrow {
        color: #9ca3af;
        font-size: 18px;
    }

    /* =========================
       PRODUCT CARDS
    ========================= */

    .product-card {
        flex: 0 0 250px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
        position: relative;
        direction: rtl;
        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
    }

    .product-image {
        height: 245px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
        position: relative;
        cursor: pointer;
    }

    .product-discount {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #ef4444;
        color: white;
        padding: 6px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 700;
        pointer-events: none;
    }

    .favorite-btn {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: white;
        color: #6b7280;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        font-size: 17px;
        transition: 0.2s ease;
        z-index: 3;
    }

    .favorite-btn:hover {
        color: #ef4444;
        transform: scale(1.05);
    }

    .product-content {
        padding: 18px;
    }

    .product-category {
        font-size: 12px;
        color: #9ca3af;
        margin-bottom: 7px;
    }

    .product-title {
        font-size: 17px;
        color: #111827;
        margin: 0 0 9px;
        font-weight: 700;
        line-height: 1.5;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #f59e0b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .product-rating span {
        color: #9ca3af;
    }

    .product-price {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 15px;
    }

    .new-price {
        font-size: 20px;
        font-weight: 800;
        color: #111827;
    }

    .old-price {
        font-size: 13px;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .add-cart-btn {
        width: 100%;
        border: none;
        background: #111827;
        color: white;
        padding: 12px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        transition: 0.2s ease;
    }

    .add-cart-btn:hover {
        background: #1f2937;
    }

    /* =========================
       SLIDER ARROWS
    ========================= */

    .slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        background: white;
        color: #111827;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.1);
        cursor: pointer;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: 0.2s ease;
    }

    .slider-arrow:hover {
        background: #111827;
        color: white;
    }

    .slider-arrow-prev {
        right: -18px;
    }

    .slider-arrow-next {
        left: -18px;
    }

    /* =========================
       TOAST NOTIFICATIONS
    ========================= */

    .store-toast {
        position: fixed;
        top: 90px;
        right: 24px;
        z-index: 99999;
        min-width: 280px;
        max-width: 360px;
        padding: 15px 17px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-right: 4px solid #22c55e;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.14);
        display: flex;
        align-items: center;
        gap: 12px;
        direction: rtl;
        opacity: 0;
        visibility: hidden;
        transform: translateX(30px);
        transition: all 0.3s ease;
    }

    .store-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }

    .store-toast.error {
        border-right-color: #ef4444;
    }

    .store-toast-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #dcfce7;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 900;
        flex-shrink: 0;
    }

    .store-toast.error .store-toast-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    .store-toast-text {
        color: #1f2937;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1000px) {
        .hero-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .hero-content {
            text-align: center;
        }

        .hero-description {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons,
        .hero-benefits {
            justify-content: center;
        }

        .hero-showcase {
            min-height: 400px;
        }

        .category-card {
            flex-basis: 230px;
        }

        .product-card {
            flex-basis: 230px;
        }
    }

    @media (max-width: 700px) {
        .hero {
            padding: 50px 0 60px;
        }

        .hero h1 {
            font-size: 36px;
        }

        .hero-description {
            font-size: 16px;
        }

        .offer-card {
            width: 310px;
        }

        .offer-image {
            height: 220px;
        }

        .floating-card {
            display: none;
        }

        .store-section {
            padding: 50px 0;
        }

        .section-heading h2 {
            font-size: 24px;
        }

        .category-card {
            flex-basis: 210px;
        }

        .product-card {
            flex-basis: 210px;
        }

        .product-image {
            height: 210px;
        }

        .slider-arrow {
            display: none;
        }

        .store-toast {
            right: 15px;
            left: 15px;
            top: 75px;
            min-width: auto;
            max-width: none;
        }
    }

    @media (max-width: 450px) {
        .hero h1 {
            font-size: 31px;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .hero-btn {
            width: 100%;
        }

        .hero-showcase {
            min-height: 350px;
        }

        .offer-card {
            width: 100%;
        }

        .category-card {
            flex-basis: 205px;
        }

        .product-card {
            flex-basis: 205px;
        }
    }
</style>


{{-- =========================
     TOAST
========================= --}}

<div class="store-toast" id="storeToast">
    <div class="store-toast-icon" id="storeToastIcon">✓</div>

    <div class="store-toast-text" id="storeToastText">
        تمت العملية بنجاح
    </div>
</div>


{{-- =========================
     HERO
========================= --}}

<section class="hero">

    <div class="hero-container">

        <div class="hero-content">

            <div class="hero-badge">
                <span></span>
                منتجات مختارة بعناية
            </div>

            <h1>
                تسوق بطريقة
                <br>

                <span class="hero-title-highlight">
                    أسهل وأذكى
                </span>
            </h1>

            <p class="hero-description">
                اكتشف مجموعة مميزة من المنتجات المختارة بعناية
                واحصل على تجربة تسوق سهلة ومريحة في مكان واحد
            </p>

            <div class="hero-buttons">

                <a href="/products" class="hero-btn hero-btn-primary">
                    تسوق الآن
                    <span class="hero-btn-arrow">←</span>
                </a>

                <a href="/categories" class="hero-btn hero-btn-secondary">
                    استكشف الأقسام
                    <span class="hero-btn-arrow">←</span>
                </a>

            </div>

            <div class="hero-benefits">

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">✓</div>
                    منتجات مضمونة
                </div>

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">✓</div>
                    أسعار منافسة
                </div>

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">✓</div>
                    توصيل سريع
                </div>

            </div>

        </div>


        <div class="hero-showcase">

            <div class="offer-card">

                <div class="offer-image">
                    <div class="offer-image-icon">
                        🛍️
                    </div>
                </div>

                <div class="offer-label">
                    تشكيلة مميزة
                </div>

                <h3>
                    اكتشف منتجاتنا
                </h3>

                <div class="offer-prices">
                    <span class="offer-new-price">
                        منتجات تناسب احتياجاتك
                    </span>
                </div>

                <div class="offer-bottom">

                    <div class="offer-status">
                        <span></span>
                        جودة واختيار بعناية
                    </div>

                    <div class="offer-mini-btn">
                        اكتشف الآن
                    </div>

                </div>

            </div>


            <div class="floating-card">

                <div class="floating-icon">
                    🛡️
                </div>

                <span>
                    جودة مضمونة
                </span>

            </div>


            <div class="floating-card">

                <div class="floating-icon">
                    📦
                </div>

                <span>
                    تشكيلة متنوعة
                </span>

            </div>

        </div>

    </div>

</section>


{{-- =========================
     CATEGORIES
========================= --}}

<section class="store-section" id="categories">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                تصفح الأقسام
            </h2>

            <a href="/categories" class="view-all">
                عرض الكل
            </a>

        </div>


        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="categoriesSlider"
                data-direction="prev"
            >
                ❮
            </button>


            <div class="slider" id="categoriesSlider">

                <a href="/products?category=ملابس" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            👕
                        </div>

                        <div class="category-text">

                            <h3>
                                ملابس
                            </h3>

                            <span>
                                32 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>


                <a href="/products?category=إلكترونيات" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            💻
                        </div>

                        <div class="category-text">

                            <h3>
                                إلكترونيات
                            </h3>

                            <span>
                                45 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>


                <a href="/products?category=إكسسوارات" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            🕶️
                        </div>

                        <div class="category-text">

                            <h3>
                                إكسسوارات
                            </h3>

                            <span>
                                27 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>


                <a href="/products?category=المنزل" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            🏠
                        </div>

                        <div class="category-text">

                            <h3>
                                المنزل
                            </h3>

                            <span>
                                38 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>


                <a href="/products?category=ألعاب" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            🎮
                        </div>

                        <div class="category-text">

                            <h3>
                                ألعاب
                            </h3>

                            <span>
                                21 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>


                <a href="/products?category=رياضة" class="category-card">

                    <div class="category-info">

                        <div class="category-icon">
                            ⚽
                        </div>

                        <div class="category-text">

                            <h3>
                                رياضة
                            </h3>

                            <span>
                                19 منتج
                            </span>

                        </div>

                    </div>

                    <div class="category-arrow">
                        ←
                    </div>

                </a>

            </div>


            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="categoriesSlider"
                data-direction="next"
            >
                ❯
            </button>

        </div>

    </div>

</section>


{{-- =========================
     PRODUCTS
========================= --}}

<section class="store-section">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                المنتجات
            </h2>

            <a href="/products" class="view-all">
                عرض الكل
            </a>

        </div>


        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="productsSlider"
                data-direction="prev"
            >
                ❮
            </button>


            <div class="slider" id="productsSlider">


                {{-- Product 1 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="1"
                    >
                        🎧

                        <div class="product-discount">
                            -20%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إلكترونيات
                        </div>

                        <h3 class="product-title">
                            سماعات لاسلكية
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.8</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                35,000 د.ع
                            </span>

                            <span class="old-price">
                                44,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="سماعات لاسلكية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 2 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="2"
                    >
                        👟

                        <div class="product-discount">
                            -15%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            ملابس
                        </div>

                        <h3 class="product-title">
                            حذاء رياضي
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.7</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                45,000 د.ع
                            </span>

                            <span class="old-price">
                                53,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="حذاء رياضي"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 3 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="3"
                    >
                        ⌚

                        <div class="product-discount">
                            -25%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إكسسوارات
                        </div>

                        <h3 class="product-title">
                            ساعة ذكية
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.9</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                75,000 د.ع
                            </span>

                            <span class="old-price">
                                100,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="ساعة ذكية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 4 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="4"
                    >
                        🎒

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إكسسوارات
                        </div>

                        <h3 class="product-title">
                            حقيبة عملية
                        </h3>

                        <div class="product-rating">
                            ★★★★☆
                            <span>4.5</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                28,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="حقيبة عملية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 5 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="5"
                    >
                        📱

                        <div class="product-discount">
                            -10%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إلكترونيات
                        </div>

                        <h3 class="product-title">
                            حامل هاتف مكتبي
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.6</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                18,000 د.ع
                            </span>

                            <span class="old-price">
                                20,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="حامل هاتف مكتبي"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 6 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="6"
                    >
                        🧴

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            المنزل
                        </div>

                        <h3 class="product-title">
                            منتج منزلي عملي
                        </h3>

                        <div class="product-rating">
                            ★★★★☆
                            <span>4.4</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                22,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="منتج منزلي عملي"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 7 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="7"
                    >
                        🖥️

                        <div class="product-discount">
                            -18%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إلكترونيات
                        </div>

                        <h3 class="product-title">
                            شاشة مكتبية
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.8</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                180,000 د.ع
                            </span>

                            <span class="old-price">
                                220,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="شاشة مكتبية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Product 8 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="8"
                    >
                        👕

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            ملابس
                        </div>

                        <h3 class="product-title">
                            تيشيرت عصري
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.7</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                25,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="تيشيرت عصري"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>

            </div>


            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="productsSlider"
                data-direction="next"
            >
                ❯
            </button>

        </div>

    </div>

</section>


{{-- =========================
     FEATURED PRODUCTS
========================= --}}

<section class="store-section">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                المنتجات المميزة
            </h2>

            <a href="/products" class="view-all">
                عرض الكل
            </a>

        </div>


        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="featuredSlider"
                data-direction="prev"
            >
                ❮
            </button>


            <div class="slider" id="featuredSlider">


                {{-- Featured 1 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="9"
                    >
                        🎧

                        <div class="product-discount">
                            -30%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إلكترونيات
                        </div>

                        <h3 class="product-title">
                            سماعة احترافية
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.9</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                55,000 د.ع
                            </span>

                            <span class="old-price">
                                79,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="سماعة احترافية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Featured 2 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="10"
                    >
                        ⌚

                        <div class="product-discount">
                            -20%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إكسسوارات
                        </div>

                        <h3 class="product-title">
                            ساعة ذكية متطورة
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.9</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                95,000 د.ع
                            </span>

                            <span class="old-price">
                                120,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="ساعة ذكية متطورة"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Featured 3 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="11"
                    >
                        👟

                        <div class="product-discount">
                            -15%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            ملابس
                        </div>

                        <h3 class="product-title">
                            حذاء رياضي فاخر
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.8</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                65,000 د.ع
                            </span>

                            <span class="old-price">
                                76,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="حذاء رياضي فاخر"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Featured 4 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="12"
                    >
                        💻

                        <div class="product-discount">
                            -12%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            إلكترونيات
                        </div>

                        <h3 class="product-title">
                            لابتوب للعمل والدراسة
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.9</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                850,000 د.ع
                            </span>

                            <span class="old-price">
                                970,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="لابتوب للعمل والدراسة"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Featured 5 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="13"
                    >
                        🎮

                        <div class="product-discount">
                            -10%
                        </div>

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            ألعاب
                        </div>

                        <h3 class="product-title">
                            يد تحكم لاسلكية
                        </h3>

                        <div class="product-rating">
                            ★★★★★
                            <span>4.7</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                48,000 د.ع
                            </span>

                            <span class="old-price">
                                53,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="يد تحكم لاسلكية"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>


                {{-- Featured 6 --}}

                <div class="product-card">

                    <div
                        class="product-image product-link"
                        data-product-id="14"
                    >
                        🏠

                        <button
                            type="button"
                            class="favorite-btn"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="product-content">

                        <div class="product-category">
                            المنزل
                        </div>

                        <h3 class="product-title">
                            جهاز منزلي ذكي
                        </h3>

                        <div class="product-rating">
                            ★★★★☆
                            <span>4.5</span>
                        </div>

                        <div class="product-price">

                            <span class="new-price">
                                70,000 د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-product="جهاز منزلي ذكي"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>

            </div>


            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="featuredSlider"
                data-direction="next"
            >
                ❯
            </button>

        </div>

    </div>

</section>


<script>

    /* ============================================
       TOAST
    ============================================ */

    let toastTimer;

    function showStoreToast(message, type = 'success') {

        const toast = document.getElementById('storeToast');
        const icon = document.getElementById('storeToastIcon');
        const text = document.getElementById('storeToastText');

        clearTimeout(toastTimer);

        text.textContent = message;

        toast.classList.remove('error');

        if (type === 'error') {
            toast.classList.add('error');
            icon.textContent = '!';
        } else {
            icon.textContent = '✓';
        }

        toast.classList.add('show');

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2500);
    }


    /* ============================================
       PRODUCT IMAGE -> PRODUCT DETAILS
    ============================================ */

    document.querySelectorAll('.product-link').forEach(function (image) {

        image.addEventListener('click', function (e) {

            /*
             * إذا الضغط كان على المفضلة
             * لا ننتقل للتفاصيل
             */
            if (e.target.closest('.favorite-btn')) {
                return;
            }

            const productId = this.dataset.productId;

            if (!productId) {
                showStoreToast(
                    'تعذر فتح تفاصيل المنتج',
                    'error'
                );

                return;
            }

            window.location.href = '/products/' + productId;

        });

    });


    /* ============================================
       ADD TO CART
    ============================================ */

    document.querySelectorAll('.add-cart-btn').forEach(function (button) {

        button.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();

            const productName =
                this.dataset.product || 'المنتج';

            /*
             * Frontend فقط حاليا
             * لاحقا هنا راح يصير منطق السلة الحقيقي
             */
            showStoreToast(
                'تمت إضافة ' + productName + ' إلى السلة بنجاح'
            );

        });

    });


    /* ============================================
       FAVORITES
    ============================================ */

    document.querySelectorAll('.favorite-btn').forEach(function (button) {

        button.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();

            const isFavorite =
                this.classList.contains('active');

            if (!isFavorite) {

                this.classList.add('active');

                this.textContent = '♥';
                this.style.color = '#ef4444';

                showStoreToast(
                    'تمت إضافة المنتج إلى المفضلة'
                );

            } else {

                this.classList.remove('active');

                this.textContent = '♡';
                this.style.color = '#6b7280';

                showStoreToast(
                    'تمت إزالة المنتج من المفضلة'
                );

            }

        });

    });


    /* ============================================
       SLIDER ARROWS
    ============================================ */

    document.querySelectorAll('.slider-arrow').forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.dataset.target;
            const direction = this.dataset.direction;
            const slider = document.getElementById(targetId);

            if (!slider) {
                return;
            }

            const amount = 530;

            if (direction === 'next') {

                slider.scrollBy({
                    left: -amount,
                    behavior: 'smooth'
                });

            } else {

                slider.scrollBy({
                    left: amount,
                    behavior: 'smooth'
                });

            }

        });

    });


    /* ============================================
       MOUSE DRAG
    ============================================ */

    document.querySelectorAll('.slider').forEach(function (slider) {

        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', function (e) {

            isDown = true;

            slider.classList.add('dragging');

            startX =
                e.pageX - slider.offsetLeft;

            scrollLeft =
                slider.scrollLeft;

        });


        slider.addEventListener('mouseleave', function () {

            isDown = false;

            slider.classList.remove('dragging');

        });


        slider.addEventListener('mouseup', function () {

            isDown = false;

            slider.classList.remove('dragging');

        });


        slider.addEventListener('mousemove', function (e) {

            if (!isDown) {
                return;
            }

            e.preventDefault();

            const x =
                e.pageX - slider.offsetLeft;

            const walk =
                (x - startX) * 1.5;

            slider.scrollLeft =
                scrollLeft - walk;

        });

    });

</script>

@endsection
