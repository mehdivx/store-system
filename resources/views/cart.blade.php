@extends('layouts.app')

@section('title', 'السلة')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')

<div
    id="cart-config"
    hidden
    data-subtotal="{{ (int) $subtotal }}"
    data-shipping="{{ (int) $shipping }}"
    data-checkout-url="{{ route('checkout.index') }}"
    data-coupon-validate-url="{{ route('checkout.coupon.validate') }}"
></div>

<div class="cart-page">

    {{-- =========================
         HEADER
    ========================= --}}

    <section class="cart-header">

        <div>

            <span class="cart-badge">
                🛒 سلة التسوق
            </span>

            <h1>
                سلة مشترياتك
            </h1>

            <p>
                راجع منتجاتك وكمياتها قبل إتمام الطلب
            </p>

        </div>

        <a
            href="{{ url('/products') }}"
            class="continue-top"
        >
            ← متابعة التسوق
        </a>

    </section>


    {{-- =========================
         CART
    ========================= --}}

    <section class="cart-layout">

        <div class="cart-products">

            <div class="cart-products-header">

                <div>

                    <h2>
                        المنتجات
                    </h2>

                    <span>
                        {{ $cartItems->sum('quantity') }} منتجات
                    </span>

                </div>

                @if($cartItems->isNotEmpty())

                    <button
                        type="button"
                        class="clear-cart"
                        id="clear-cart"
                    >
                        حذف الكل
                    </button>

                @endif

            </div>


            @forelse($cartItems as $item)

                @php

                    $product = $item->product;

                    $available =
                        $product &&
                        $product->is_visible &&
                        (int) $product->stock > 0;

                    $price = $product
                        ? app(\App\Services\CartPricingService::class)
                            ->currentUnitPrice($product)
                        : 0;

                    $quantity = (int) $item->quantity;

                    $lineTotal =
                        $price * $quantity;

                @endphp


                <div
                    class="cart-item {{ !$available ? 'unavailable' : '' }}"
                    data-cart-item-id="{{ $item->id }}"
                    data-update-url="{{ route('cart.items.update', $item->id) }}"
                    data-destroy-url="{{ route('cart.items.destroy', $item->id) }}"
                    data-price="{{ $price }}"
                    data-stock="{{ $product?->stock ?? 0 }}"
                >

                    {{-- IMAGE --}}

                    <div class="product-image">

                        @if($product?->image_path)

                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($product->image_path) }}"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="no-image">
                                لا توجد صورة
                            </div>

                        @endif

                    </div>


                    {{-- INFO --}}

                    <div class="product-info">

                        @if($product?->category)

                            <span class="product-category">
                                {{ $product->category->name }}
                            </span>

                        @endif

                        <h3>
                            {{ $product?->name ?? 'منتج غير متوفر' }}
                        </h3>

                        @if($product?->sku)

                            <div class="product-sku">
                                SKU:
                                {{ $product->sku }}
                            </div>

                        @endif

                        @if(!$available)

                            <div class="unavailable-message">
                                هذا المنتج غير متوفر حالياً
                            </div>

                        @endif

                        <div class="mobile-price">
                            {{ number_format($price) }}
                            د.ع
                        </div>

                    </div>


                    {{-- QUANTITY --}}

                    <div class="quantity-box">

                        <button
                            type="button"
                            class="quantity-btn decrease"
                            {{ !$available ? 'disabled' : '' }}
                        >
                            −
                        </button>

                        <span class="quantity">
                            {{ $quantity }}
                        </span>

                        <button
                            type="button"
                            class="quantity-btn increase"
                            {{ !$available ? 'disabled' : '' }}
                        >
                            +
                        </button>

                    </div>


                    {{-- ITEM TOTAL --}}

                    <div class="item-total">

                        <strong>
                            {{ number_format($lineTotal) }}
                            د.ع
                        </strong>

                    </div>


                    {{-- DELETE --}}

                    <button
                        type="button"
                        class="delete-item"
                        aria-label="حذف المنتج"
                    >
                        ×
                    </button>

                </div>

            @empty

                <div class="empty-cart">

                    <div class="empty-icon">
                        🛒
                    </div>

                    <h2>
                        السلة فارغة
                    </h2>

                    <p>
                        ما عندك منتجات بالسلة حالياً
                    </p>

                    <a
                        href="{{ url('/products') }}"
                        class="shop-btn"
                    >
                        ابدأ التسوق
                    </a>

                </div>

            @endforelse

        </div>


        {{-- =========================
             SUMMARY
        ========================= --}}

        @if($cartItems->isNotEmpty())

            <aside class="cart-summary">

                <h2>
                    ملخص الطلب
                </h2>


                {{-- COUNT --}}

                <div class="summary-row">

                    <span>
                        عدد المنتجات
                    </span>

                    <strong id="summary-count">
                        {{ $cartItems->sum('quantity') }}
                    </strong>

                </div>


                {{-- SUBTOTAL --}}

                <div class="summary-row">

                    <span>
                        المجموع الفرعي
                    </span>

                    <strong id="subtotal">
                        {{ number_format($subtotal) }}
                        د.ع
                    </strong>

                </div>


                {{-- SHIPPING --}}

                <div class="summary-row">

                    <span>
                        التوصيل
                    </span>

                    <strong id="shipping">
                        {{ number_format($shipping) }}
                        د.ع
                    </strong>

                </div>


          

                {{-- DISCOUNT --}}

                <div
                    class="summary-row discount-row"
                    id="discount-row"
                >

                    <span>
                        الخصم
                    </span>

                    <strong id="discount">
                        0 د.ع
                    </strong>

                </div>


                <div class="divider"></div>


                {{-- TOTAL --}}

                <div class="total-row">

                    <span>
                        الإجمالي
                    </span>

                    <strong id="grand-total">
                        {{ number_format($subtotal + $shipping) }}
                        د.ع
                    </strong>

                </div>


                {{-- CHECKOUT --}}

                <a
                    href="{{ route('checkout.index') }}"
                    class="checkout-btn"
                    id="checkout-link"
                >
                    متابعة إلى إتمام الطلب

                    <span>
                        ←
                    </span>

                </a>


                <a
                    href="{{ url('/products') }}"
                    class="continue-shopping"
                >
                    ← متابعة التسوق
                </a>


                {{-- SECURITY --}}

                <div class="secure-box">

                    <div class="secure-icon">
                        🔒
                    </div>

                    <div>

                        <strong>
                            تسوق بأمان
                        </strong>

                        <p>
                            بيانات طلبك محمية وآمنة
                        </p>

                    </div>

                </div>

            </aside>

        @endif

    </section>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/cart.js') }}" defer></script>
@endpush
