@extends('layouts.app')

@section('title', 'المفضلة')

@section('content')

<div class="favorites-page">

    <div class="favorites-container">

        {{-- رأس الصفحة --}}
        <div class="page-header">

            <div>
                <div class="breadcrumb">
                    <a href="/">الرئيسية</a>
                    <span>/</span>
                    <span>المفضلة</span>
                </div>

                <h1>المفضلة <span id="favoritesCount">(4)</span></h1>

                <p>
                    المنتجات التي حفظتها حتى ترجع لها بسهولة
                </p>
            </div>

            <button
                type="button"
                class="clear-favorites"
                id="clearFavorites"
            >
                🗑️ إزالة الكل
            </button>

        </div>


        {{-- المنتجات --}}
        <div
            class="favorites-grid"
            id="favoritesGrid"
        >

            {{-- المنتج 1 --}}
            <article
                class="favorite-card"
                data-id="1"
            >

                <div class="product-image">

                    <span class="category-badge">
                        إلكترونيات
                    </span>

                    <button
                        type="button"
                        class="remove-favorite"
                        aria-label="إزالة من المفضلة"
                    >
                        ♥
                    </button>

                    <a href="/products/1">
                        <div class="product-emoji">
                            🎧
                        </div>
                    </a>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إلكترونيات
                    </span>

                    <a
                        href="/products/1"
                        class="product-title"
                    >
                        سماعات لاسلكية
                    </a>

                    <div class="rating">
                        <span>★★★★★</span>
                        <small>4.8 (24)</small>
                    </div>

                    <div class="product-bottom">

                        <strong class="product-price">
                            35,000 د.ع
                        </strong>

                        <button
                            type="button"
                            class="add-cart"
                        >
                            🛒
                            <span>أضف للسلة</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- المنتج 2 --}}
            <article
                class="favorite-card"
                data-id="2"
            >

                <div class="product-image">

                    <span class="category-badge">
                        ملابس
                    </span>

                    <button
                        type="button"
                        class="remove-favorite"
                        aria-label="إزالة من المفضلة"
                    >
                        ♥
                    </button>

                    <a href="/products/2">
                        <div class="product-emoji">
                            👟
                        </div>
                    </a>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        ملابس
                    </span>

                    <a
                        href="/products/2"
                        class="product-title"
                    >
                        حذاء رياضي
                    </a>

                    <div class="rating">
                        <span>★★★★★</span>
                        <small>4.7 (18)</small>
                    </div>

                    <div class="product-bottom">

                        <strong class="product-price">
                            45,000 د.ع
                        </strong>

                        <button
                            type="button"
                            class="add-cart"
                        >
                            🛒
                            <span>أضف للسلة</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- المنتج 3 --}}
            <article
                class="favorite-card"
                data-id="3"
            >

                <div class="product-image">

                    <span class="category-badge">
                        إكسسوارات
                    </span>

                    <button
                        type="button"
                        class="remove-favorite"
                        aria-label="إزالة من المفضلة"
                    >
                        ♥
                    </button>

                    <a href="/products/3">
                        <div class="product-emoji">
                            ⌚
                        </div>
                    </a>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إكسسوارات
                    </span>

                    <a
                        href="/products/3"
                        class="product-title"
                    >
                        ساعة ذكية
                    </a>

                    <div class="rating">
                        <span>★★★★★</span>
                        <small>4.9 (31)</small>
                    </div>

                    <div class="product-bottom">

                        <strong class="product-price">
                            75,000 د.ع
                        </strong>

                        <button
                            type="button"
                            class="add-cart"
                        >
                            🛒
                            <span>أضف للسلة</span>
                        </button>

                    </div>

                </div>

            </article>


            {{-- المنتج 4 --}}
            <article
                class="favorite-card"
                data-id="4"
            >

                <div class="product-image">

                    <span class="category-badge">
                        إكسسوارات
                    </span>

                    <button
                        type="button"
                        class="remove-favorite"
                        aria-label="إزالة من المفضلة"
                    >
                        ♥
                    </button>

                    <a href="/products/4">
                        <div class="product-emoji">
                            🎒
                        </div>
                    </a>

                </div>


                <div class="product-content">

                    <span class="product-category">
                        إكسسوارات
                    </span>

                    <a
                        href="/products/4"
                        class="product-title"
                    >
                        حقيبة عملية
                    </a>

                    <div class="rating">
                        <span>★★★★★</span>
                        <small>4.5 (12)</small>
                    </div>

                    <div class="product-bottom">

                        <strong class="product-price">
                            28,000 د.ع
                        </strong>

                        <button
                            type="button"
                            class="add-cart"
                        >
                            🛒
                            <span>أضف للسلة</span>
                        </button>

                    </div>

                </div>

            </article>

        </div>


        {{-- الحالة الفارغة --}}
        <div
            class="empty-favorites"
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
                href="/products"
                class="browse-button"
            >
                اكتشف المنتجات
            </a>

        </div>

    </div>

</div>


<style>

/* =========================
   الصفحة
========================= */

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


/* =========================
   Header
========================= */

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


/* =========================
   Grid
========================= */

.favorites-grid {

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 20px;
}


.favorite-card {

    background: white;

    border: 1px solid #eef2f7;

    border-radius: 18px;

    overflow: hidden;

    transition: .25s;

    box-shadow:
        0 5px 20px rgba(15,23,42,.035);
}


.favorite-card:hover {

    transform: translateY(-4px);

    border-color: #e2e8f0;

    box-shadow:
        0 15px 35px rgba(15,23,42,.08);
}


/* =========================
   صورة المنتج
========================= */

.product-image {

    height: 210px;

    position: relative;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            145deg,
            #f8fafc,
            #eef2ff
        );
}


.category-badge {

    position: absolute;

    right: 12px;

    top: 12px;

    padding: 5px 9px;

    border-radius: 7px;

    background: rgba(255,255,255,.90);

    color: #475569;

    font-size: 10px;

    font-weight: 700;

    box-shadow:
        0 3px 10px rgba(15,23,42,.06);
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

    box-shadow:
        0 4px 12px rgba(15,23,42,.08);

    transition: .2s;

    z-index: 2;
}


.remove-favorite:hover {

    transform: scale(1.08);

    background: #fef2f2;
}


.product-image a {

    text-decoration: none;
}


.product-emoji {

    width: 120px;

    height: 120px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 25px;

    background: rgba(255,255,255,.55);

    font-size: 65px;

    transition: .25s;
}


.favorite-card:hover .product-emoji {

    transform: scale(1.05);
}


/* =========================
   محتوى المنتج
========================= */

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

    margin-bottom: 9px;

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


.rating {

    display: flex;

    align-items: center;

    gap: 6px;

    margin-bottom: 15px;
}


.rating span {

    color: #f59e0b;

    font-size: 11px;

    letter-spacing: 1px;
}


.rating small {

    color: #94a3b8;

    font-size: 10px;
}


.product-bottom {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 8px;
}


.product-price {

    color: #111827;

    font-size: 15px;

    white-space: nowrap;
}


.add-cart {

    height: 35px;

    padding: 0 10px;

    display: flex;

    align-items: center;

    gap: 5px;

    border: none;

    border-radius: 9px;

    background: #eef2ff;

    color: #4f46e5;

    font-size: 10px;

    font-weight: 700;

    cursor: pointer;

    transition: .2s;
}


.add-cart:hover {

    background: #6366f1;

    color: white;
}


/* =========================
   الحالة الفارغة
========================= */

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


/* =========================
   Responsive
========================= */

@media (max-width: 1050px) {

    .favorites-grid {

        grid-template-columns:
            repeat(3, minmax(0, 1fr));
    }
}


@media (max-width: 750px) {

    .favorites-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));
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

        padding:
            30px 12px 50px;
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

        align-items: flex-end;

        flex-direction: column;

        align-items: stretch;
    }

    .add-cart {

        justify-content: center;
    }
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const grid =
        document.getElementById('favoritesGrid');

    const emptyState =
        document.getElementById('emptyFavorites');

    const count =
        document.getElementById('favoritesCount');

    const clearButton =
        document.getElementById('clearFavorites');


    /* =========================
       تحديث العدد والحالة
    ========================= */

    function updateFavoritesState() {

        const cards =
            grid.querySelectorAll('.favorite-card');

        const total = cards.length;

        count.textContent = `(${total})`;


        if (total === 0) {

            grid.style.display = 'none';

            clearButton.style.display = 'none';

            emptyState.classList.add('show');

        } else {

            grid.style.display = '';

            clearButton.style.display = 'flex';

            emptyState.classList.remove('show');
        }

    }


    /* =========================
       حذف منتج
    ========================= */

    grid.addEventListener('click', function (event) {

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


        card.style.transition = '.25s';

        card.style.opacity = '0';

        card.style.transform =
            'scale(.95)';


        setTimeout(function () {

            card.remove();

            updateFavoritesState();

        }, 250);

    });


    /* =========================
       إزالة الكل
    ========================= */

    clearButton.addEventListener(
        'click',
        function () {

            const cards =
                grid.querySelectorAll('.favorite-card');

            if (cards.length === 0) {
                return;
            }


            const confirmed =
                confirm(
                    'هل تريد إزالة جميع المنتجات من المفضلة؟'
                );


            if (!confirmed) {
                return;
            }


            cards.forEach(function (card, index) {

                setTimeout(function () {

                    card.style.opacity = '0';

                    card.style.transform =
                        'scale(.95)';

                }, index * 40);

            });


            setTimeout(function () {

                grid.innerHTML = '';

                updateFavoritesState();

            }, 350);

        }
    );


    /* =========================
       إضافة للسلة
    ========================= */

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

            cartButton.style.background =
                '';

            cartButton.style.color =
                '';

        }, 1200);

    });


    updateFavoritesState();

});

</script>

@endsection
