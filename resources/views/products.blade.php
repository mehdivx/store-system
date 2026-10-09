@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')

@php
    $store = \App\Models\Store::query()->first();

    $storeAcceptingOrders =
        $store &&
        $store->is_active &&
        $store->accept_orders;
@endphp

<section class="products-page">

<div class="store-container">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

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

            <strong>
                {{ $products->total() }}
            </strong>

            <span>
                منتجات
            </span>

        </div>

    </div>


    {{-- =========================================================
         PRODUCTS TOOLBAR
    ========================================================== --}}

    <form
        method="GET"
        action="{{ route('products.index') }}"
        class="products-toolbar"
        id="productsFilterForm"
    >

        {{-- SEARCH --}}

        <div class="products-search">

            <span class="search-icon">
                ⌕
            </span>

            <input
                type="search"
                name="search"
                id="productSearch"
                value="{{ request('search') }}"
                placeholder="ابحث عن منتج..."
                aria-label="البحث عن منتج"
                autocomplete="off"
            >

            @if(request('search'))

                <button
                    type="button"
                    class="search-clear"
                    id="searchClear"
                    aria-label="مسح البحث"
                >
                    ×
                </button>

            @endif

        </div>


        {{-- CATEGORY --}}

        <div class="products-select">

            <span class="select-icon">
                ◈
            </span>

            <select
                name="category"
                id="categoryFilter"
                aria-label="اختيار القسم"
            >

                <option value="">
                    جميع الأقسام
                </option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                        ({{ $category->products_count }})
                    </option>

                @endforeach

            </select>

        </div>


        {{-- SORT --}}

        <div class="products-select">

            <span class="select-icon">
                ⇅
            </span>

            <select
                name="sort"
                id="sortProducts"
                aria-label="ترتيب المنتجات"
            >

                <option value="">
                    ترتيب حسب
                </option>

                <option
                    value="newest"
                    {{ request('sort') === 'newest' ? 'selected' : '' }}
                >
                    الأحدث
                </option>

                <option
                    value="price-low"
                    {{ request('sort') === 'price-low' ? 'selected' : '' }}
                >
                    السعر من الأقل للأعلى
                </option>

                <option
                    value="price-high"
                    {{ request('sort') === 'price-high' ? 'selected' : '' }}
                >
                    السعر من الأعلى للأقل
                </option>

                <option
                    value="name"
                    {{ request('sort') === 'name' ? 'selected' : '' }}
                >
                    الاسم
                </option>

            </select>

        </div>

    </form>


    {{-- =========================================================
         PRODUCTS RESULT BAR
    ========================================================== --}}

    <div class="products-result-bar">

        <div class="products-result-text">

            @if($products->total() > 0)

                عرض

                <strong>
                    {{ $products->firstItem() }}
                    -
                    {{ $products->lastItem() }}
                </strong>

                من أصل

                <strong>
                    {{ $products->total() }}
                </strong>

                منتج

            @else

                لا توجد منتجات

            @endif

        </div>


        <button
            type="button"
            class="mobile-filter-btn"
            id="mobileFilterBtn"
        >

            <span>
                ☰
            </span>

            الفلاتر

        </button>

    </div>


    {{-- =========================================================
         PRODUCTS GRID
    ========================================================== --}}

    <div
        class="products-grid"
        id="productsGrid"
    >

        @forelse($products as $product)

            @php

                $discount = $product->activeDiscount;

                /*
                 * discountedPrice() يعتمد على سعر المنتج
                 * الموجود داخل علاقة المنتج نفسها.
                 */
                $finalPrice = $discount
                    ? $discount->discountedPrice()
                    : $product->price;

                $oldPrice = $discount
                    ? $product->price
                    : $product->old_price;

                /*
                 * حالة المفضلة تأتي من قاعدة البيانات
                 * لذلك تبقى محفوظة بعد تحديث الصفحة
                 * وحتى بعد إغلاق وفتح المتصفح.
                 */
                $isFavorite =
                    isset($favoriteProductIds[$product->id]);

                $productAvailable =
                    $product->is_visible &&
                    (int) $product->stock > 0;

            @endphp


            <article
                class="product-card"
                data-product-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
            >

                {{-- =================================================
                     PRODUCT IMAGE
                ================================================== --}}

                <div
                    class="product-image"
                    role="link"
                    tabindex="0"
                    aria-label="عرض تفاصيل {{ $product->name }}"
                >

                    {{-- CATEGORY BADGE --}}

                    <span class="product-category-badge">
                        {{ $product->category?->name ?? 'بدون قسم' }}
                    </span>


                    {{-- FAVORITE --}}

                    <button
                        type="button"
                        class="product-favorite {{ $isFavorite ? 'active' : '' }}"
                        data-product-id="{{ $product->id }}"
                        data-store-url="{{ route('favorites.store', $product) }}"
                        data-destroy-url="{{ route('favorites.destroy', $product) }}"
                        aria-label="{{ $isFavorite ? 'إزالة المنتج من المفضلة' : 'إضافة المنتج إلى المفضلة' }}"
                    >

                        {{ $isFavorite ? '♥' : '♡' }}

                    </button>


                    {{-- PRODUCT IMAGE --}}

                    @if($product->image_path)

                        <img
                            src="{{ asset('storage/' . $product->image_path) }}"
                            alt="{{ $product->name }}"
                            class="product-image-real"
                            loading="lazy"
                        >

                    @else

                        <div class="product-image-placeholder">
                            {{ $product->icon ?? '🛍️' }}
                        </div>

                    @endif


                    {{-- IMAGE OVERLAY --}}

                    <div class="product-image-overlay">

                        <span>
                            عرض التفاصيل
                        </span>

                    </div>

                </div>


                {{-- =================================================
                     PRODUCT CONTENT
                ================================================== --}}

                <div class="product-content">

                    <span class="product-category">
                        {{ $product->category?->name ?? 'بدون قسم' }}
                    </span>

                    <h3>
                        {{ $product->name }}
                    </h3>


                    {{-- ما عدنا تقييمات حقيقية حالياً --}}

                    <div class="product-meta">
                    </div>


                    {{-- PRICE + CART --}}

                    <div class="product-bottom">

                        <div class="product-price">

                            <strong>
                                {{ number_format($finalPrice) }}
                            </strong>

                            <span>
                                د.ع
                            </span>

                            @if($oldPrice)

                                <del>
                                    {{ number_format($oldPrice) }}
                                </del>

                            @endif

                        </div>


                        {{-- =================================================
                             ADD TO CART
                             يستخدم الـ JS المركزي الموجود في layouts.app
                        ================================================== --}}

                        <button
                            type="button"
                            class="add-cart-btn"
                            data-add-to-cart
                            data-product-id="{{ $product->id }}"
                            data-quantity="{{ $productAvailable && $storeAcceptingOrders ? 1 : 0 }}"
                            aria-label="{{ !$storeAcceptingOrders
                                ? 'المتجر متوقف حالياً'
                                : (!$productAvailable
                                    ? 'المنتج غير متوفر'
                                    : 'إضافة المنتج إلى السلة') }}"
                            @disabled(!$productAvailable || !$storeAcceptingOrders)
                        >

                            @if(!$storeAcceptingOrders)

                                المتجر متوقف

                            @elseif(!$productAvailable)

                                غير متوفر

                            @else

                                إضافة للسلة

                            @endif

                        </button>

                    </div>

                </div>

            </article>

        @empty

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div
                class="products-empty"
                style="grid-column: 1 / -1;"
            >

                @if(request('search') || request('category'))

                    <div class="products-empty-icon">
                        🔍
                    </div>

                    <h3>
                        ما لقينا منتجات
                    </h3>

                    <p>
                        جرّب تغير البحث أو القسم حتى تشوف منتجات أكثر
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="products-empty-reset"
                    >
                        عرض جميع المنتجات
                    </a>

                @else

                    <div class="products-empty-icon">
                        🛍️
                    </div>

                    <h3>
                        ماكو منتجات حالياً
                    </h3>

                    <p>
                        ما تمت إضافة أي منتجات للمتجر لحد الآن
                    </p>

                @endif

            </div>

        @endforelse

    </div>


    {{-- =========================================================
         PAGINATION
    ========================================================== --}}

    @if($products->hasPages())

        <nav
            class="products-pagination"
            aria-label="تنقل صفحات المنتجات"
        >

            {{-- PREVIOUS --}}

            @if($products->onFirstPage())

                <span
                    class="pagination-arrow disabled"
                    aria-disabled="true"
                >
                    →
                </span>

            @else

                <a
                    href="{{ $products->previousPageUrl() }}"
                    class="pagination-arrow"
                    aria-label="الصفحة السابقة"
                >
                    →
                </a>

            @endif


            {{-- FIRST PAGE --}}

            @if($products->currentPage() > 3)

                <a href="{{ $products->url(1) }}">
                    1
                </a>

                @if($products->currentPage() > 4)

                    <span class="pagination-dots">
                        ...
                    </span>

                @endif

            @endif


            {{-- CURRENT RANGE --}}

            @foreach(
                $products->getUrlRange(
                    max(1, $products->currentPage() - 1),
                    min(
                        $products->lastPage(),
                        $products->currentPage() + 1
                    )
                ) as $page => $url
            )

                @if($page == $products->currentPage())

                    <span class="active">
                        {{ $page }}
                    </span>

                @else

                    <a href="{{ $url }}">
                        {{ $page }}
                    </a>

                @endif

            @endforeach


            {{-- LAST PAGE --}}

            @if(
                $products->currentPage()
                <
                $products->lastPage() - 2
            )

                @if(
                    $products->currentPage()
                    <
                    $products->lastPage() - 3
                )

                    <span class="pagination-dots">
                        ...
                    </span>

                @endif

                <a href="{{ $products->url($products->lastPage()) }}">
                    {{ $products->lastPage() }}
                </a>

            @endif


            {{-- NEXT --}}

            @if($products->hasMorePages())

                <a
                    href="{{ $products->nextPageUrl() }}"
                    class="pagination-arrow"
                    aria-label="الصفحة التالية"
                >
                    ←
                </a>

            @else

                <span
                    class="pagination-arrow disabled"
                    aria-disabled="true"
                >
                    ←
                </span>

            @endif

        </nav>

    @endif

</div>

</section>


{{-- =========================================================
     NOTIFICATION TOAST
========================================================= --}}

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
    grid-template-columns:
        minmax(0, 1fr)
        220px
        220px;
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


/* =========================================================
   SEARCH
========================================================= */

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


/* =========================================================
   SELECTS
========================================================= */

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
    padding: 13px;
    overflow: hidden;
    box-sizing: border-box;
    background: #f3f4f6;
    cursor: pointer;
}


/* =========================================================
   WHITE INNER FRAME
========================================================= */

.product-image::before {
    content: "";
    position: absolute;
    inset: 13px;
    border-radius: 15px;
    background: #ffffff;
    border: 1px solid #eef0f3;
    box-shadow:
        0 4px 14px rgba(15, 23, 42, 0.035);
    z-index: 1;
    pointer-events: none;
}


/* =========================================================
   REAL PRODUCT IMAGE
========================================================= */

.product-image-real {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 22px;
    box-sizing: border-box;
    display: block;
    filter:
        drop-shadow(
            0 12px 16px rgba(15, 23, 42, 0.09)
        );
    transition:
        transform 0.35s ease,
        filter 0.35s ease;
}

.product-card:hover .product-image-real {
    transform:
        scale(1.035)
        translateY(-2px);
    filter:
        drop-shadow(
            0 17px 22px rgba(15, 23, 42, 0.13)
        );
}


/* =========================================================
   IMAGE PLACEHOLDER
========================================================= */

.product-image-placeholder {
    position: relative;
    z-index: 2;
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 25px;
    background:
        linear-gradient(
            145deg,
            #ffffff,
            #f8fafc
        );
    border: 1px solid #eef0f3;
    box-shadow:
        0 12px 28px rgba(15, 23, 42, 0.08);
    font-size: 65px;
    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease;
}

.product-card:hover .product-image-placeholder {
    transform:
        scale(1.05)
        translateY(-3px);
    box-shadow:
        0 17px 32px rgba(15, 23, 42, 0.12);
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
        border-color 0.2s ease,
        transform 0.2s ease,
        opacity 0.2s ease;
}

.product-favorite.active {
    background: #ef4444;
    border-color: #ef4444;
    color: #ffffff;
}

.product-favorite:hover {
    color: #ef4444;
    background: #ffffff;
    transform: scale(1.06);
}

.product-favorite.active:hover {
    background: #dc2626;
    border-color: #dc2626;
    color: #ffffff;
}

.product-favorite:disabled {
    cursor: wait;
    opacity: 0.7;
    transform: none;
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
   PRODUCT META
========================================================= */

.product-meta {
    display: flex;
    align-items: center;
    margin-bottom: auto;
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
    flex-wrap: wrap;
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

.product-price del {
    color: #9ca3af;
    font-size: 11px;
    font-weight: 600;
    text-decoration: line-through;
}


/* =========================================================
   ADD TO CART
========================================================= */

.add-cart-btn {
    min-width: 110px;
    height: 40px;
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 14px;
    border: 0;
    border-radius: 11px;
    background: #111827;
    color: #ffffff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    cursor: pointer;
    box-shadow:
        0 7px 16px rgba(17, 24, 39, 0.13);
    transition:
        background 0.2s ease,
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.add-cart-btn:hover {
    background: #4f46e5;
    transform: translateY(-2px);
    box-shadow:
        0 10px 20px rgba(79, 70, 229, 0.20);
}

.add-cart-btn:disabled {
    background: #e5e7eb;
    color: #9ca3af;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.add-cart-btn:disabled:hover {
    background: #e5e7eb;
    color: #9ca3af;
    transform: none;
    box-shadow: none;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.products-empty {
    padding: 70px 20px;
    text-align: center;
    direction: rtl;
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

.products-empty-reset {
    height: 42px;
    padding: 0 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 10px;
    background: #111827;
    color: #ffffff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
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

.products-pagination a,
.products-pagination span {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    border: 1px solid #e4e7ec;
    border-radius: 10px;
    background: #ffffff;
    color: #4b5563;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition:
        background 0.2s ease,
        border-color 0.2s ease,
        color 0.2s ease,
        transform 0.2s ease;
}

.products-pagination a:hover {
    color: #4f46e5;
    border-color: #c7d2fe;
    background: #ffffff;
    transform: translateY(-2px);
}

.products-pagination span.active {
    background: #111827;
    border-color: #111827;
    color: #ffffff;
}

.products-pagination .pagination-arrow {
    font-size: 16px;
}

.products-pagination .pagination-dots {
    width: auto;
    min-width: 20px;
    border: 0;
    background: transparent;
    color: #9ca3af;
    cursor: default;
}

.products-pagination .pagination-arrow.disabled {
    color: #cbd5e1;
    background: #f8fafc;
    border-color: #edf0f4;
    cursor: not-allowed;
    transform: none;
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
        padding: 10px;
    }

    .product-image::before {
        inset: 10px;
        border-radius: 13px;
    }

    .product-image-real {
        padding: 17px;
    }

    .product-image-placeholder {
        width: 100px;
        height: 100px;
        font-size: 55px;
        border-radius: 21px;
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
        min-width: 92px;
        height: 36px;
        padding: 0 10px;
        font-size: 10px;
        border-radius: 9px;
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
        padding: 8px;
    }

    .product-image::before {
        inset: 8px;
        border-radius: 11px;
    }

    .product-image-real {
        padding: 13px;
    }

    .product-image-placeholder {
        width: 88px;
        height: 88px;
        font-size: 47px;
        border-radius: 19px;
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

    .product-price del {
        font-size: 9px;
    }

    .add-cart-btn {
        min-width: 82px;
        height: 33px;
        padding: 0 8px;
        border-radius: 9px;
        font-size: 9px;
    }

    .products-pagination {
        margin-top: 36px;
        gap: 5px;
    }

    .products-pagination a,
    .products-pagination span {
        width: 35px;
        height: 35px;
        border-radius: 9px;
    }

    .products-pagination .pagination-dots {
        display: none;
    }

}

</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       ELEMENTS
    ========================================================== */

    const filterForm =
        document.getElementById('productsFilterForm');

    const searchInput =
        document.getElementById('productSearch');

    const searchClear =
        document.getElementById('searchClear');

    const categoryFilter =
        document.getElementById('categoryFilter');

    const sortProducts =
        document.getElementById('sortProducts');


    /* =========================================================
       AUTH STATE
    ========================================================== */

    const isAuthenticated =
        @json(auth()->check());

    const isEmailVerified =
        @json(
            auth()->check()
            && auth()->user()->hasVerifiedEmail()
        );

    const loginUrl =
        @json(route('login'));

    const verificationUrl =
        @json(route('verification.notice'));


    /* =========================================================
       TOAST
       يستخدم للمفضلة فقط
    ========================================================== */

    const toast =
        document.getElementById('productsToast');

    const toastIcon =
        document.getElementById('productsToastIcon');

    const toastTitle =
        document.getElementById('productsToastTitle');

    const toastMessage =
        document.getElementById('productsToastMessage');

    let toastTimer = null;


    function showProductsToast(
        message,
        type = 'success',
        title = null
    ) {

        if (!toast) {
            return;
        }

        clearTimeout(toastTimer);

        toast.classList.remove('error');


        if (type === 'error') {

            toast.classList.add('error');

            if (toastIcon) {
                toastIcon.textContent = '!';
            }

            if (toastTitle) {
                toastTitle.textContent =
                    title || 'تعذر تنفيذ العملية';
            }

        } else {

            if (toastIcon) {
                toastIcon.textContent = '✓';
            }

            if (toastTitle) {
                toastTitle.textContent =
                    title || 'تمت العملية';
            }

        }


        if (toastMessage) {
            toastMessage.textContent = message;
        }


        toast.classList.add('show');


        toastTimer = setTimeout(
            function () {
                toast.classList.remove('show');
            },
            3000
        );

    }


    /* =========================================================
       FILTER SUBMIT
    ========================================================== */

    function submitFilters() {

        if (!filterForm) {
            return;
        }

        filterForm.submit();

    }


    /* =========================================================
       CATEGORY FILTER
    ========================================================== */

    if (categoryFilter) {

        categoryFilter.addEventListener(
            'change',
            function () {
                submitFilters();
            }
        );

    }


    /* =========================================================
       SORT FILTER
    ========================================================== */

    if (sortProducts) {

        sortProducts.addEventListener(
            'change',
            function () {
                submitFilters();
            }
        );

    }


    /* =========================================================
       SEARCH
       - Enter = بحث مباشر
       - توقف المستخدم عن الكتابة = بحث تلقائي
    ========================================================== */

    let searchTimer = null;

    if (searchInput && filterForm) {

        searchInput.addEventListener(
            'input',
            function () {

                clearTimeout(searchTimer);

                searchTimer = setTimeout(
                    function () {
                        submitFilters();
                    },
                    700
                );

            }
        );


        searchInput.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    clearTimeout(searchTimer);

                    submitFilters();

                }

            }
        );

    }


    /* =========================================================
       CLEAR SEARCH
       يمسح البحث ويترك القسم والترتيب كما هما
    ========================================================== */

    if (
        searchClear &&
        searchInput &&
        filterForm
    ) {

        searchClear.addEventListener(
            'click',
            function () {

                clearTimeout(searchTimer);

                searchInput.value = '';

                submitFilters();

            }
        );

    }


    /* =========================================================
       PRODUCT DETAILS
    ========================================================== */

    document
        .querySelectorAll('.product-image')
        .forEach(function (image) {

            image.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target.closest(
                            '.product-favorite'
                        )
                    ) {
                        return;
                    }


                    const card =
                        image.closest(
                            '.product-card'
                        );

                    if (!card) {
                        return;
                    }


                    const productId =
                        card.dataset.productId;

                    if (!productId) {
                        return;
                    }


                    window.location.href =
                        '/products/' + productId;

                }
            );


            image.addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key === 'Enter' ||
                        event.key === ' '
                    ) {

                        event.preventDefault();


                        const card =
                            image.closest(
                                '.product-card'
                            );

                        if (!card) {
                            return;
                        }


                        const productId =
                            card.dataset.productId;

                        if (!productId) {
                            return;
                        }


                        window.location.href =
                            '/products/' + productId;

                    }

                }
            );

        });


    /* =========================================================
       UPDATE ALL FAVORITE BUTTONS
       لنفس المنتج
    ========================================================== */

    function updateFavoriteButtons(
        productId,
        favorited
    ) {

        document
            .querySelectorAll('.product-favorite')
            .forEach(function (button) {

                if (
                    button.dataset.productId !== productId
                ) {
                    return;
                }


                if (favorited) {

                    button.classList.add('active');

                    button.textContent = '♥';

                    button.setAttribute(
                        'aria-label',
                        'إزالة المنتج من المفضلة'
                    );

                } else {

                    button.classList.remove('active');

                    button.textContent = '♡';

                    button.setAttribute(
                        'aria-label',
                        'إضافة المنتج إلى المفضلة'
                    );

                }

            });

    }


    /* =========================================================
       FAVORITES
    ========================================================== */

    document
        .querySelectorAll('.product-favorite')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                async function (event) {

                    event.preventDefault();

                    event.stopPropagation();


                    /* =========================
                       GUEST
                    ========================= */

                    if (!isAuthenticated) {

                        window.location.href =
                            loginUrl;

                        return;

                    }


                    /* =========================
                       EMAIL NOT VERIFIED
                    ========================= */

                    if (!isEmailVerified) {

                        window.location.href =
                            verificationUrl;

                        return;

                    }


                    /* =========================
                       PREVENT DOUBLE CLICK
                    ========================= */

                    if (button.disabled) {
                        return;
                    }


                    const productId =
                        button.dataset.productId;

                    if (!productId) {

                        showProductsToast(
                            'تعذر تحديد المنتج',
                            'error'
                        );

                        return;

                    }


                    const isFavorite =
                        button.classList.contains(
                            'active'
                        );


                    const url =
                        isFavorite
                            ? button.dataset.destroyUrl
                            : button.dataset.storeUrl;


                    if (!url) {

                        showProductsToast(
                            'تعذر تنفيذ العملية حالياً',
                            'error'
                        );

                        return;

                    }


                    button.disabled = true;


                    try {

                        const response =
                            await fetch(
                                url,
                                {
                                    method:
                                        isFavorite
                                            ? 'DELETE'
                                            : 'POST',

                                    headers: {

                                        'X-CSRF-TOKEN':
                                            '{{ csrf_token() }}',

                                        'Accept':
                                            'application/json',

                                        'X-Requested-With':
                                            'XMLHttpRequest'

                                    }

                                }
                            );


                        /* =========================
                           AUTH / CSRF
                        ========================= */

                        if (
                            response.status === 401 ||
                            response.status === 419
                        ) {

                            window.location.href =
                                loginUrl;

                            return;

                        }


                        let data = {};


                        try {

                            data =
                                await response.json();

                        } catch (jsonError) {

                            throw new Error(
                                'تعذر قراءة استجابة الخادم'
                            );

                        }


                        if (!response.ok) {

                            throw new Error(
                                data.message ||
                                'تعذر تنفيذ العملية'
                            );

                        }


                        /* =========================
                           UPDATE UI
                        ========================= */

                        updateFavoriteButtons(
                            productId,
                            Boolean(data.favorited)
                        );


                        /* =========================
                           UPDATE NAVBAR FAVORITE COUNT
                        ========================= */

                        if (
                            typeof data.favorite_count !== 'undefined' &&
                            typeof window.updateFavoriteCount === 'function'
                        ) {

                            window.updateFavoriteCount(
                                data.favorite_count
                            );

                        }


                        if (data.favorited) {

                            showProductsToast(
                                data.message ||
                                'تمت إضافة المنتج إلى المفضلة'
                            );

                        } else {

                            showProductsToast(
                                data.message ||
                                'تمت إزالة المنتج من المفضلة'
                            );

                        }


                    } catch (error) {

                        showProductsToast(
                            error.message ||
                            'تعذر تنفيذ العملية حالياً',
                            'error'
                        );

                    } finally {

                        button.disabled = false;

                    }

                }
            );

        });


    /* =========================================================
       ADD TO CART

       ماكو كود هنا.

       الإضافة للسلة تتم من الـ JS المركزي الموجود
       في layouts.app عن طريق:

       [data-add-to-cart]

       والزر يرسل:

       - product_id
       - quantity

       والـ Backend يعيد التحقق من:

       - auth
       - verified
       - store status
       - product visibility
       - stock
       - quantity
       - locking
    ========================================================== */


    /* =========================================================
       MOBILE FILTER BUTTON
    ========================================================== */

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


                    const input =
                        document.getElementById(
                            'productSearch'
                        );


                    if (input) {

                        setTimeout(
                            function () {
                                input.focus();
                            },
                            450
                        );

                    }

                }

            }
        );

    }


    /* =========================================================
       TOAST CLOSE
    ========================================================== */

    const toastClose =
        document.getElementById(
            'productsToastClose'
        );


    if (toast && toastClose) {

        toastClose.addEventListener(
            'click',
            function () {

                clearTimeout(toastTimer);

                toast.classList.remove(
                    'show'
                );

            }
        );

    }

});
</script>

@endsection