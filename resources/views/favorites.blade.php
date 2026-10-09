@extends('layouts.app')

@section('title', 'المفضلة')

@section('content')

<div class="favorites-page">

    <div class="favorites-container">

        <div class="page-header">

            <div>

                <div class="breadcrumb">

                    <a href="{{ route('home') }}">
                        الرئيسية
                    </a>

                    <span>/</span>

                    <span>المفضلة</span>

                </div>

                <h1>
                    المفضلة

                    <span id="favoritesCount">
                        ({{ $favorites->total() }})
                    </span>
                </h1>

                <p>
                    المنتجات التي حفظتها حتى ترجع لها بسهولة
                </p>

            </div>

            <button
                type="button"
                class="clear-favorites"
                id="clearFavorites"
                style="{{ $favorites->isEmpty() ? 'display:none;' : '' }}"
            >
                🗑️ إزالة الكل
            </button>

        </div>

        <div
            class="favorites-grid"
            id="favoritesGrid"
            style="{{ $favorites->isEmpty() ? 'display:none;' : '' }}"
        >

            @foreach ($favorites as $favorite)

                @php

                    $product = $favorite->product;

                    if (! $product) {
                        continue;
                    }

                    $discount = $product->activeDiscount;

                    $finalPrice = $discount
                        ? $discount->discountedPrice()
                        : $product->price;

                    $oldPrice = $discount
                        ? $product->price
                        : $product->old_price;

                @endphp

                <article
                    class="favorite-card"
                    data-id="{{ $product->id }}"
                >

                    <div class="product-image">

                        @if ($product->category)

                            <span class="category-badge">
                                {{ $product->category->name }}
                            </span>

                        @endif

                        <button
                            type="button"
                            class="remove-favorite"
                            data-destroy-url="{{ route('favorites.destroy', $product) }}"
                            aria-label="إزالة من المفضلة"
                        >
                            ♥
                        </button>

                        <a href="{{ route('products.show', $product->id) }}">

                            @if ($product->image_path)

                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="product-image-real"
                                >

                            @else

                                <div class="product-emoji">
                                    {{ $product->icon ?? '🛍️' }}
                                </div>

                            @endif

                        </a>

                    </div>

                    <div class="product-content">

                        @if ($product->category)

                            <span class="product-category">
                                {{ $product->category->name }}
                            </span>

                        @endif

                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="product-title"
                        >
                            {{ $product->name }}
                        </a>

                        <div class="product-bottom">

                            <div class="price-wrapper">

                                <strong class="product-price">
                                    {{ number_format($finalPrice) }} د.ع
                                </strong>

                                @if ($oldPrice && $oldPrice > $finalPrice)

                                    <del class="old-price">
                                        {{ number_format($oldPrice) }} د.ع
                                    </del>

                                @endif

                            </div>

                            <button
                                type="button"
                                class="add-cart"
                                data-product-id="{{ $product->id }}"
                                data-add-to-cart
                            >
                                🛒
                                <span>أضف للسلة</span>
                            </button>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        @if ($favorites->hasPages())

            <div class="favorites-pagination">
                {{ $favorites->links() }}
            </div>

        @endif

        <div
            class="empty-favorites {{ $favorites->isEmpty() ? 'show' : '' }}"
            id="emptyFavorites"
        >

            <div class="empty-icon">
                ♡
            </div>

            <h2>
                المفضلة فارغة
            </h2>

            <p>
                ما عندك منتجات محفوظة حاليا
                تصفح المتجر واحفظ المنتجات التي تعجبك
            </p>

            <a
                href="{{ route('products.index') }}"
                class="browse-button"
            >
                اكتشف المنتجات
            </a>

        </div>

    </div>

</div>

<div
    class="confirm-overlay"
    id="clearConfirmModal"
    aria-hidden="true"
>

    <div
        class="confirm-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="clearConfirmTitle"
    >

        <button
            type="button"
            class="confirm-close"
            id="cancelClearTop"
            aria-label="إغلاق"
        >
            ×
        </button>

        <div class="confirm-icon">
            <span>♥</span>
        </div>

        <h2 id="clearConfirmTitle">
            إزالة جميع المفضلة؟
        </h2>

        <p>
            سيتم حذف جميع المنتجات المحفوظة من المفضلة.
            يمكنك إضافتها مرة أخرى لاحقًا.
        </p>

        <div class="confirm-actions">

            <button
                type="button"
                class="confirm-cancel"
                id="cancelClear"
            >
                إلغاء
            </button>

            <button
                type="button"
                class="confirm-delete"
                id="confirmClear"
            >
                إزالة الكل
            </button>

        </div>

    </div>

</div>

<style>

.favorites-page {
    min-height: calc(100vh - 80px);
    padding: 45px 20px 70px;
    background: #f8fafc;
}

.favorites-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 25px;
    margin-bottom: 35px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #94a3b8;
    font-size: 12px;
}

.breadcrumb a {
    color: #64748b;
    text-decoration: none;
}

.breadcrumb a:hover {
    color: #4f46e5;
}

.page-header h1 {
    margin: 0 0 8px;
    color: #111827;
    font-size: 32px;
    font-weight: 800;
}

.page-header h1 span {
    color: #6366f1;
    font-size: 18px;
    font-weight: 700;
}

.page-header p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
}

.clear-favorites {
    height: 42px;
    padding: 0 17px;
    display: flex;
    align-items: center;
    gap: 7px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: white;
    color: #dc2626;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.clear-favorites:hover {
    background: #fef2f2;
    border-color: #fca5a5;
}

.favorites-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.favorite-card {
    background: white;
    border: 1px solid #eef2f7;
    border-radius: 18px;
    overflow: hidden;
    transition: .25s;
    box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
}

.favorite-card:hover {
    transform: translateY(-4px);
    border-color: #e2e8f0;
    box-shadow: 0 15px 35px rgba(15, 23, 42, .08);
}

.product-image {
    height: 210px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #f8fafc, #eef2ff);
    overflow: hidden;
}

.category-badge {
    position: absolute;
    right: 12px;
    top: 12px;
    padding: 5px 9px;
    border-radius: 7px;
    background: rgba(255, 255, 255, .90);
    color: #475569;
    font-size: 10px;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    z-index: 2;
}

.remove-favorite {
    position: absolute;
    left: 12px;
    top: 12px;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 50%;
    background: white;
    color: #ef4444;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
    transition: .2s;
    z-index: 3;
}

.remove-favorite:hover {
    transform: scale(1.08);
    background: #fef2f2;
}

.remove-favorite:disabled {
    cursor: wait;
    opacity: .6;
    transform: none;
}

.product-image a {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.product-image-real {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .25s;
}

.favorite-card:hover .product-image-real {
    transform: scale(1.04);
}

.product-emoji {
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 25px;
    background: rgba(255, 255, 255, .55);
    font-size: 65px;
    transition: .25s;
}

.favorite-card:hover .product-emoji {
    transform: scale(1.05);
}

.product-content {
    padding: 17px;
}

.product-category {
    display: block;
    margin-bottom: 7px;
    color: #6366f1;
    font-size: 10px;
    font-weight: 700;
}

.product-title {
    display: block;
    margin-bottom: 15px;
    color: #1e293b;
    text-decoration: none;
    font-size: 15px;
    font-weight: 750;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.product-title:hover {
    color: #4f46e5;
}

.product-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.price-wrapper {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.product-price {
    color: #111827;
    font-size: 15px;
    white-space: nowrap;
}

.old-price {
    color: #94a3b8;
    font-size: 10px;
    white-space: nowrap;
}

.add-cart {
    height: 35px;
    padding: 0 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border: none;
    border-radius: 9px;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.add-cart:hover {
    background: #6366f1;
    color: white;
}

.favorites-pagination {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.empty-favorites {
    display: none;
    text-align: center;
    padding: 90px 20px;
}

.empty-favorites.show {
    display: block;
}

.empty-icon {
    width: 90px;
    height: 90px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eef2ff;
    color: #6366f1;
    font-size: 48px;
}

.empty-favorites h2 {
    margin: 0 0 10px;
    color: #1e293b;
    font-size: 24px;
}

.empty-favorites p {
    max-width: 400px;
    margin: 0 auto 25px;
    color: #64748b;
    font-size: 13px;
    line-height: 1.9;
}

.browse-button {
    height: 44px;
    padding: 0 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #4f46e5;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.browse-button:hover {
    background: #4338ca;
    transform: translateY(-1px);
}

.confirm-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, .48);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity .22s ease, visibility .22s ease;
}

.confirm-overlay.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.confirm-modal {
    position: relative;
    width: 100%;
    max-width: 390px;
    padding: 30px 28px 26px;
    border: 1px solid rgba(226, 232, 240, .9);
    border-radius: 22px;
    background: rgba(255, 255, 255, .98);
    box-shadow: 0 25px 70px rgba(15, 23, 42, .20);
    text-align: center;
    transform: translateY(12px) scale(.97);
    transition: transform .22s ease;
}

.confirm-overlay.show .confirm-modal {
    transform: translateY(0) scale(1);
}

.confirm-close {
    position: absolute;
    top: 12px;
    left: 12px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 50%;
    background: #f8fafc;
    color: #64748b;
    font-size: 21px;
    line-height: 1;
    cursor: pointer;
    transition: .2s;
}

.confirm-close:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.confirm-icon {
    width: 62px;
    height: 62px;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: #fef2f2;
    color: #ef4444;
    font-size: 27px;
}

.confirm-modal h2 {
    margin: 0 0 9px;
    color: #111827;
    font-size: 20px;
    font-weight: 800;
}

.confirm-modal p {
    max-width: 310px;
    margin: 0 auto;
    color: #64748b;
    font-size: 13px;
    line-height: 1.8;
}

.confirm-actions {
    display: flex;
    align-items: stretch;
    gap: 12px;
    width: 100%;
    margin-top: 25px;
    direction: rtl;
}

.confirm-actions button {
    flex: 1 1 0;
    width: 50%;
    min-width: 0;
    height: 43px;
    margin: 0;
    padding: 0 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s;
    box-sizing: border-box;
}

.confirm-cancel {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
}

.confirm-cancel:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.confirm-delete {
    border: 1px solid #ef4444;
    background: #ef4444;
    color: white;
}

.confirm-delete:hover {
    background: #dc2626;
    border-color: #dc2626;
}

.confirm-delete:disabled {
    cursor: wait;
    opacity: .6;
}

@media (max-width: 1050px) {
    .favorites-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 750px) {
    .favorites-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .clear-favorites {
        align-self: flex-start;
    }
}

@media (max-width: 500px) {

    .favorites-page {
        padding: 30px 12px 50px;
    }

    .page-header h1 {
        font-size: 27px;
    }

    .favorites-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .favorite-card {
        display: grid;
        grid-template-columns: 135px 1fr;
        border-radius: 15px;
    }

    .product-image {
        height: 100%;
        min-height: 180px;
    }

    .product-emoji {
        width: 90px;
        height: 90px;
        font-size: 48px;
    }

    .product-content {
        padding: 14px;
    }

    .product-bottom {
        align-items: stretch;
        flex-direction: column;
    }

    .add-cart {
        justify-content: center;
    }

    .confirm-modal {
        max-width: 350px;
        padding: 27px 21px 22px;
    }

    .confirm-actions {
        gap: 10px;
    }
}

.confirm-overlay button {
    -webkit-appearance: none;
    appearance: none;
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const grid = document.getElementById('favoritesGrid');
    const emptyState = document.getElementById('emptyFavorites');
    const count = document.getElementById('favoritesCount');
    const clearButton = document.getElementById('clearFavorites');

    const clearConfirmModal =
        document.getElementById('clearConfirmModal');

    const cancelClear =
        document.getElementById('cancelClear');

    const cancelClearTop =
        document.getElementById('cancelClearTop');

    const confirmClear =
        document.getElementById('confirmClear');

    const csrfToken =
        '{{ csrf_token() }}';

    let totalFavorites =
        {{ $favorites->total() }};


    function updateFavoritesState() {

        const cards =
            grid.querySelectorAll('.favorite-card');

        if (cards.length === 0) {

            grid.style.display = 'none';
            clearButton.style.display = 'none';

            emptyState.classList.add('show');

        } else {

            grid.style.display = '';
            clearButton.style.display = 'flex';

            emptyState.classList.remove('show');

        }

        count.textContent =
            `(${Math.max(0, totalFavorites)})`;
    }


    function openClearConfirm() {

        clearConfirmModal.classList.add('show');

        clearConfirmModal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            confirmClear.focus();
        }, 100);
    }


    function closeClearConfirm() {

        clearConfirmModal.classList.remove('show');

        clearConfirmModal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow = '';
    }


    grid.addEventListener('click', async function (event) {

        const removeButton =
            event.target.closest('.remove-favorite');

        if (!removeButton) {
            return;
        }

        const card =
            removeButton.closest('.favorite-card');

        if (!card) {
            return;
        }

        const url =
            removeButton.dataset.destroyUrl;

        if (!url || removeButton.disabled) {
            return;
        }

        removeButton.disabled = true;

        try {

            const response =
                await fetch(url, {

                    method: 'DELETE',

                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }

                });


            if (
                response.status === 401 ||
                response.status === 419
            ) {

                window.location.href =
                    '{{ route('login') }}';

                return;
            }


            const data =
                await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'تعذر إزالة المنتج'
                );

            }


            if (
                typeof data.favorite_count !== 'undefined'
            ) {

                totalFavorites =
                    Number(data.favorite_count);

                if (
                    typeof window.updateFavoriteCount ===
                    'function'
                ) {

                    window.updateFavoriteCount(
                        totalFavorites
                    );

                }

            } else {

                totalFavorites =
                    Math.max(0, totalFavorites - 1);

            }


            card.style.opacity = '0';
            card.style.transform = 'scale(.95)';

            setTimeout(function () {

                card.remove();

                updateFavoritesState();

            }, 250);


        } catch (error) {

            removeButton.disabled = false;

            console.error(error);

        }

    });


    clearButton.addEventListener('click', function () {

        const cards =
            grid.querySelectorAll('.favorite-card');

        if (cards.length === 0) {
            return;
        }

        openClearConfirm();

    });


    cancelClear.addEventListener(
        'click',
        closeClearConfirm
    );

    cancelClearTop.addEventListener(
        'click',
        closeClearConfirm
    );


    clearConfirmModal.addEventListener(
        'click',
        function (event) {

            if (event.target === clearConfirmModal) {
                closeClearConfirm();
            }

        }
    );


    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                clearConfirmModal.classList.contains('show')
            ) {

                closeClearConfirm();

            }

        }
    );


    confirmClear.addEventListener(
        'click',
        async function () {

            const cards =
                grid.querySelectorAll('.favorite-card');

            if (cards.length === 0) {

                closeClearConfirm();

                return;
            }

            confirmClear.disabled = true;
            cancelClear.disabled = true;
            cancelClearTop.disabled = true;


            const buttons =
                grid.querySelectorAll('.remove-favorite');

            buttons.forEach(function (button) {
                button.disabled = true;
            });


            try {

                const response =
                    await fetch(
                        '{{ route('favorites.clear') }}',
                        {
                            method: 'DELETE',

                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );


                if (
                    response.status === 401 ||
                    response.status === 419
                ) {

                    window.location.href =
                        '{{ route('login') }}';

                    return;
                }


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'تعذر إزالة المفضلة'
                    );

                }


                totalFavorites =
                    Number(
                        data.favorite_count ?? 0
                    );


                if (
                    typeof window.updateFavoriteCount ===
                    'function'
                ) {

                    window.updateFavoriteCount(
                        totalFavorites
                    );

                }


                closeClearConfirm();


                cards.forEach(function (card, index) {

                    setTimeout(function () {

                        card.style.opacity = '0';
                        card.style.transform = 'scale(.95)';

                    }, index * 40);

                });


                setTimeout(function () {

                    grid.innerHTML = '';

                    updateFavoritesState();

                }, 350);


            } catch (error) {

                confirmClear.disabled = false;
                cancelClear.disabled = false;
                cancelClearTop.disabled = false;

                buttons.forEach(function (button) {
                    button.disabled = false;
                });

                console.error(error);

            }

        }
    );


    grid.addEventListener('click', function (event) {

        const cartButton =
            event.target.closest('.add-cart');

        if (!cartButton) {
            return;
        }

        const originalText =
            cartButton.innerHTML;

        cartButton.innerHTML =
            '✓ تمت الإضافة';

        cartButton.style.background =
            '#dcfce7';

        cartButton.style.color =
            '#15803d';

        setTimeout(function () {

            cartButton.innerHTML =
                originalText;

            cartButton.style.background = '';
            cartButton.style.color = '';

        }, 1200);

    });


    updateFavoritesState();

});

</script>

@endsection