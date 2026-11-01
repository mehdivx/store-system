
@extends('layouts.app')

@section('title', $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product-details.css') }}">
@endpush

@section('content')

@php
    $discount = $product->activeDiscount;

    $finalPrice = $discount
        ? $discount->discountedPrice($product->price)
        : $product->price;

    $oldPrice = $discount
        ? $product->price
        : $product->old_price;

    $stock = max(0, (int) $product->stock);
    $reservedStock = max(0, (int) $product->reserved_stock);
    $availableStock = max(0, $stock - $reservedStock);

    $productAvailable = (bool) $product->is_visible
        && $availableStock > 0;

    $store = \App\Models\Store::query()->first();

    $storeAcceptingOrders = $store !== null
        && (bool) $store->is_active
        && (bool) $store->accept_orders;
@endphp

<div class="product-page">
    <div class="product-container">

        <div class="breadcrumb">
            <a href="{{ route('home') }}">الرئيسية</a>
            <span>/</span>
            <a href="{{ route('products.index') }}">المنتجات</a>
            <span>/</span>
            <span>{{ $product->name }}</span>
        </div>

        <div
            class="product-details"
            data-product-id="{{ $product->id }}"
            data-product-name="{{ $product->name }}"
            data-stock="{{ $availableStock }}"
            data-store-accepting-orders="{{ $storeAcceptingOrders ? 'true' : 'false' }}"
            data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
            data-email-verified="{{ auth()->check() && auth()->user()->hasVerifiedEmail() ? 'true' : 'false' }}"
            data-login-url="{{ route('login') }}"
            data-verification-url="{{ route('verification.notice') }}"
        >

            {{-- GALLERY --}}
            <div class="product-gallery">
                <div class="main-image">
                    @if ($product->image_path)
                        <img
                            src="{{ asset('storage/' . $product->image_path) }}"
                            alt="{{ $product->name }}"
                            id="mainProductImage"
                        >
                    @else
                        <div class="product-placeholder" id="mainProductImage">
                            {{ $product->icon ?? '🛍️' }}
                        </div>
                    @endif

                    @if ($discount)
                        <span class="discount-badge">خصم</span>
                    @endif
                </div>
            </div>

            {{-- PRODUCT INFO --}}
            <div class="product-info">

                @if ($product->category)
                    <a
                        href="{{ route('products.index', ['category' => $product->category->id]) }}"
                        class="product-category"
                    >
                        {{ $product->category->name }}
                    </a>
                @endif

                <h1 class="product-title">
                    {{ $product->name }}
                </h1>

                <div class="price-section">
                    <div class="current-price">
                        {{ number_format($finalPrice) }}
                        <span>د.ع</span>
                    </div>

                    @if ($oldPrice && $oldPrice > $finalPrice)
                        <div class="old-price">
                            {{ number_format($oldPrice) }} د.ع
                        </div>
                    @endif
                </div>

                @if ($product->description)
                    <div class="description">
                        {{ $product->description }}
                    </div>
                @endif

                <div class="stock-status" role="status" aria-live="polite">
                    @if ($productAvailable)
                        <span class="stock-dot available"></span>
                        <span>متوفر في المخزون</span>
                        <span>({{ $availableStock }} متبقي)</span>
                    @else
                        <span class="stock-dot unavailable"></span>
                        <span>نفدت الكمية</span>
                    @endif
                </div>

                @if (!$storeAcceptingOrders)
                    <div class="store-alert">
                        <span class="store-alert-icon">⚠️</span>
                        <span>المتجر متوقف حالياً عن استقبال الطلبات.</span>
                    </div>
                @endif

                {{-- ACTIONS --}}
                <div class="product-actions">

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

                    <div class="quantity-control">
                        <button
                            type="button"
                            class="quantity-btn"
                            id="decreaseQuantity"
                            aria-label="تقليل الكمية"
                            @disabled(!$productAvailable)
                        >
                            −
                        </button>

                        <input
                            type="number"
                            id="quantityInput"
                            value="1"
                            min="1"
                            max="{{ max($availableStock, 1) }}"
                            inputmode="numeric"
                            @disabled(!$productAvailable)
                        >

                        <button
                            type="button"
                            class="quantity-btn"
                            id="increaseQuantity"
                            aria-label="زيادة الكمية"
                            @disabled(!$productAvailable)
                        >
                            +
                        </button>
                    </div>

                    <button
                        type="button"
                        class="add-to-cart"
                        data-add-to-cart
                        data-product-id="{{ $product->id }}"
                        data-quantity="1"
                        @disabled(!$productAvailable || !$storeAcceptingOrders)
                    >
                        <span>🛒</span>
                        <span>
                            {{ $productAvailable ? 'أضف للسلة' : 'نفدت الكمية' }}
                        </span>
                    </button>
                </div>

                <div class="product-meta">
                    <div class="meta-item">
                        <span class="meta-label">الحالة</span>
                        <span class="meta-value">
                            {{ $productAvailable ? 'متوفر' : 'نفدت الكمية' }}
                        </span>
                    </div>

                    @if ($product->sku)
                        <div class="meta-item">
                            <span class="meta-label">SKU</span>
                            <span class="meta-value">{{ $product->sku }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RELATED PRODUCTS --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="related-section">

                <div class="section-header">
                    <div>
                        <span class="section-kicker">قد يعجبك أيضاً</span>
                        <h2>منتجات مشابهة</h2>
                    </div>

                    <a
                        href="{{ route('products.index', ['category' => $product->category_id]) }}"
                        class="view-all"
                    >
                        عرض الكل
                    </a>
                </div>

                <div class="related-grid">
                    @foreach ($relatedProducts as $related)

                        @php
                            $relatedStock = max(0, (int) $related->stock);
                            $relatedReservedStock = max(0, (int) $related->reserved_stock);

                            $relatedAvailableStock = max(
                                0,
                                $relatedStock - $relatedReservedStock
                            );

                            $relatedAvailable = (bool) $related->is_visible
                                && $relatedAvailableStock > 0;

                            $relatedDiscount = $related->activeDiscount;

                            $relatedFinalPrice = $relatedDiscount
                                ? $relatedDiscount->discountedPrice($related->price)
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
                                        loading="lazy"
                                    >
                                @else
                                    <div class="related-placeholder">
                                        {{ $related->icon ?? '🛍️' }}
                                    </div>
                                @endif

                                @if ($relatedDiscount)
                                    <span class="related-discount">خصم</span>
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
                                            {{ number_format($relatedFinalPrice) }} د.ع
                                        </strong>

                                        @if (
                                            $relatedOldPrice
                                            && $relatedOldPrice > $relatedFinalPrice
                                        )
                                            <del>
                                                {{ number_format($relatedOldPrice) }} د.ع
                                            </del>
                                        @endif
                                    </div>

                                    <button
                                        type="button"
                                        class="related-cart"
                                        data-add-to-cart
                                        data-product-id="{{ $related->id }}"
                                        data-quantity="1"
                                        aria-label="{{ $relatedAvailable && $storeAcceptingOrders ? 'أضف للسلة' : 'المنتج غير متوفر' }}"
                                        @disabled(!$relatedAvailable || !$storeAcceptingOrders)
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
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/product-details.js') }}" defer></script>
@endpush
