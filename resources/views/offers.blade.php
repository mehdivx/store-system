@extends('layouts.app')

@section('title', 'العروض')
@section('content')

<div class="offers-page">

    {{-- Header --}}
    <div class="offers-header">

        <div>

            <span class="header-badge">
                عروض المتجر
            </span>

            <h1>
                العروض
            </h1>

            <p>
                استفد من الخصومات الحالية على منتجاتنا
            </p>

        </div>

        <a
            href="{{ route('products.index') }}"
            class="back-link"
        >
            ← تصفح جميع المنتجات
        </a>

    </div>


    {{-- Offers Summary --}}
    <div class="offers-summary">

        <div class="summary-card">

            <div class="summary-icon">
                🏷️
            </div>

            <div>
                <strong>
                    {{ number_format($products->total()) }}
                </strong>

                <span>
                    المنتجات المخفضة
                </span>
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                🔥
            </div>

            <div>
                <strong>
                    عروض
                </strong>

                <span>
                    خصومات متاحة الآن
                </span>
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                ⚡
            </div>

            <div>
                <strong>
                    لفترة محدودة
                </strong>

                <span>
                    لا تفوّت العرض
                </span>
            </div>

        </div>

    </div>


    {{-- Toolbar --}}
    <div class="offers-toolbar">

        <div>

            <h2>
                العروض الحالية
            </h2>

            <span>

                @if ($products->total() === 1)

                    عرض واحد

                @elseif ($products->total() === 2)

                    عرضان

                @else

                    {{ number_format($products->total()) }} عروض

                @endif

            </span>

        </div>

    </div>


    @if ($products->count())

        {{-- Offers Grid --}}
        <div class="offers-grid">

            @foreach ($products as $product)

                @php

                    $discount = $product->activeDiscount;

                    $originalPrice = $product->price;

                    $discountedPrice = $discount
                        ? $discount->discountedPrice()
                        : $product->price;

                    $discountAmount =
                        max(
                            0,
                            $originalPrice - $discountedPrice
                        );

                    $discountPercentage =
                        $originalPrice > 0
                            ? round(
                                ($discountAmount / $originalPrice) * 100
                            )
                            : 0;

                @endphp


                <article class="offer-card">

                    {{-- Product Image --}}
                    <div class="offer-image-wrapper">

                        @if ($product->image_path)

                            <img
                                src="{{ asset('storage/' . $product->image_path) }}"
                                alt="{{ $product->name }}"
                                class="offer-image"
                            >

                        @elseif ($product->icon)

                            <div class="offer-icon">
                                {{ $product->icon }}
                            </div>

                        @else

                            <div class="offer-placeholder">
                                🛍️
                            </div>

                        @endif


                        {{-- Discount Badge --}}
                        @if ($discountPercentage > 0)

                            <span class="discount-badge">
                                خصم {{ $discountPercentage }}%
                            </span>

                        @endif


                        {{-- Favorite --}}
                    @php
    $isFavorite = isset($favoriteProductIds[$product->id]);
@endphp

<button
    type="button"
    class="offer-favorite {{ $isFavorite ? 'active' : '' }}"
    data-product-id="{{ $product->id }}"
    data-store-url="{{ route('favorites.store', $product) }}"
    data-destroy-url="{{ route('favorites.destroy', $product) }}"
    aria-label="{{ $isFavorite ? 'إزالة المنتج من المفضلة' : 'إضافة المنتج إلى المفضلة' }}"
>
    {{ $isFavorite ? '♥' : '♡' }}
</button>

                    </div>


                    {{-- Product Content --}}
                    <div class="offer-content">

                        @if ($product->category)

                            <span class="offer-category">
                                {{ $product->category->name }}
                            </span>

                        @endif


                        <h3 class="offer-title">
                            {{ $product->name }}
                        </h3>


                        @if ($product->description)

                            <p class="offer-description">
                                {{ \Illuminate\Support\Str::limit(
                                    $product->description,
                                    90
                                ) }}
                            </p>

                        @endif


                        {{-- Prices --}}
                        <div class="offer-prices">

                            <div class="price-current">

                                {{ number_format($discountedPrice) }}

                                <span>
                                    د.ع
                                </span>

                            </div>


                            <div class="price-old">

                                {{ number_format($originalPrice) }}

                                <span>
                                    د.ع
                                </span>

                            </div>

                        </div>


                        {{-- Saving --}}
                        @if ($discountAmount > 0)
<!-- 
                            <div class="saving-row">

                                <span>
                                    وفّر
                                </span>

                                <strong>
                                    {{ number_format($discountAmount) }}
                                    د.ع
                                </strong>

                            </div> -->

                        @endif


                        {{-- Offer Duration --}}
                        @if ($discount)
<!-- 
                            <div class="offer-duration">

                                <span class="duration-icon">
                                    ⏱
                                </span>

                                <span>

                                    العرض مستمر حتى

                                    <strong>
                                        {{ $discount->ends_at->format('d/m/Y') }}
                                    </strong>

                                </span>

                            </div> -->

                        @endif


                        {{-- Action --}}
                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="offer-button"
                        >

                            عرض المنتج

                            <b>
                                ←
                            </b>

                        </a>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- Pagination --}}
        @if ($products->hasPages())

            <div class="offers-pagination">

                {{ $products->links() }}

            </div>

        @endif


    @else

        {{-- Empty State --}}
        <div class="empty-offers">

            <div class="empty-icon">
                🏷️
            </div>

            <h2>
                لا توجد عروض حاليًا
            </h2>

            <p>
                لا توجد منتجات عليها خصومات متاحة في الوقت الحالي
            </p>

            <a
                href="{{ route('products.index') }}"
            >
                تصفح المنتجات
            </a>

        </div>

    @endif

</div>
<div
    class="offers-toast"
    id="offersToast"
    role="status"
    aria-live="polite"
>
    <div
        class="offers-toast-icon"
        id="offersToastIcon"
    >
        ✓
    </div>

    <div class="offers-toast-content">
        <strong id="offersToastTitle">
            تمت العملية
        </strong>

        <span id="offersToastMessage">
            تمت العملية بنجاح
        </span>
    </div>

    <button
        type="button"
        class="offers-toast-close"
        id="offersToastClose"
        aria-label="إغلاق"
    >
        ×
    </button>
</div>

<style>

    * {
        box-sizing: border-box;
    }


    .offers-page {

        max-width: 1100px;

        margin: 0 auto;

        padding: 45px 20px 80px;

        direction: rtl;
    }


    /* =========================
       HEADER
    ========================= */

    .offers-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 20px;

        margin-bottom: 35px;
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


    .offers-header h1 {

        margin: 0 0 8px;

        font-size: 32px;

        color: #111827;

        font-weight: 800;
    }


    .offers-header p {

        margin: 0;

        color: #6b7280;

        font-size: 15px;
    }


    .back-link {

        text-decoration: none;

        color: #4f46e5;

        font-weight: 700;

        white-space: nowrap;
    }


    /* =========================
       SUMMARY
    ========================= */

    .offers-summary {

        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 15px;

        margin-bottom: 35px;
    }


    .summary-card {

        display: flex;

        align-items: center;

        gap: 15px;

        padding: 20px;

        background: white;

        border: 1px solid #e5e7eb;

        border-radius: 18px;

        box-shadow:
            0 7px 25px rgba(15, 23, 42, 0.04);
    }


    .summary-icon {

        width: 48px;

        height: 48px;

        border-radius: 14px;

        background: #f5f7ff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 20px;

        flex-shrink: 0;
    }


    .summary-card > div:last-child {

        display: flex;

        flex-direction: column;

        gap: 4px;
    }


    .summary-card strong {

        font-size: 18px;

        color: #111827;
    }


    .summary-card span {

        font-size: 12px;

        color: #6b7280;
    }


    /* =========================
       TOOLBAR
    ========================= */

    .offers-toolbar {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 18px;
    }


    .offers-toolbar h2 {

        margin: 0 0 4px;

        font-size: 21px;

        color: #111827;
    }


    .offers-toolbar span {

        font-size: 13px;

        color: #9ca3af;
    }


    /* =========================
       GRID
    ========================= */

    .offers-grid {

        display: grid;

        grid-template-columns:
            repeat(3, minmax(0, 1fr));

        gap: 18px;
    }


    /* =========================
       CARD
    ========================= */

    .offer-card {

        background: white;

        border: 1px solid #e5e7eb;

        border-radius: 20px;

        overflow: hidden;

        box-shadow:
            0 7px 25px rgba(15, 23, 42, 0.035);

        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease,
            border-color 0.2s ease;
    }


    .offer-card:hover {

        transform: translateY(-3px);

        border-color: #c7d2fe;

        box-shadow:
            0 14px 35px rgba(15, 23, 42, 0.08);
    }


    /* =========================
       IMAGE
    ========================= */

    .offer-image-wrapper {

        position: relative;

        height: 245px;

        background: #f8fafc;

        overflow: hidden;
    }


    .offer-image {

        width: 100%;

        height: 100%;

        object-fit: contain;

        display: block;

        padding: 18px;

        transition:
            transform 0.25s ease;
    }


    .offer-card:hover .offer-image {

        transform: scale(1.035);
    }


    .offer-icon,
    .offer-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 55px;

        color: #9ca3af;
    }


    /* =========================
       DISCOUNT BADGE
    ========================= */

    .discount-badge {

        position: absolute;

        top: 14px;

        right: 14px;

        padding: 7px 11px;

        border-radius: 50px;

        background: #dc2626;

        color: white;

        font-size: 12px;

        font-weight: 800;

        box-shadow:
            0 5px 15px rgba(220, 38, 38, 0.18);
    }


/* =========================================================
   FAVORITE
========================================================= */

.offer-favorite {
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

.offer-favorite:hover {
    color: #ef4444;
    background: #ffffff;
    transform: scale(1.06);
}

.offer-favorite.active {
    background: #ef4444;
    border-color: #ef4444;
    color: #ffffff;
}

.offer-favorite.active:hover {
    background: #dc2626;
    border-color: #dc2626;
    color: #ffffff;
}

.offer-favorite:disabled {
    cursor: wait;
    opacity: 0.7;
    transform: none;
}


/* =========================================================
   TOAST
========================================================= */

.offers-toast {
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

.offers-toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.offers-toast-icon {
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

.offers-toast.error .offers-toast-icon {
    background: #fee2e2;
    color: #dc2626;
}

.offers-toast-content {
    flex: 1;

    display: flex;
    flex-direction: column;
    gap: 3px;
}

.offers-toast-content strong {
    color: #111827;
    font-size: 13px;
    font-weight: 800;
}

.offers-toast-content span {
    color: #6b7280;
    font-size: 11px;
    line-height: 1.6;
}

.offers-toast-close {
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

.offers-toast-close:hover {
    color: #111827;
}


@media (max-width: 700px) {

    .offer-favorite {
        top: 10px;
        left: 10px;

        width: 35px;
        height: 35px;

        font-size: 19px;
    }

    .offers-toast {
        top: 75px;
        right: 12px;
        left: 12px;

        min-width: 0;
        max-width: none;
    }
}
    /* =========================
       CONTENT
    ========================= */

    .offer-content {

        padding: 18px;
    }


    .offer-category {

        display: inline-block;

        margin-bottom: 7px;

        color: #6366f1;

        font-size: 11px;

        font-weight: 700;
    }


    .offer-title {

        margin: 0 0 8px;

        color: #111827;

        font-size: 17px;

        font-weight: 800;

        line-height: 1.5;

        display: -webkit-box;

        -webkit-line-clamp: 2;

        -webkit-box-orient: vertical;

        overflow: hidden;
    }


    .offer-description {

        margin: 0 0 14px;

        color: #6b7280;

        font-size: 12px;

        line-height: 1.7;

        min-height: 40px;
    }


    /* =========================
       PRICES
    ========================= */

    .offer-prices {

        display: flex;

        align-items: baseline;

        gap: 10px;

        flex-wrap: wrap;

        margin-bottom: 8px;
    }


    .price-current {

        color: #111827;

        font-size: 21px;

        font-weight: 900;
    }


    .price-current span {

        font-size: 11px;

        font-weight: 700;

        color: #6b7280;
    }


    .price-old {

        color: #9ca3af;

        font-size: 13px;

        font-weight: 600;

        text-decoration: line-through;
    }


    .price-old span {

        font-size: 10px;
    }


    /* =========================
       SAVING
    ========================= */

    .saving-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 8px 10px;

        margin-bottom: 12px;

        border-radius: 9px;

        background: #ecfdf5;

        color: #059669;

        font-size: 11px;
    }


    .saving-row strong {

        font-size: 12px;
    }


    /* =========================
       DURATION
    ========================= */

    .offer-duration {

        display: flex;

        align-items: center;

        gap: 7px;

        padding: 9px 0;

        margin-bottom: 12px;

        color: #6b7280;

        font-size: 11px;

        border-top: 1px solid #f3f4f6;
    }


    .duration-icon {

        font-size: 14px;
    }


    .offer-duration strong {

        color: #374151;

        font-weight: 700;
    }


    /* =========================
       BUTTON
    ========================= */

    .offer-button {

        width: 100%;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

        padding: 12px 14px;

        border-radius: 11px;

        background: #4f46e5;

        color: white;

        text-decoration: none;

        font-size: 13px;

        font-weight: 700;

        transition: 0.2s;
    }


    .offer-button:hover {

        background: #4338ca;
    }


    .offer-button b {

        font-size: 17px;

        line-height: 1;
    }


    /* =========================
       EMPTY
    ========================= */

    .empty-offers {

        text-align: center;

        padding: 70px 20px;

        background: white;

        border: 1px solid #e5e7eb;

        border-radius: 20px;
    }


    .empty-icon {

        font-size: 45px;

        margin-bottom: 15px;
    }


    .empty-offers h2 {

        margin: 0 0 8px;

        color: #111827;
    }


    .empty-offers p {

        margin: 0 0 20px;

        color: #6b7280;
    }


    .empty-offers a {

        display: inline-block;

        padding: 12px 20px;

        border-radius: 11px;

        background: #4f46e5;

        color: white;

        text-decoration: none;

        font-weight: 700;

        font-size: 13px;
    }


    /* =========================
       PAGINATION
    ========================= */

    .offers-pagination {

        margin-top: 25px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 850px) {

        .offers-grid {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

    }


    @media (max-width: 700px) {

        .offers-page {

            padding: 30px 15px 60px;
        }


        .offers-header {

            align-items: flex-start;

            flex-direction: column;
        }


        .offers-header h1 {

            font-size: 27px;
        }


        .offers-summary {

            grid-template-columns: 1fr;
        }


        .offers-toolbar {

            align-items: stretch;

            flex-direction: column;
        }


        .offer-image-wrapper {

            height: 220px;
        }

    }


    @media (max-width: 520px) {

        .offers-grid {

            grid-template-columns: 1fr;
        }


        .offer-image-wrapper {

            height: 260px;
        }

    }


    @media (max-width: 400px) {

        .offer-card {

            border-radius: 17px;
        }


        .offer-content {

            padding: 16px;
        }


        .offer-image-wrapper {

            height: 230px;
        }

    }

</style>
<script>
    /* =========================================================
   AUTH STATE
========================================================= */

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
========================================================= */

const toast =
    document.getElementById('offersToast');

const toastIcon =
    document.getElementById('offersToastIcon');

const toastTitle =
    document.getElementById('offersToastTitle');

const toastMessage =
    document.getElementById('offersToastMessage');

const toastClose =
    document.getElementById('offersToastClose');

let toastTimer = null;


function showOffersToast(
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
   UPDATE ALL FAVORITE BUTTONS
========================================================= */

function updateOfferFavoriteButtons(
    productId,
    favorited
) {

    document
        .querySelectorAll('.offer-favorite')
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
========================================================= */

document
    .querySelectorAll('.offer-favorite')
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

                    showOffersToast(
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

                    showOffersToast(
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
                       UPDATE BUTTON
                    ========================= */

                    updateOfferFavoriteButtons(
                        productId,
                        Boolean(data.favorited)
                    );


                    /* =========================
                       UPDATE NAVBAR COUNT
                    ========================= */

                    if (
                        typeof data.favorite_count !== 'undefined' &&
                        typeof window.updateFavoriteCount === 'function'
                    ) {

                        window.updateFavoriteCount(
                            data.favorite_count
                        );
                    }


                    /* =========================
                       TOAST
                    ========================= */

                    if (data.favorited) {

                        showOffersToast(
                            data.message ||
                            'تمت إضافة المنتج إلى المفضلة'
                        );

                    } else {

                        showOffersToast(
                            data.message ||
                            'تمت إزالة المنتج من المفضلة'
                        );
                    }


                } catch (error) {

                    showOffersToast(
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
   TOAST CLOSE
========================================================= */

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
</script>
@endsection