@extends('layouts.app')

@section('content')

<section class="products-page">

    <div class="store-container">

        {{-- =========================
             PAGE HEADER
        ========================== --}}
        <div class="products-header">

            <div class="products-header-content">

                <span class="products-eyebrow">
                    متجرنا
                </span>

                <h1>
                    جميع المنتجات
                </h1>

                <p>
                    اكتشف مجموعتنا المتنوعة واختر ما يناسب احتياجاتك
                </p>

            </div>

            <div class="products-count">
                <strong id="productsCountNumber">8</strong>
                <span>منتجات</span>
            </div>

        </div>


        {{-- =========================
             PRODUCTS TOOLBAR
        ========================== --}}
        <div class="products-toolbar">

            <div class="products-search">

                <span class="search-icon">
                    ⌕
                </span>

                <input
                    type="text"
                    id="productSearch"
                    placeholder="ابحث عن منتج..."
                    aria-label="البحث عن منتج"
                >

                <button
                    type="button"
                    class="search-clear"
                    id="searchClear"
                    aria-label="مسح البحث"
                >
                    ×
                </button>

            </div>


            <div class="products-select">

                <span class="select-icon">
                    ◈
                </span>

                <select
                    id="categoryFilter"
                    aria-label="اختيار القسم"
                >
                    <option value="">
                        جميع الأقسام
                    </option>

                    <option value="إلكترونيات">
                        إلكترونيات
                    </option>

                    <option value="ملابس">
                        ملابس
                    </option>

                    <option value="إكسسوارات">
                        إكسسوارات
                    </option>

                    <option value="المنزل">
                        المنزل
                    </option>

                    <option value="ألعاب">
                        ألعاب
                    </option>

                    <option value="رياضة">
                        رياضة
                    </option>

                </select>

            </div>


            <div class="products-select">

                <span class="select-icon">
                    ⇅
                </span>

                <select
                    id="sortProducts"
                    aria-label="ترتيب المنتجات"
                >

                    <option value="">
                        ترتيب حسب
                    </option>

                    <option value="newest">
                        الأحدث
                    </option>

                    <option value="price-low">
                        السعر من الأقل للأعلى
                    </option>

                    <option value="price-high">
                        السعر من الأعلى للأقل
                    </option>

                    <option value="rating">
                        الأعلى تقييما
                    </option>

                    <option value="name">
                        الاسم
                    </option>

                </select>

            </div>

        </div>


        {{-- =========================
             PRODUCTS INFO
        ========================== --}}
        <div class="products-result-bar">

            <div class="products-result-text">
                عرض
                <strong id="productsResultCount">
                    8
                </strong>
                منتجات
            </div>

            <button
                type="button"
                class="mobile-filter-btn"
                id="mobileFilterBtn"
            >
                <span>☰</span>
                الفلاتر
            </button>

        </div>


        {{-- =========================
             PRODUCTS GRID
        ========================== --}}
        <div class="products-grid" id="productsGrid">


            {{-- Product 1 --}}
            <article
                class="product-card"
                data-product-id="1"
                data-name="سماعات لاسلكية"
                data-category="إلكترونيات"
                data-price="35000"
                data-rating="4.8"
                data-order="1"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل سماعات لاسلكية"
                >

                    <span class="product-category-badge">
                        إلكترونيات
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        🎧
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إلكترونيات
                    </span>

                    <h3>
                        سماعات لاسلكية
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">

                            <span>★</span>

                            <strong>
                                4.8
                            </strong>

                            <small>
                                (24)
                            </small>

                        </div>

                    </div>


                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                35,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 2 --}}
            <article
                class="product-card"
                data-product-id="2"
                data-name="حذاء رياضي"
                data-category="ملابس"
                data-price="45000"
                data-rating="4.7"
                data-order="2"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل حذاء رياضي"
                >

                    <span class="product-category-badge">
                        ملابس
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        👟
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        ملابس
                    </span>

                    <h3>
                        حذاء رياضي
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.7</strong>
                            <small>(18)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                45,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 3 --}}
            <article
                class="product-card"
                data-product-id="3"
                data-name="ساعة ذكية"
                data-category="إكسسوارات"
                data-price="75000"
                data-rating="4.9"
                data-order="3"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل ساعة ذكية"
                >

                    <span class="product-category-badge">
                        إكسسوارات
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        ⌚
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إكسسوارات
                    </span>

                    <h3>
                        ساعة ذكية
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.9</strong>
                            <small>(31)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                75,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 4 --}}
            <article
                class="product-card"
                data-product-id="4"
                data-name="حقيبة عملية"
                data-category="إكسسوارات"
                data-price="28000"
                data-rating="4.5"
                data-order="4"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل حقيبة عملية"
                >

                    <span class="product-category-badge">
                        إكسسوارات
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        🎒
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إكسسوارات
                    </span>

                    <h3>
                        حقيبة عملية
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.5</strong>
                            <small>(12)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                28,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 5 --}}
            <article
                class="product-card"
                data-product-id="5"
                data-name="حامل هاتف مكتبي"
                data-category="إلكترونيات"
                data-price="18000"
                data-rating="4.6"
                data-order="5"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل حامل هاتف مكتبي"
                >

                    <span class="product-category-badge">
                        إلكترونيات
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        📱
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إلكترونيات
                    </span>

                    <h3>
                        حامل هاتف مكتبي
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.6</strong>
                            <small>(16)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                18,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 6 --}}
            <article
                class="product-card"
                data-product-id="6"
                data-name="منتج منزلي عملي"
                data-category="المنزل"
                data-price="22000"
                data-rating="4.4"
                data-order="6"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل منتج منزلي عملي"
                >

                    <span class="product-category-badge">
                        المنزل
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        🧴
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        المنزل
                    </span>

                    <h3>
                        منتج منزلي عملي
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.4</strong>
                            <small>(9)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                22,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 7 --}}
            <article
                class="product-card"
                data-product-id="7"
                data-name="شاشة مكتبية"
                data-category="إلكترونيات"
                data-price="180000"
                data-rating="4.8"
                data-order="7"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل شاشة مكتبية"
                >

                    <span class="product-category-badge">
                        إلكترونيات
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        🖥️
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إلكترونيات
                    </span>

                    <h3>
                        شاشة مكتبية
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.8</strong>
                            <small>(27)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                180,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- Product 8 --}}
            <article
                class="product-card"
                data-product-id="8"
                data-name="تيشيرت عصري"
                data-category="ملابس"
                data-price="25000"
                data-rating="4.7"
                data-order="8"
            >

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل تيشيرت عصري"
                >

                    <span class="product-category-badge">
                        ملابس
                    </span>

                    <button
                        type="button"
                        class="product-favorite"
                        aria-label="إضافة إلى المفضلة"
                    >
                        ♡
                    </button>

                    <div class="product-image-placeholder">
                        👕
                    </div>

                    <div class="product-image-overlay">
                        <span>
                            عرض التفاصيل
                        </span>
                    </div>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        ملابس
                    </span>

                    <h3>
                        تيشيرت عصري
                    </h3>

                    <div class="product-meta">

                        <div class="product-rating">
                            <span>★</span>
                            <strong>4.7</strong>
                            <small>(21)</small>
                        </div>

                    </div>

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                25,000
                            </strong>

                            <span>
                                د.ع
                            </span>

                        </div>

                        <button
                            type="button"
                            class="add-cart-btn"
                            aria-label="إضافة المنتج إلى السلة"
                        >
                            <span>+</span>
                        </button>

                    </div>

                </div>

            </article>

        </div>


        {{-- EMPTY STATE --}}
        <div
            class="products-empty"
            id="productsEmpty"
            hidden
        >

            <div class="products-empty-icon">
                🔍
            </div>

            <h3>
                ما لقينا منتجات
            </h3>

            <p>
                جرّب تغير البحث أو القسم حتى تشوف منتجات أكثر
            </p>

            <button
                type="button"
                id="resetProducts"
            >
                عرض جميع المنتجات
            </button>

        </div>


        {{-- =========================
             PAGINATION
        ========================== --}}
        <div class="products-pagination">

            <button
                type="button"
                class="pagination-arrow"
                aria-label="الصفحة السابقة"
            >
                →
            </button>

            <button
                type="button"
                class="active"
            >
                1
            </button>

            <button type="button">
                2
            </button>

            <button type="button">
                3
            </button>

            <span class="pagination-dots">
                ...
            </span>

            <button type="button">
                8
            </button>

            <button
                type="button"
                class="pagination-arrow"
                aria-label="الصفحة التالية"
            >
                ←
            </button>

        </div>

    </div>

</section>


{{-- =========================
     NOTIFICATION TOAST
========================== --}}
<div
    class="products-toast"
    id="productsToast"
    role="status"
    aria-live="polite"
>

    <div
        class="products-toast-icon"
        id="productsToastIcon"
    >
        ✓
    </div>

    <div class="products-toast-content">

        <strong id="productsToastTitle">
            تمت العملية
        </strong>

        <span id="productsToastMessage">
            تمت العملية بنجاح
        </span>

    </div>

    <button
        type="button"
        class="products-toast-close"
        id="productsToastClose"
        aria-label="إغلاق"
    >
        ×
    </button>

</div>


<style>

/* =========================================================
   PRODUCTS PAGE
========================================================= */

.products-page {
    padding: 18px 15px 20px;
    min-height: 75vh;
    background:
        radial-gradient(
            circle at 8% 10%,
            rgba(99, 102, 241, 0.035),
            transparent 26%
        ),
        #f8fafc;
}


/* =========================================================
   HEADER
========================================================= */

.products-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 30px;
    margin-bottom: 30px;
    direction: rtl;
}

.products-header-content {
    direction: rtl;
}

.products-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 9px;
    color: #6366f1;
    font-size: 12px;
    font-weight: 800;
}

.products-eyebrow::before {
    content: "";
    width: 6px;
    height: 6px;
    background: #6366f1;
    border-radius: 50%;
}

.products-header h1 {
    margin: 0 0 9px;
    color: #111827;
    font-size: 40px;
    line-height: 1.2;
    font-weight: 900;
    letter-spacing: -1.3px;
}

.products-header p {
    margin: 0;
    color: #6b7280;
    font-size: 15px;
    line-height: 1.8;
}

.products-count {
    min-width: 95px;
    padding: 13px 17px;
    background: #ffffff;
    border: 1px solid #e8eaf0;
    border-radius: 14px;
    box-shadow:
        0 8px 25px rgba(15, 23, 42, 0.045);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    color: #6b7280;
    direction: rtl;
}

.products-count strong {
    color: #111827;
    font-size: 17px;
    font-weight: 900;
}

.products-count span {
    font-size: 12px;
}


/* =========================================================
   TOOLBAR
========================================================= */

.products-toolbar {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 220px 220px;
    gap: 11px;
    padding: 10px;
    margin-bottom: 17px;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid #e8eaf0;
    border-radius: 17px;
    box-shadow:
        0 10px 30px rgba(15, 23, 42, 0.045);
    backdrop-filter: blur(10px);
    direction: rtl;
}


/* SEARCH */

.products-search {
    position: relative;
    height: 50px;
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #e6e8ee;
    border-radius: 12px;
    transition: 0.2s ease;
}

.products-search:focus-within {
    background: #ffffff;
    border-color: #a5b4fc;
    box-shadow:
        0 0 0 4px rgba(99, 102, 241, 0.08);
}

.search-icon {
    width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #8b95a7;
    font-size: 22px;
}

.products-search input {
    flex: 1;
    min-width: 0;
    height: 100%;
    padding: 0 4px;
    border: 0;
    outline: 0;
    background: transparent;
    color: #111827;
    font-family: inherit;
    font-size: 14px;
}

.products-search input::placeholder {
    color: #9ca3af;
}

.search-clear {
    width: 36px;
    height: 36px;
    margin-left: 7px;
    border: 0;
    border-radius: 9px;
    background: transparent;
    color: #9ca3af;
    font-size: 20px;
    cursor: pointer;
    transition: 0.2s ease;
}

.search-clear:hover {
    background: #eef2ff;
    color: #4f46e5;
}


/* SELECTS */

.products-select {
    position: relative;
    height: 50px;
}

.select-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #818cf8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}

.products-select select {
    width: 100%;
    height: 100%;
    padding: 0 42px 0 35px;
    border: 1px solid #e6e8ee;
    border-radius: 12px;
    background: #f8fafc;
    color: #374151;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    cursor: pointer;
    transition: 0.2s ease;
    appearance: none;
}

.products-select::after {
    content: "⌄";
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-55%);
    color: #9ca3af;
    font-size: 15px;
    pointer-events: none;
}

.products-select select:hover {
    background: #ffffff;
    border-color: #d1d5db;
}

.products-select select:focus {
    background: #ffffff;
    border-color: #a5b4fc;
    box-shadow:
        0 0 0 4px rgba(99, 102, 241, 0.08);
}


/* =========================================================
   RESULT BAR
========================================================= */

.products-result-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 42px;
    margin-bottom: 14px;
    direction: rtl;
}

.products-result-text {
    color: #8a94a6;
    font-size: 12px;
}

.products-result-text strong {
    color: #374151;
    font-weight: 800;
}

.mobile-filter-btn {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 13px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #ffffff;
    color: #374151;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}


/* =========================================================
   PRODUCTS GRID
========================================================= */

.products-grid {
    display: grid;
    grid-template-columns:
        repeat(4, minmax(0, 1fr));
    gap: 18px;
    direction: rtl;
}


/* =========================================================
   PRODUCT CARD
========================================================= */

.product-card {
    position: relative;
    min-width: 0;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e6e8ee;
    border-radius: 19px;
    box-shadow:
        0 7px 22px rgba(15, 23, 42, 0.035);
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease,
        border-color 0.25s ease;
}

.product-card:hover {
    transform: translateY(-6px);
    border-color: #d8dcff;
    box-shadow:
        0 20px 45px rgba(15, 23, 42, 0.09);
}


/* =========================================================
   PRODUCT IMAGE
========================================================= */

.product-image {
    position: relative;
    height: 245px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background:
        radial-gradient(
            circle at 50% 48%,
            rgba(99, 102, 241, 0.13),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            #f9fafb 0%,
            #eef2ff 100%
        );
    cursor: pointer;
}

.product-image::after {
    content: "";
    position: absolute;
    width: 145px;
    height: 145px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.38);
    filter: blur(4px);
    pointer-events: none;
}

.product-image-placeholder {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 82px;
    filter:
        drop-shadow(
            0 18px 20px rgba(15, 23, 42, 0.13)
        );
    transition:
        transform 0.3s ease;
}

.product-card:hover .product-image-placeholder {
    transform: scale(1.09) translateY(-3px);
}


/* =========================================================
   CATEGORY BADGE
========================================================= */

.product-category-badge {
    position: absolute;
    top: 13px;
    right: 13px;
    z-index: 4;
    padding: 6px 10px;
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.86);
    color: #4f46e5;
    font-size: 10px;
    font-weight: 800;
    box-shadow:
        0 6px 15px rgba(15, 23, 42, 0.06);
    backdrop-filter: blur(8px);
}


/* =========================================================
   FAVORITE
========================================================= */

.product-favorite {
    position: absolute;
    top: 13px;
    left: 13px;
    z-index: 5;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    border: 1px solid rgba(229, 231, 235, 0.9);
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.9);
    color: #6b7280;
    font-family: inherit;
    font-size: 21px;
    cursor: pointer;
    box-shadow:
        0 7px 17px rgba(15, 23, 42, 0.07);
    transition:
        color 0.2s ease,
        background 0.2s ease,
        transform 0.2s ease;
}

.product-favorite:hover {
    color: #ef4444;
    background: #ffffff;
    transform: scale(1.06);
}

.product-favorite.active {
    color: #ef4444;
    background: #fff1f2;
}


/* =========================================================
   IMAGE OVERLAY
========================================================= */

.product-image-overlay {
    position: absolute;
    left: 50%;
    bottom: 12px;
    z-index: 3;
    transform:
        translate(-50%, 12px);
    padding: 7px 12px;
    border-radius: 9px;
    background: rgba(17, 24, 39, 0.88);
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    opacity: 0;
    pointer-events: none;
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}

.product-card:hover .product-image-overlay {
    opacity: 1;
    transform:
        translate(-50%, 0);
}


/* =========================================================
   PRODUCT CONTENT
========================================================= */

.product-content {
    min-height: 157px;
    padding: 17px 17px 16px;
    display: flex;
    flex-direction: column;
    direction: rtl;
}

.product-category {
    display: block;
    margin-bottom: 7px;
    color: #8b5cf6;
    font-size: 10px;
    font-weight: 800;
}

.product-content h3 {
    min-height: 23px;
    margin: 0 0 10px;
    color: #111827;
    font-size: 16px;
    line-height: 1.45;
    font-weight: 800;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


/* =========================================================
   RATING
========================================================= */

.product-meta {
    display: flex;
    align-items: center;
    margin-bottom: auto;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    color: #6b7280;
    font-size: 12px;
}

.product-rating span {
    color: #f59e0b;
    font-size: 14px;
}

.product-rating strong {
    color: #374151;
    font-size: 12px;
    font-weight: 800;
}

.product-rating small {
    color: #9ca3af;
    font-size: 10px;
}


/* =========================================================
   BOTTOM
========================================================= */

.product-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 15px;
    padding-top: 13px;
    border-top: 1px solid #f0f1f4;
}

.product-price {
    display: flex;
    align-items: baseline;
    gap: 4px;
    direction: rtl;
}

.product-price strong {
    color: #111827;
    font-size: 18px;
    font-weight: 900;
    letter-spacing: -0.3px;
}

.product-price span {
    color: #8a94a6;
    font-size: 10px;
    font-weight: 700;
}


/* =========================================================
   ADD TO CART
========================================================= */

.add-cart-btn {
    width: 39px;
    height: 39px;
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    border: 0;
    border-radius: 11px;
    background: #111827;
    color: #ffffff;
    font-family: inherit;
    cursor: pointer;
    box-shadow:
        0 7px 16px rgba(17, 24, 39, 0.13);
    transition:
        background 0.2s ease,
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.add-cart-btn span {
    font-size: 22px;
    font-weight: 400;
    line-height: 1;
}

.add-cart-btn:hover {
    background: #4f46e5;
    transform: translateY(-2px);
    box-shadow:
        0 10px 20px rgba(79, 70, 229, 0.2);
}


/* =========================================================
   EMPTY STATE
========================================================= */

.products-empty {
    padding: 70px 20px;
    text-align: center;
    direction: rtl;
}

.products-empty[hidden] {
    display: none;
}

.products-empty-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: #eef2ff;
    font-size: 30px;
}

.products-empty h3 {
    margin: 0 0 8px;
    color: #111827;
    font-size: 20px;
    font-weight: 900;
}

.products-empty p {
    margin: 0 0 20px;
    color: #6b7280;
    font-size: 13px;
}

.products-empty button {
    height: 42px;
    padding: 0 18px;
    border: 0;
    border-radius: 10px;
    background: #111827;
    color: #ffffff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}


/* =========================================================
   PAGINATION
========================================================= */

.products-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 48px;
    direction: rtl;
}

.products-pagination button {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    border: 1px solid #e4e7ec;
    border-radius: 10px;
    background: #ffffff;
    color: #4b5563;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition:
        background 0.2s ease,
        border-color 0.2s ease,
        color 0.2s ease,
        transform 0.2s ease;
}

.products-pagination button:hover {
    color: #4f46e5;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

.products-pagination button.active {
    background: #111827;
    border-color: #111827;
    color: #ffffff;
}

.pagination-arrow {
    font-size: 16px !important;
}

.pagination-dots {
    padding: 0 3px;
    color: #9ca3af;
    font-size: 13px;
}


/* =========================================================
   TOAST
========================================================= */

.products-toast {
    position: fixed;
    top: 90px;
    right: 24px;
    z-index: 9999;

    min-width: 310px;
    max-width: 390px;

    display: flex;
    align-items: center;
    gap: 12px;

    padding: 14px 16px;

    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;

    box-shadow:
        0 18px 45px rgba(15, 23, 42, 0.14);

    direction: rtl;

    opacity: 0;
    visibility: hidden;

    transform: translateX(35px);

    transition:
        opacity 0.25s ease,
        visibility 0.25s ease,
        transform 0.25s ease;
}

.products-toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.products-toast-icon {
    width: 36px;
    height: 36px;
    flex: 0 0 auto;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #dcfce7;
    color: #16a34a;

    font-size: 16px;
    font-weight: 900;
}

.products-toast.error .products-toast-icon {
    background: #fee2e2;
    color: #dc2626;
}

.products-toast-content {
    flex: 1;

    display: flex;
    flex-direction: column;
    gap: 3px;
}

.products-toast-content strong {
    color: #111827;
    font-size: 13px;
    font-weight: 800;
}

.products-toast-content span {
    color: #6b7280;
    font-size: 11px;
    line-height: 1.6;
}

.products-toast-close {
    width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0;

    border: 0;
    background: transparent;

    color: #9ca3af;

    font-family: inherit;
    font-size: 21px;
    line-height: 1;

    cursor: pointer;
}

.products-toast-close:hover {
    color: #111827;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1050px) {

    .products-page {
        padding-top: 50px;
    }

    .products-grid {
        grid-template-columns:
            repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .products-toolbar {
        grid-template-columns:
            minmax(0, 1fr)
            190px
            190px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 760px) {

    .products-page {
        padding: 42px 0 70px;
    }

    .products-header {
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .products-header h1 {
        font-size: 32px;
    }

    .products-header p {
        max-width: 450px;
        font-size: 14px;
    }

    .products-count {
        min-width: 80px;
        padding: 11px 12px;
    }


    .products-toolbar {
        grid-template-columns: 1fr;
        padding: 9px;
        gap: 9px;
    }

    .products-search,
    .products-select {
        height: 48px;
    }


    .products-result-bar {
        margin-top: 4px;
    }

    .mobile-filter-btn {
        display: inline-flex;
    }


    .products-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 12px;
    }


    .product-image {
        height: 205px;
    }

    .product-image-placeholder {
        font-size: 67px;
    }


    .product-category-badge {
        top: 10px;
        right: 10px;
        padding: 5px 8px;
        font-size: 9px;
    }

    .product-favorite {
        top: 10px;
        left: 10px;
        width: 35px;
        height: 35px;
        font-size: 19px;
    }


    .product-content {
        min-height: 150px;
        padding: 14px;
    }

    .product-content h3 {
        font-size: 15px;
    }

    .product-price strong {
        font-size: 16px;
    }

    .add-cart-btn {
        width: 36px;
        height: 36px;
    }


    .product-image-overlay {
        display: none;
    }


    .products-toast {
        top: 75px;
        right: 12px;
        left: 12px;
        min-width: 0;
        max-width: none;
    }
}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 470px) {

    .products-page {
        padding-top: 34px;
    }

    .products-header {
        gap: 12px;
    }

    .products-eyebrow {
        font-size: 11px;
    }

    .products-header h1 {
        font-size: 27px;
        letter-spacing: -0.8px;
    }

    .products-header p {
        font-size: 12px;
        line-height: 1.7;
    }

    .products-count {
        min-width: 70px;
        padding: 9px 8px;
        border-radius: 11px;
    }

    .products-count strong {
        font-size: 15px;
    }

    .products-count span {
        font-size: 10px;
    }


    .products-grid {
        gap: 9px;
    }


    .product-image {
        height: 175px;
    }

    .product-image-placeholder {
        font-size: 55px;
    }


    .product-content {
        min-height: 143px;
        padding: 12px;
    }

    .product-category {
        margin-bottom: 5px;
        font-size: 9px;
    }

    .product-content h3 {
        margin-bottom: 8px;
        font-size: 14px;
    }

    .product-rating {
        font-size: 11px;
    }

    .product-rating span {
        font-size: 12px;
    }

    .product-rating small {
        display: none;
    }


    .product-bottom {
        gap: 7px;
        margin-top: 11px;
        padding-top: 10px;
    }

    .product-price {
        gap: 2px;
    }

    .product-price strong {
        font-size: 14px;
    }

    .product-price span {
        font-size: 8px;
    }

    .add-cart-btn {
        width: 33px;
        height: 33px;
        border-radius: 9px;
    }

    .add-cart-btn span {
        font-size: 19px;
    }


    .products-pagination {
        margin-top: 36px;
        gap: 5px;
    }

    .products-pagination button {
        width: 35px;
        height: 35px;
        border-radius: 9px;
    }

    .pagination-dots {
        display: none;
    }
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       ELEMENTS
    ===================================================== */

    const productGrid = document.getElementById('productsGrid');
    const searchInput = document.getElementById('productSearch');
    const searchClear = document.getElementById('searchClear');
    const categoryFilter = document.getElementById('categoryFilter');
    const sortProducts = document.getElementById('sortProducts');

    const productsCountNumber =
        document.getElementById('productsCountNumber');

    const productsResultCount =
        document.getElementById('productsResultCount');

    const productsEmpty =
        document.getElementById('productsEmpty');

    const resetProducts =
        document.getElementById('resetProducts');

    const toast =
        document.getElementById('productsToast');

    const toastIcon =
        document.getElementById('productsToastIcon');

    const toastTitle =
        document.getElementById('productsToastTitle');

    const toastMessage =
        document.getElementById('productsToastMessage');

    const toastClose =
        document.getElementById('productsToastClose');


    let toastTimer = null;


    /* =====================================================
       TOAST
    ===================================================== */

    function showToast(type, title, message) {

        if (!toast) {
            return;
        }

        clearTimeout(toastTimer);

        toast.classList.remove('success', 'error');

        toast.classList.add(type);

        if (type === 'error') {
            toastIcon.textContent = '!';
        } else {
            toastIcon.textContent = '✓';
        }

        toastTitle.textContent = title;
        toastMessage.textContent = message;

        toast.classList.add('show');

        toastTimer = setTimeout(function () {
            hideToast();
        }, 3200);
    }


    function hideToast() {

        if (!toast) {
            return;
        }

        toast.classList.remove('show');

        clearTimeout(toastTimer);
    }


    toastClose.addEventListener('click', function () {
        hideToast();
    });


    /* =====================================================
       PRODUCT DETAILS
    ===================================================== */

    function openProduct(productId) {

        if (!productId) {

            showToast(
                'error',
                'تعذر فتح المنتج',
                'لم يتم العثور على معرف المنتج'
            );

            return;
        }

        window.location.href = '/products/' + productId;
    }


    document
        .querySelectorAll('.product-image')
        .forEach(function (image) {

            image.addEventListener('click', function (event) {

                if (
                    event.target.closest('.product-favorite')
                ) {
                    return;
                }

                const card =
                    image.closest('.product-card');

                if (!card) {
                    return;
                }

                openProduct(
                    card.dataset.productId
                );

            });


            image.addEventListener('keydown', function (event) {

                if (
                    event.key === 'Enter' ||
                    event.key === ' '
                ) {

                    event.preventDefault();

                    const card =
                        image.closest('.product-card');

                    if (!card) {
                        return;
                    }

                    openProduct(
                        card.dataset.productId
                    );
                }

            });

        });


    /* =====================================================
       FAVORITES
    ===================================================== */

    document
        .querySelectorAll('.product-favorite')
        .forEach(function (button) {

            button.addEventListener('click', function (event) {

                event.preventDefault();
                event.stopPropagation();

                const card =
                    button.closest('.product-card');

                if (!card) {
                    showToast(
                        'error',
                        'تعذر تنفيذ العملية',
                        'لم يتم العثور على المنتج'
                    );

                    return;
                }

                const productName =
                    card.dataset.name || 'المنتج';

                const isActive =
                    button.classList.toggle('active');


                if (isActive) {

                    button.textContent = '♥';

                    button.setAttribute(
                        'aria-label',
                        'إزالة المنتج من المفضلة'
                    );

                    showToast(
                        'success',
                        'تمت الإضافة للمفضلة',
                        'تمت إضافة ' +
                        productName +
                        ' إلى المفضلة'
                    );

                } else {

                    button.textContent = '♡';

                    button.setAttribute(
                        'aria-label',
                        'إضافة إلى المفضلة'
                    );

                    showToast(
                        'success',
                        'تمت الإزالة من المفضلة',
                        'تمت إزالة ' +
                        productName +
                        ' من المفضلة'
                    );

                }

            });

        });


    /* =====================================================
       ADD TO CART
    ===================================================== */

    document
        .querySelectorAll('.add-cart-btn')
        .forEach(function (button) {

            button.addEventListener('click', function (event) {

                event.preventDefault();
                event.stopPropagation();

                const card =
                    button.closest('.product-card');

                if (!card) {

                    showToast(
                        'error',
                        'فشلت الإضافة',
                        'تعذر العثور على المنتج'
                    );

                    return;
                }

                const productName =
                    card.dataset.name || 'المنتج';

                showToast(
                    'success',
                    'تمت الإضافة للسلة',
                    'تمت إضافة ' +
                    productName +
                    ' إلى سلة التسوق بنجاح'
                );

            });

        });


    /* =====================================================
       FILTER + SEARCH + SORT
    ===================================================== */

    const productCards =
        Array.from(
            document.querySelectorAll('.product-card')
        );


    function applyProductsFilter() {

        const searchValue =
            searchInput.value
                .trim()
                .toLowerCase();

        const categoryValue =
            categoryFilter.value;

        const sortValue =
            sortProducts.value;


        let visibleProducts =
            productCards.filter(function (card) {

                const name =
                    card.dataset.name
                        .toLowerCase();

                const category =
                    card.dataset.category;

                const matchesSearch =
                    !searchValue ||
                    name.includes(searchValue);

                const matchesCategory =
                    !categoryValue ||
                    category === categoryValue;

                return (
                    matchesSearch &&
                    matchesCategory
                );

            });


        /* ================================
           SORT
        ================================= */

        visibleProducts.sort(function (a, b) {

            const priceA =
                Number(a.dataset.price);

            const priceB =
                Number(b.dataset.price);

            const ratingA =
                Number(a.dataset.rating);

            const ratingB =
                Number(b.dataset.rating);

            const orderA =
                Number(a.dataset.order);

            const orderB =
                Number(b.dataset.order);

            const nameA =
                a.dataset.name;

            const nameB =
                b.dataset.name;


            switch (sortValue) {

                case 'price-low':
                    return priceA - priceB;

                case 'price-high':
                    return priceB - priceA;

                case 'rating':
                    return ratingB - ratingA;

                case 'name':
                    return nameA.localeCompare(
                        nameB,
                        'ar'
                    );

                case 'newest':
                    return orderB - orderA;

                default:
                    return orderA - orderB;
            }

        });


        /* ================================
           REBUILD GRID ORDER
        ================================= */

        visibleProducts.forEach(function (card) {
            productGrid.appendChild(card);
        });


        /* ================================
           HIDE / SHOW
        ================================= */

        productCards.forEach(function (card) {

            card.style.display = 'none';

        });


        visibleProducts.forEach(function (card) {

            card.style.display = '';

        });


        /* ================================
           COUNTS
        ================================= */

        const count =
            visibleProducts.length;

        productsCountNumber.textContent =
            count;

        productsResultCount.textContent =
            count;


        /* ================================
           EMPTY STATE
        ================================= */

        if (count === 0) {

            productsEmpty.hidden = false;

        } else {

            productsEmpty.hidden = true;

        }

    }


    searchInput.addEventListener(
        'input',
        applyProductsFilter
    );


    categoryFilter.addEventListener(
        'change',
        applyProductsFilter
    );


    sortProducts.addEventListener(
        'change',
        applyProductsFilter
    );


    /* =====================================================
       SEARCH CLEAR
    ===================================================== */

    searchClear.addEventListener(
        'click',
        function () {

            searchInput.value = '';

            applyProductsFilter();

            searchInput.focus();

        }
    );


    /* =====================================================
       RESET
    ===================================================== */

    resetProducts.addEventListener(
        'click',
        function () {

            searchInput.value = '';

            categoryFilter.value = '';

            sortProducts.value = '';

            applyProductsFilter();

        }
    );


    /* =====================================================
       CATEGORY FROM URL
       مثال:
       /products?category=إلكترونيات
    ===================================================== */

    const urlParams =
        new URLSearchParams(
            window.location.search
        );

    const urlCategory =
        urlParams.get('category');


    if (urlCategory) {

        const categoryExists =
            Array.from(
                categoryFilter.options
            ).some(function (option) {

                return option.value === urlCategory;

            });


        if (categoryExists) {

            categoryFilter.value =
                urlCategory;

        }

    }


    /* =====================================================
       MOBILE FILTER BUTTON
    ===================================================== */

    const mobileFilterBtn =
        document.getElementById(
            'mobileFilterBtn'
        );


    if (mobileFilterBtn) {

        mobileFilterBtn.addEventListener(
            'click',
            function () {

                const toolbar =
                    document.querySelector(
                        '.products-toolbar'
                    );

                if (toolbar) {

                    toolbar.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                }

            }
        );

    }


    /* =====================================================
       INITIAL FILTER
    ===================================================== */

    applyProductsFilter();

});

</script>

@endsection