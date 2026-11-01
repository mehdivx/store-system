@extends('layouts.app')

@section('title', 'المفضلة')

@section('content')

<div class="favorites-page">

    <div class="favorites-container">

        <div class="page-header">

            <div>

                <div class="breadcrumb">

                    <a href="{{ url('/') }}">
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

<div
    id="favorites-config"
    data-csrf-token="{{ csrf_token() }}"
    data-initial-count="{{ $favorites->total() }}"
    data-login-url="{{ route('login') }}"
    data-clear-url="{{ route('favorites.clear') }}"
></div>

@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/favorites.js') }}" defer></script>
@endpush