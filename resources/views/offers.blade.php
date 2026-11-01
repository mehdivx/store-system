@extends('layouts.app')

@section('title', 'العروض')
@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/offers.css') }}">
@endpush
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
<div
    id="offersConfig"
    data-authenticated="{{ auth()->check() ? '1' : '0' }}"
    data-email-verified="{{ auth()->check() && auth()->user()->hasVerifiedEmail() ? '1' : '0' }}"
    data-login-url="{{ route('login') }}"
    data-verification-url="{{ route('verification.notice') }}"
    data-csrf-token="{{ csrf_token() }}"
></div>

@push('scripts')
    <script src="{{ asset('js/offers.js') }}" defer></script>
@endpush
@push('scripts')
    <script src="{{ asset('js/offers.js') }}" defer></script>
@endpush

@endsection