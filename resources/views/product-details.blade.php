@extends('layouts.app')

@section('title', $product->name)

@section('content')

@php
$discount = $product->activeDiscount;

```
$finalPrice = $discount
    ? $discount->discountedPrice()
    : $product->price;

$oldPrice = $discount
    ? $product->price
    : $product->old_price;

$stock = (int) $product->stock;

/*
 * يجب أن يرسل الـController هذه القيمة بشكل صريح.
 * لا نفترض أن المتجر يستقبل الطلبات عند غيابها.
 */
$storeAcceptingOrders = (bool) ($storeAcceptingOrders ?? false);
```

@endphp

<div class="product-page">

```
<div class="product-container">

    {{-- =========================
         BREADCRUMB
    ========================= --}}

    <div class="breadcrumb">

        <a href="{{ route('home') }}">
            الرئيسية
        </a>

        <span>/</span>

        <a href="{{ route('products.index') }}">
            المنتجات
        </a>

        <span>/</span>

        <span>
            {{ $product->name }}
        </span>

    </div>

    {{-- =========================
         PRODUCT
    ========================= --}}

    <div
        class="product-details"
        data-product-id="{{ $product->id }}"
        data-product-name="{{ $product->name }}"
        data-stock="{{ $stock }}"
        data-store-accepting-orders="{{ $storeAcceptingOrders ? 'true' : 'false' }}"
    >

        {{-- =========================
             GALLERY
        ========================= --}}

        <div class="product-gallery">

            <div class="main-image">

                @if ($product->image_path)

                    <img
                        src="{{ asset('storage/' . $product->image_path) }}"
                        alt="{{ $product->name }}"
                        id="mainProductImage"
                    >

                @else

                    <div
                        class="product-placeholder"
                        id="mainProductImage"
                    >
                        {{ $product->icon ?? '🛍️' }}
                    </div>

                @endif

                @if ($discount)

                    <span class="discount-badge">
                        خصم
                    </span>

                @endif

            </div>

        </div>

        {{-- =========================
             PRODUCT INFO
        ========================= --}}

        <div class="product-info">

            @if ($product->category)

                <a
                    href="{{ route('products.index', [
                        'category' => $product->category->id
                    ]) }}"
                    class="product-category"
                >
                    {{ $product->category->name }}
                </a>

            @endif

            <h1 class="product-title">
                {{ $product->name }}
            </h1>

            {{-- =========================
                 PRICE
            ========================= --}}

            <div class="price-section">

                <div class="current-price">

                    {{ number_format($finalPrice) }}

                    <span>
                        د.ع
                    </span>

                </div>

                @if ($oldPrice && $oldPrice > $finalPrice)

                    <div class="old-price">
                        {{ number_format($oldPrice) }} د.ع
                    </div>

                @endif

            </div>

            {{-- =========================
                 DESCRIPTION
            ========================= --}}

            @if ($product->description)

                <div class="description">
                    {{ $product->description }}
                </div>

            @endif

            {{-- =========================
                 STOCK
            ========================= --}}

            <div class="stock-status">

                @if ($stock > 0)

                    <span class="stock-dot available"></span>

                    <span>
                        متوفر في المخزون
                    </span>

                @else

                    <span class="stock-dot unavailable"></span>

                    <span>
                        غير متوفر حالياً
                    </span>

                @endif

            </div>

            {{-- =========================
                 STORE STATUS
            ========================= --}}

            @if (! $storeAcceptingOrders)

                <div class="store-alert">

                    <span class="store-alert-icon">
                        ⚠️
                    </span>

                    <span>
                        المتجر متوقف حالياً عن استقبال الطلبات.
                    </span>

                </div>

            @endif

            {{-- =========================
                 ACTIONS
            ========================= --}}

            <div class="product-actions">

                {{-- FAVORITE --}}

                <button
                    type="button"
                    class="favorite-btn {{ $isFavorite ? 'active' : '' }}"
                    id="favoriteBtn"
                    data-product-id="{{ $product->id }}"
                    data-store-url="{{ route('favorites.store', $product) }}"
                    data-destroy-url="{{ route('favorites.destroy', $product) }}"
                    aria-label="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}"
                >
                    {{ $isFavorite ? '♥' : '♡' }}
                </button>

                {{-- QUANTITY --}}

                <div class="quantity-control">

                    <button
                        type="button"
                        class="quantity-btn"
                        id="decreaseQuantity"
                        aria-label="تقليل الكمية"
                    >
                        −
                    </button>

                    <input
                        type="number"
                        id="quantityInput"
                        value="1"
                        min="1"
                        max="{{ max($stock, 1) }}"
                        inputmode="numeric"
                    >

                    <button
                        type="button"
                        class="quantity-btn"
                        id="increaseQuantity"
                        aria-label="زيادة الكمية"
                    >
                        +
                    </button>

                </div>

                {{-- ADD TO CART --}}

                <button
                    type="button"
                    class="add-to-cart"
                    data-add-to-cart
                    data-product-id="{{ $product->id }}"
                    data-quantity="1"
                    @disabled(
                        $stock < 1 ||
                        ! $storeAcceptingOrders
                    )
                >
                    <span>
                        🛒
                    </span>

                    <span>
                        أضف للسلة
                    </span>
                </button>

            </div>

            {{-- =========================
                 PRODUCT INFO BOX
            ========================= --}}

            <div class="product-meta">

                <div class="meta-item">

                    <span class="meta-label">
                        الحالة
                    </span>

                    <span class="meta-value">
                        {{ $stock > 0 ? 'متوفر' : 'غير متوفر' }}
                    </span>

                </div>

                @if ($product->sku)

                    <div class="meta-item">

                        <span class="meta-label">
                            SKU
                        </span>

                        <span class="meta-value">
                            {{ $product->sku }}
                        </span>

                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- =========================
         RELATED PRODUCTS
    ========================= --}}

    @if ($relatedProducts->isNotEmpty())

        <section class="related-section">

            <div class="section-header">

                <div>

                    <span class="section-kicker">
                        قد يعجبك أيضاً
                    </span>

                    <h2>
                        منتجات مشابهة
                    </h2>

                </div>

                <a
                    href="{{ route('products.index', [
                        'category' => $product->category_id
                    ]) }}"
                    class="view-all"
                >
                    عرض الكل
                </a>

            </div>

            <div class="related-grid">

                @foreach ($relatedProducts as $related)

                    @php
                        $relatedDiscount = $related->activeDiscount;

                        $relatedFinalPrice = $relatedDiscount
                            ? $relatedDiscount->discountedPrice()
                            : $related->price;

                        $relatedOldPrice = $relatedDiscount
                            ? $related->price
                            : $related->old_price;
                    @endphp

                    <article class="related-card">

                        <a
                            href="{{ route('products.show', $related->id) }}"
                            class="related-image"
                        >

                            @if ($related->image_path)

                                <img
                                    src="{{ asset('storage/' . $related->image_path) }}"
                                    alt="{{ $related->name }}"
                                >

                            @else

                                <div class="related-placeholder">
                                    {{ $related->icon ?? '🛍️' }}
                                </div>

                            @endif

                            @if ($relatedDiscount)

                                <span class="related-discount">
                                    خصم
                                </span>

                            @endif

                        </a>

                        <div class="related-content">

                            @if ($related->category)

                                <span class="related-category">
                                    {{ $related->category->name }}
                                </span>

                            @endif

                            <a
                                href="{{ route('products.show', $related->id) }}"
                                class="related-title"
                            >
                                {{ $related->name }}
                            </a>

                            <div class="related-bottom">

                                <div class="related-price">

                                    <strong>
                                        {{ number_format($relatedFinalPrice) }}
                                        د.ع
                                    </strong>

                                    @if (
                                        $relatedOldPrice &&
                                        $relatedOldPrice > $relatedFinalPrice
                                    )

                                        <del>
                                            {{ number_format($relatedOldPrice) }}
                                            د.ع
                                        </del>

                                    @endif

                                </div>

                                <button
                                    type="button"
                                    class="related-cart"
                                    data-add-to-cart
                                    data-product-id="{{ $related->id }}"
                                    data-quantity="1"
                                >
                                    🛒
                                </button>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>

    @endif

</div>
```

</div>

<style>

/* =========================
   PAGE
========================= */

.product-page {
    min-height: calc(100vh - 80px);
    padding: 40px 20px 80px;
    background:
        linear-gradient(
            180deg,
            #f8fafc 0%,
            #ffffff 100%
        );
}

.product-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

/* =========================
   BREADCRUMB
========================= */

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 28px;
    color: #94a3b8;
    font-size: 12px;
    flex-wrap: wrap;
}

.breadcrumb a {
    color: #64748b;
    transition: .2s;
}

.breadcrumb a:hover {
    color: #4f46e5;
}

/* =========================
   PRODUCT DETAILS
========================= */

.product-details {
    display: grid;
    grid-template-columns:
        minmax(0, 1.05fr)
        minmax(0, .95fr);
    gap: 60px;
    align-items: start;
}

/* =========================
   GALLERY
========================= */

.product-gallery {
    position: sticky;
    top: 105px;
}

.main-image {
    position: relative;
    width: 100%;
    height: 540px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 24px;
    background:
        linear-gradient(
            145deg,
            #f8fafc,
            #eef2ff
        );
    border: 1px solid #eef2f7;
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-placeholder {
    width: 230px;
    height: 230px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 40px;
    background: rgba(255, 255, 255, .65);
    font-size: 110px;
}

.discount-badge {
    position: absolute;
    top: 18px;
    right: 18px;
    padding: 7px 12px;
    border-radius: 9px;
    background: #ef4444;
    color: white;
    font-size: 11px;
    font-weight: 800;
    z-index: 2;
}

/* =========================
   PRODUCT INFO
========================= */

.product-info {
    padding-top: 8px;
}

.product-category {
    display: inline-block;
    margin-bottom: 12px;
    color: #6366f1;
    font-size: 12px;
    font-weight: 700;
}

.product-title {
    margin: 0 0 20px;
    color: #111827;
    font-size: 36px;
    line-height: 1.35;
    font-weight: 800;
    letter-spacing: -.6px;
}

/* =========================
   PRICE
========================= */

.price-section {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.current-price {
    color: #111827;
    font-size: 30px;
    font-weight: 800;
}

.current-price span {
    font-size: 15px;
    font-weight: 700;
    color: #475569;
}

.old-price {
    color: #94a3b8;
    font-size: 14px;
    text-decoration: line-through;
}

/* =========================
   DESCRIPTION
========================= */

.description {
    margin-bottom: 22px;
    color: #64748b;
    font-size: 14px;
    line-height: 2;
    white-space: pre-line;
}

/* =========================
   STOCK
========================= */

.stock-status {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
}

.stock-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.stock-dot.available {
    background: #22c55e;
}

.stock-dot.unavailable {
    background: #ef4444;
}

/* =========================
   STORE ALERT
========================= */

.store-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding: 12px 14px;
    border: 1px solid #fde68a;
    border-radius: 11px;
    background: #fffbeb;
    color: #92400e;
    font-size: 12px;
    font-weight: 600;
}

.store-alert-icon {
    flex-shrink: 0;
}

/* =========================
   ACTIONS
========================= */

.product-actions {
    display: grid;
    grid-template-columns:
        52px
        125px
        minmax(0, 1fr);
    gap: 10px;
    margin-top: 25px;
}

.favorite-btn {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    background: white;
    color: #64748b;
    font-size: 25px;
    transition: .2s;
}

.favorite-btn:hover {
    background: #fef2f2;
    color: #ef4444;
    border-color: #fecaca;
}

.favorite-btn.active {
    background: #fef2f2;
    color: #ef4444;
    border-color: #fecaca;
}

.favorite-btn:disabled {
    cursor: wait;
    opacity: .6;
}

/* =========================
   QUANTITY
========================= */

.quantity-control {
    height: 52px;
    display: grid;
    grid-template-columns:
        38px
        1fr
        38px;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    background: white;
    overflow: hidden;
}

.quantity-btn {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    color: #374151;
    font-size: 20px;
    transition: .2s;
}

.quantity-btn:hover {
    background: #f3f4f6;
}

.quantity-btn:disabled {
    color: #cbd5e1;
    cursor: not-allowed;
}

#quantityInput {
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    background: transparent;
    color: #111827;
    font-size: 14px;
    font-weight: 700;
    text-align: center;
}

#quantityInput::-webkit-inner-spin-button,
#quantityInput::-webkit-outer-spin-button {
    appearance: none;
    margin: 0;
}

#quantityInput {
    appearance: textfield;
}

/* =========================
   ADD CART
========================= */

.add-to-cart {
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 13px;
    background: #111827;
    color: white;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
}

.add-to-cart:hover:not(:disabled) {
    background: #1f2937;
    transform: translateY(-1px);
}

.add-to-cart:disabled {
    background: #cbd5e1;
    color: #f8fafc;
    cursor: not-allowed;
    transform: none;
}

/* =========================
   META
========================= */

.product-meta {
    display: grid;
    grid-template-columns:
        repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.meta-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.meta-label {
    color: #94a3b8;
    font-size: 10px;
    font-weight: 600;
}

.meta-value {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

/* =========================
   RELATED
========================= */

.related-section {
    margin-top: 90px;
}

.section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.section-kicker {
    display: block;
    margin-bottom: 5px;
    color: #6366f1;
    font-size: 11px;
    font-weight: 700;
}

.section-header h2 {
    margin: 0;
    color: #111827;
    font-size: 25px;
    font-weight: 800;
}

.view-all {
    color: #4f46e5;
    font-size: 12px;
    font-weight: 700;
}

.related-grid {
    display: grid;
    grid-template-columns:
        repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.related-card {
    overflow: hidden;
    border: 1px solid #eef2f7;
    border-radius: 16px;
    background: white;
    box-shadow:
        0 5px 20px rgba(15, 23, 42, .035);
    transition: .25s;
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow:
        0 15px 35px rgba(15, 23, 42, .08);
}

.related-image {
    position: relative;
    height: 190px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background:
        linear-gradient(
            145deg,
            #f8fafc,
            #eef2ff
        );
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .25s;
}

.related-card:hover .related-image img {
    transform: scale(1.04);
}

.related-placeholder {
    font-size: 65px;
}

.related-discount {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 8px;
    border-radius: 7px;
    background: #ef4444;
    color: white;
    font-size: 9px;
    font-weight: 800;
}

.related-content {
    padding: 14px;
}

.related-category {
    display: block;
    margin-bottom: 6px;
    color: #6366f1;
    font-size: 9px;
    font-weight: 700;
}

.related-title {
    display: block;
    margin-bottom: 12px;
    overflow: hidden;
    color: #1e293b;
    font-size: 13px;
    font-weight: 750;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.related-title:hover {
    color: #4f46e5;
}

.related-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.related-price {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}

.related-price strong {
    color: #111827;
    font-size: 12px;
    white-space: nowrap;
}

.related-price del {
    color: #94a3b8;
    font-size: 9px;
    white-space: nowrap;
}

.related-cart {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 9px;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 14px;
    transition: .2s;
}

.related-cart:hover {
    background: #6366f1;
    color: white;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 950px) {

    .product-details {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .product-gallery {
        position: static;
    }

    .main-image {
        height: 480px;
    }

    .related-grid {
        grid-template-columns:
            repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {

    .product-page {
        padding:
            30px 14px 60px;
    }

    .product-details {
        gap: 30px;
    }

    .main-image {
        height: 400px;
        border-radius: 18px;
    }

    .product-title {
        font-size: 28px;
    }

    .current-price {
        font-size: 25px;
    }

    .product-actions {
        grid-template-columns:
            48px
            115px
            minmax(0, 1fr);
        gap: 8px;
    }

    .favorite-btn {
        width: 48px;
        height: 48px;
    }

    .quantity-control {
        height: 48px;
    }

    .add-to-cart {
        height: 48px;
        font-size: 12px;
    }

    .related-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 500px) {

    .main-image {
        height: 330px;
    }

    .product-placeholder {
        width: 170px;
        height: 170px;
        border-radius: 30px;
        font-size: 80px;
    }

    .product-title {
        font-size: 24px;
    }

    .product-actions {
        grid-template-columns:
            46px
            105px
            minmax(0, 1fr);
    }

    .product-meta {
        grid-template-columns: 1fr;
    }

    .related-section {
        margin-top: 60px;
    }

    .related-grid {
        grid-template-columns: 1fr;
    }

    .related-image {
        height: 220px;
    }
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =========================
       ELEMENTS
    ========================= */

    const productDetails =
        document.querySelector('.product-details');

    const favoriteBtn =
        document.getElementById('favoriteBtn');

    const quantityInput =
        document.getElementById('quantityInput');

    const decreaseQuantity =
        document.getElementById('decreaseQuantity');

    const increaseQuantity =
        document.getElementById('increaseQuantity');

    /* =========================
       AUTH
    ========================= */

    const isAuthenticated =
        @json(auth()->check());

    const isEmailVerified =
        @json(
            auth()->check() &&
            auth()->user()->hasVerifiedEmail()
        );

    const loginUrl =
        @json(route('login'));

    const verificationUrl =
        @json(route('verification.notice'));

    /* =========================
       CSRF
    ========================= */

    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

    /* =========================
       PRODUCT DATA
    ========================= */

    const stock =
        parseInt(
            productDetails?.dataset.stock || '0',
            10
        );

    const storeAcceptingOrders =
        productDetails?.dataset.storeAcceptingOrders ===
        'true';

    /* =========================
       TOAST
    ========================= */

    function showProductToast(
        message,
        type = 'success'
    ) {

        if (
            typeof showToast === 'function'
        ) {

            showToast(
                message,
                type
            );

            return;
        }

        let toast =
            document.getElementById(
                'productPageToast'
            );

        if (!toast) {

            toast =
                document.createElement('div');

            toast.id =
                'productPageToast';

            toast.style.position =
                'fixed';

            toast.style.bottom =
                '25px';

            toast.style.right =
                '25px';

            toast.style.padding =
                '14px 20px';

            toast.style.borderRadius =
                '12px';

            toast.style.background =
                '#111';

            toast.style.color =
                '#fff';

            toast.style.fontSize =
                '14px';

            toast.style.zIndex =
                '99999';

            toast.style.opacity =
                '0';

            toast.style.visibility =
                'hidden';

            toast.style.transform =
                'translateY(15px)';

            toast.style.transition =
                '.25s';

            document.body.appendChild(
                toast
            );
        }

        toast.textContent =
            message;

        toast.style.opacity =
            '1';

        toast.style.visibility =
            'visible';

        toast.style.transform =
            'translateY(0)';

        clearTimeout(
            toast._hideTimer
        );

        toast._hideTimer =
            setTimeout(
                function () {

                    toast.style.opacity =
                        '0';

                    toast.style.visibility =
                        'hidden';

                    toast.style.transform =
                        'translateY(15px)';

                },
                2500
            );
    }

    /* =========================
       QUANTITY
    ========================= */

    function normalizeQuantity() {

        if (!quantityInput) {
            return;
        }

        let quantity =
            parseInt(
                quantityInput.value || '1',
                10
            );

        if (!Number.isInteger(quantity)) {
            quantity = 1;
        }

        if (quantity < 1) {
            quantity = 1;
        }

        if (
            stock > 0 &&
            quantity > stock
        ) {
            quantity =
                stock;
        }

        quantityInput.value =
            quantity;

        updateQuantityButtons();
    }

    function updateQuantityButtons() {

        if (!quantityInput) {
            return;
        }

        const quantity =
            parseInt(
                quantityInput.value || '1',
                10
            );

        if (decreaseQuantity) {

            decreaseQuantity.disabled =
                quantity <= 1;
        }

        if (increaseQuantity) {

            increaseQuantity.disabled =
                stock < 1 ||
                quantity >= stock;
        }
    }

    if (decreaseQuantity) {

        decreaseQuantity.addEventListener(
            'click',
            function () {

                if (!quantityInput) {
                    return;
                }

                let quantity =
                    parseInt(
                        quantityInput.value || '1',
                        10
                    );

                if (quantity > 1) {

                    quantity--;

                    quantityInput.value =
                        quantity;
                }

                updateQuantityButtons();
            }
        );
    }

    if (increaseQuantity) {

        increaseQuantity.addEventListener(
            'click',
            function () {

                if (!quantityInput) {
                    return;
                }

                let quantity =
                    parseInt(
                        quantityInput.value || '1',
                        10
                    );

                if (
                    stock > 0 &&
                    quantity < stock
                ) {

                    quantity++;

                    quantityInput.value =
                        quantity;
                }

                updateQuantityButtons();
            }
        );
    }

    if (quantityInput) {

        quantityInput.addEventListener(
            'input',
            function () {
                normalizeQuantity();
            }
        );

        quantityInput.addEventListener(
            'change',
            function () {
                normalizeQuantity();
            }
        );
    }

    normalizeQuantity();

    /* =========================
       SYNC QUANTITY WITH CART
    ========================= */

    const addToCartButton =
        productDetails?.querySelector(
            '[data-add-to-cart]'
        );

    if (
        addToCartButton &&
        quantityInput
    ) {

        addToCartButton.addEventListener(
            'click',
            function () {

                normalizeQuantity();

                const quantity =
                    parseInt(
                        quantityInput.value || '1',
                        10
                    );

                addToCartButton.dataset.quantity =
                    quantity;
            }
        );
    }

    /* =========================
       FAVORITE
    ========================= */

    if (favoriteBtn) {

        favoriteBtn.addEventListener(
            'click',
            async function () {

                if (
                    favoriteBtn.disabled
                ) {
                    return;
                }

                if (!isAuthenticated) {

                    window.location.href =
                        loginUrl;

                    return;
                }

                if (!isEmailVerified) {

                    window.location.href =
                        verificationUrl;

                    return;
                }

                const isCurrentlyFavorite =
                    favoriteBtn.classList.contains(
                        'active'
                    );

                const url =
                    isCurrentlyFavorite
                        ? favoriteBtn.dataset.destroyUrl
                        : favoriteBtn.dataset.storeUrl;

                if (!url) {

                    showProductToast(
                        'تعذر تنفيذ العملية حالياً.',
                        'error'
                    );

                    return;
                }

                favoriteBtn.disabled =
                    true;

                try {

                    const response =
                        await fetch(
                            url,
                            {
                                method:
                                    isCurrentlyFavorite
                                        ? 'DELETE'
                                        : 'POST',

                                headers: {

                                    'Accept':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrfToken,

                                    'X-Requested-With':
                                        'XMLHttpRequest',
                                },
                            }
                        );

                    if (
                        response.status === 401
                    ) {

                        window.location.href =
                            loginUrl;

                        return;
                    }

                    if (
                        response.status === 419
                    ) {

                        showProductToast(
                            'انتهت الجلسة، أعد تحميل الصفحة وحاول مرة أخرى.',
                            'error'
                        );

                        return;
                    }

                    const data =
                        await response.json();

                    if (!response.ok) {

                        throw new Error(
                            data.message ||
                            'تعذر تنفيذ العملية حالياً.'
                        );
                    }

                    /* =========================
                       تحديث حالة الزر
                    ========================= */

                    if (data.favorited) {

                        favoriteBtn.classList.add(
                            'active'
                        );

                        favoriteBtn.textContent =
                            '♥';

                        favoriteBtn.setAttribute(
                            'aria-label',
                            'إزالة من المفضلة'
                        );

                    } else {

                        favoriteBtn.classList.remove(
                            'active'
                        );

                        favoriteBtn.textContent =
                            '♡';

                        favoriteBtn.setAttribute(
                            'aria-label',
                            'إضافة للمفضلة'
                        );
                    }

                    /* =========================
                       تحديث عداد Navbar
                    ========================= */

                    if (
                        typeof data.favorite_count !==
                            'undefined' &&
                        typeof window.updateFavoriteCount ===
                            'function'
                    ) {

                        window.updateFavoriteCount(
                            data.favorite_count
                        );
                    }

                    showProductToast(
                        data.message ||
                        (
                            data.favorited
                                ? 'تمت إضافة المنتج إلى المفضلة'
                                : 'تمت إزالة المنتج من المفضلة'
                        )
                    );

                } catch (error) {

                    showProductToast(
                        error.message ||
                        'تعذر تنفيذ العملية حالياً.',
                        'error'
                    );

                } finally {

                    favoriteBtn.disabled =
                        false;
                }
            }
        );
    }

});

</script>

@endsection
