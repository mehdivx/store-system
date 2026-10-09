@extends('layouts.app')

@section('title', 'السلة')

@section('content')

<style>

    * {
        box-sizing: border-box;
    }

    .cart-page {
        max-width: 1250px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        color: #111827;
    }

    /* =========================
       HEADER
    ========================= */

    .cart-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 30px;
        margin-bottom: 35px;
    }

    .cart-badge {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .cart-header h1 {
        margin: 0;
        font-size: 38px;
        font-weight: 900;
        letter-spacing: -1px;
    }

    .cart-header p {
        margin: 10px 0 0;
        color: #6b7280;
        font-size: 15px;
    }

    .continue-top {
        text-decoration: none;
        color: #4f46e5;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================
       LAYOUT
    ========================= */

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 380px;
        gap: 25px;
        align-items: start;
    }

    /* =========================
       PRODUCTS
    ========================= */

    .cart-products {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        overflow: hidden;
    }

    .cart-products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px;
        border-bottom: 1px solid #eef0f3;
    }

    .cart-products-header h2 {
        margin: 0 0 5px;
        font-size: 21px;
    }

    .cart-products-header span {
        color: #9ca3af;
        font-size: 13px;
    }

    .clear-cart {
        border: 0;
        background: transparent;
        color: #ef4444;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
    }

    .clear-cart:hover {
        color: #dc2626;
    }

    /* =========================
       CART ITEM
    ========================= */

    .cart-item {
        display: grid;
        grid-template-columns: 100px minmax(150px, 1fr) 125px 130px 35px;
        align-items: center;
        gap: 20px;
        padding: 22px 24px;
        border-bottom: 1px solid #eef0f3;
        transition: background 0.2s ease;
    }

    .cart-item:hover {
        background: #fafafa;
    }

    .cart-item:last-child {
        border-bottom: 0;
    }

    .cart-item.unavailable {
        opacity: 0.72;
    }

    .product-image {
        width: 100px;
        height: 100px;
        border-radius: 16px;
        overflow: hidden;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .no-image {
        color: #9ca3af;
        font-size: 11px;
        text-align: center;
        padding: 8px;
    }

    .product-category {
        display: inline-block;
        color: #6366f1;
        background: #eef2ff;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .product-info h3 {
        margin: 0 0 7px;
        font-size: 16px;
        line-height: 1.5;
    }

    .product-sku {
        color: #9ca3af;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .unavailable-message {
        color: #dc2626;
        font-size: 11px;
        font-weight: 700;
        margin-top: 5px;
    }

    .mobile-price {
        display: none;
    }

    /* =========================
       QUANTITY
    ========================= */

    .quantity-box {
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        height: 42px;
    }

    .quantity-btn {
        width: 38px;
        height: 100%;
        border: 0;
        background: #f9fafb;
        cursor: pointer;
        font-size: 19px;
        color: #374151;
        transition: 0.2s;
        font-family: inherit;
    }

    .quantity-btn:hover:not(:disabled) {
        background: #eef2ff;
        color: #4f46e5;
    }

    .quantity-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .quantity {
        min-width: 35px;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
    }

    /* =========================
       ITEM TOTAL
    ========================= */

    .item-total {
        text-align: center;
    }

    .item-total strong {
        font-size: 15px;
        white-space: nowrap;
    }

    /* =========================
       DELETE
    ========================= */

    .delete-item {
        width: 34px;
        height: 34px;
        border: 0;
        background: #fef2f2;
        color: #ef4444;
        border-radius: 9px;
        cursor: pointer;
        font-size: 22px;
        line-height: 1;
        transition: 0.2s;
        font-family: inherit;
    }

    .delete-item:hover {
        background: #fee2e2;
        transform: scale(1.05);
    }

    .delete-item:disabled,
    .clear-cart:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* =========================
       SUMMARY
    ========================= */

    .cart-summary {
        position: sticky;
        top: 25px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        padding: 25px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.05);
    }

    .cart-summary h2 {
        margin: 0 0 25px;
        font-size: 21px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 17px;
        color: #6b7280;
        font-size: 14px;
    }

    .summary-row strong {
        color: #111827;
        white-space: nowrap;
    }

    .discount-row {
        display: none;
    }

    .discount-row strong {
        color: #16a34a;
    }

    .divider {
        height: 1px;
        background: #eef0f3;
        margin: 20px 0;
    }

    /* =========================
       COUPON
    ========================= */

    .coupon-box {
        margin: 22px 0 4px;
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #eef0f3;
        border-radius: 14px;
    }

    .coupon-box label {
        display: block;
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .coupon-input {
        display: flex;
        gap: 8px;
    }

    .coupon-input input {
        width: 100%;
        min-width: 0;
        height: 43px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 0 12px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        background: #fff;
        text-transform: uppercase;
    }

    .coupon-input input:focus {
        border-color: #6366f1;
    }

    .coupon-input input::placeholder {
        text-transform: none;
        color: #9ca3af;
    }

    .coupon-input button {
        flex-shrink: 0;
        height: 43px;
        border: 0;
        border-radius: 10px;
        background: #111827;
        color: white;
        padding: 0 15px;
        cursor: pointer;
        font-family: inherit;
        font-weight: 700;
        transition: 0.2s;
    }

    .coupon-input button:hover:not(:disabled) {
        background: #1f2937;
    }

    .coupon-input button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    #coupon-message {
        display: block;
        margin-top: 8px;
        font-size: 12px;
        line-height: 1.6;
        min-height: 18px;
    }

    .coupon-success {
        color: #16a34a;
    }

    .coupon-error {
        color: #dc2626;
    }

    /* =========================
       TOTAL
    ========================= */

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 22px;
    }

    .total-row span {
        font-size: 16px;
        font-weight: 800;
    }

    .total-row strong {
        font-size: 22px;
        color: #4f46e5;
        white-space: nowrap;
    }

    /* =========================
       CHECKOUT
    ========================= */

    .checkout-btn {
        width: 100%;
        height: 52px;
        border: 0;
        border-radius: 13px;
        background: #4f46e5;
        color: white;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        transition: 0.2s;
        text-decoration: none;
    }

    .checkout-btn:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }

    .continue-shopping {
        display: block;
        text-align: center;
        margin-top: 16px;
        color: #6b7280;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .continue-shopping:hover {
        color: #4f46e5;
    }

    /* =========================
       SECURE
    ========================= */

    .secure-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 25px;
        padding: 14px;
        background: #f8fafc;
        border-radius: 13px;
    }

    .secure-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .secure-box strong {
        display: block;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .secure-box p {
        margin: 0;
        color: #9ca3af;
        font-size: 11px;
    }

    /* =========================
       EMPTY
    ========================= */

    .empty-cart {
        padding: 70px 25px;
        text-align: center;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: #eef2ff;
        border-radius: 50%;
        font-size: 35px;
    }

    .empty-cart h2 {
        margin: 0 0 8px;
    }

    .empty-cart p {
        margin: 0 0 22px;
        color: #9ca3af;
    }

    .shop-btn {
        display: inline-flex;
        padding: 12px 22px;
        background: #4f46e5;
        color: white;
        text-decoration: none;
        border-radius: 11px;
        font-size: 14px;
        font-weight: 700;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1000px) {

        .cart-layout {
            grid-template-columns: 1fr;
        }

        .cart-summary {
            position: static;
        }

    }

    @media (max-width: 700px) {

        .cart-page {
            padding: 30px 14px 60px;
        }

        .cart-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .cart-header h1 {
            font-size: 30px;
        }

        .cart-item {
            grid-template-columns: 75px 1fr 35px;
            gap: 13px;
            padding: 18px 15px;
        }

        .product-image {
            width: 75px;
            height: 75px;
        }

        .product-info h3 {
            font-size: 14px;
        }

        .quantity-box {
            grid-column: 2;
            justify-self: start;
            width: 115px;
        }

        .item-total {
            display: none;
        }

        .delete-item {
            grid-column: 3;
            grid-row: 1;
        }

        .mobile-price {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            font-weight: 800;
            color: #111827;
        }

        .cart-products-header {
            padding: 18px 15px;
        }

        .cart-summary {
            padding: 20px;
        }

        .coupon-input {
            flex-direction: column;
        }

        .coupon-input button {
            width: 100%;
        }

    }

</style>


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


                {{-- COUPON --}}

                <div class="coupon-box">

                    <label for="coupon_code">
                        لديك كوبون خصم؟
                    </label>

                    <div class="coupon-input">

                        <input
                            type="text"
                            id="coupon_code"
                            name="coupon_code"
                            placeholder="أدخل كود الخصم"
                            maxlength="30"
                            autocomplete="off"
                            spellcheck="false"
                        >

                        <button
                            type="button"
                            id="apply-coupon"
                        >
                            تطبيق
                        </button>

                    </div>

                    <span
                        id="coupon-message"
                        aria-live="polite"
                    ></span>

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


<script>

document.addEventListener('DOMContentLoaded', function () {

    const csrf =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    function formatPrice(value) {

        return Number(value).toLocaleString('en-US') + ' د.ع';

    }


    async function sendRequest(
        url,
        method,
        body = null
    ) {

        const options = {

            method,

            headers: {

                'X-CSRF-TOKEN': csrf,

                'Accept': 'application/json',

            },

        };


        if (body !== null) {

            options.headers['Content-Type'] =
                'application/json';

            options.body =
                JSON.stringify(body);

        }


        const response =
            await fetch(url, options);


        let data = {};

        try {

            data = await response.json();

        } catch (error) {

            data = {};

        }


        if (!response.ok) {

            throw new Error(

                data.message ||

                data.errors?.quantity?.[0] ||

                data.errors?.coupon_code?.[0] ||

                'حدث خطأ أثناء تنفيذ العملية.'

            );

        }


        return data;

    }


    /*
    |--------------------------------------------------------------------------
    | Quantity Increase
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.increase')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                async function () {

                    const item =
                        this.closest('.cart-item');

                    const quantityElement =
                        item.querySelector('.quantity');

                    const current =
                        Number(
                            quantityElement.textContent.trim()
                        );

                    const stock =
                        Number(
                            item.dataset.stock
                        );


                    if (
                        stock > 0 &&
                        current >= stock
                    ) {

                        alert(
                            'الكمية المطلوبة غير متوفرة بهذا العدد.'
                        );

                        return;

                    }


                    this.disabled = true;


                    try {

                        await sendRequest(

                            `/cart/items/${item.dataset.cartItemId}`,

                            'PATCH',

                            {
                                quantity:
                                    current + 1
                            }

                        );

                        window.location.reload();

                    } catch (error) {

                        alert(error.message);

                        this.disabled = false;

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Quantity Decrease
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.decrease')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                async function () {

                    const item =
                        this.closest('.cart-item');

                    const quantityElement =
                        item.querySelector('.quantity');

                    const current =
                        Number(
                            quantityElement.textContent.trim()
                        );


                    if (current <= 1) {
                        return;
                    }


                    this.disabled = true;


                    try {

                        await sendRequest(

                            `/cart/items/${item.dataset.cartItemId}`,

                            'PATCH',

                            {
                                quantity:
                                    current - 1
                            }

                        );

                        window.location.reload();

                    } catch (error) {

                        alert(error.message);

                        this.disabled = false;

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Delete Item
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.delete-item')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                async function () {

                    const item =
                        this.closest('.cart-item');


                    this.disabled = true;


                    try {

                        await sendRequest(

                            `/cart/items/${item.dataset.cartItemId}`,

                            'DELETE'

                        );

                        window.location.reload();

                    } catch (error) {

                        alert(error.message);

                        this.disabled = false;

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Clear Cart
    |--------------------------------------------------------------------------
    */

    const clearButton =
        document.getElementById('clear-cart');


    if (clearButton) {

        clearButton.addEventListener(
            'click',
            async function () {

                const confirmed =
                    confirm(
                        'متأكد تريد تحذف كل المنتجات من السلة؟'
                    );


                if (!confirmed) {
                    return;
                }


                this.disabled = true;


                try {

                    await sendRequest(
                        '/cart',
                        'DELETE'
                    );

                    window.location.reload();

                } catch (error) {

                    alert(error.message);

                    this.disabled = false;

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Coupon Preview
    |--------------------------------------------------------------------------
    |
    | هذا فقط يتحقق من الكوبون ويعرض الخصم.
    |
    | ما يستهلك الكوبون هنا.
    |
    | الاستهلاك الحقيقي يصير بالـ Checkout داخل Transaction.
    |
    */

    const couponInput =
        document.getElementById('coupon_code');

    const couponButton =
        document.getElementById('apply-coupon');

    const couponMessage =
        document.getElementById('coupon-message');

    const discountRow =
        document.getElementById('discount-row');

    const discountElement =
        document.getElementById('discount');

    const grandTotalElement =
        document.getElementById('grand-total');

    const checkoutLink =
        document.getElementById('checkout-link');


    const originalSubtotal =
        {{ (int) $subtotal }};

    const originalShipping =
        {{ (int) $shipping }};


    let appliedCouponCode = null;


    /*
    |--------------------------------------------------------------------------
    | Reset Coupon Display
    |--------------------------------------------------------------------------
    */

    function resetCouponDisplay() {

        appliedCouponCode = null;


        if (discountRow) {

            discountRow.style.display =
                'none';

        }


        if (discountElement) {

            discountElement.textContent =
                '0 د.ع';

        }


        if (grandTotalElement) {

            grandTotalElement.textContent =
                formatPrice(
                    originalSubtotal +
                    originalShipping
                );

        }


        if (checkoutLink) {

            checkoutLink.href =
                "{{ route('checkout.index') }}";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Coupon Error
    |--------------------------------------------------------------------------
    */

    function showCouponError(message) {

        if (couponMessage) {

            couponMessage.className =
                'coupon-error';

            couponMessage.textContent =
                message;

        }


        resetCouponDisplay();

    }


    /*
    |--------------------------------------------------------------------------
    | Coupon Success
    |--------------------------------------------------------------------------
    */

    function showCouponSuccess(
        code,
        discount,
        total
    ) {

        appliedCouponCode = code;


        if (couponMessage) {

            couponMessage.className =
                'coupon-success';

            couponMessage.textContent =
                `تم تطبيق الكوبون ${code} — الخصم ${formatPrice(discount)}`;

        }


        if (discountRow) {

            discountRow.style.display =
                'flex';

        }


        if (discountElement) {

            discountElement.textContent =
                formatPrice(discount);

        }


        if (grandTotalElement) {

            grandTotalElement.textContent =
                formatPrice(total);

        }


        /*
        |--------------------------------------------------------------------------
        | تمرير الكود إلى Checkout
        |--------------------------------------------------------------------------
        |
        | الكود موجود بالـ URL فقط.
        |
        | لا نعتمد عليه كحقيقة نهائية.
        |
        | Checkout يعيد التحقق منه من السيرفر.
        |
        */

        if (checkoutLink) {

            const checkoutUrl =
                new URL(
                    "{{ route('checkout.index') }}",
                    window.location.origin
                );


            checkoutUrl.searchParams.set(
                'coupon_code',
                code
            );


            checkoutLink.href =
                checkoutUrl.toString();

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Coupon Validation
    |--------------------------------------------------------------------------
    */

    if (
        couponInput &&
        couponButton
    ) {

        couponButton.addEventListener(
            'click',
            async function () {

                const code =
                    couponInput.value
                        .trim()
                        .toUpperCase();


                if (!code) {

                    showCouponError(
                        'اكتب كود الخصم أولاً.'
                    );

                    return;

                }


                const couponPattern =
                    /^[A-Z0-9_-]{3,30}$/;


                if (!couponPattern.test(code)) {

                    showCouponError(
                        'صيغة كود الخصم غير صحيحة.'
                    );

                    return;

                }


                couponButton.disabled = true;

                couponButton.textContent =
                    'جارٍ التحقق...';


                couponMessage.className = '';

                couponMessage.textContent =
                    '';


                try {

                    const data =
                        await sendRequest(

                            "{{ route('checkout.coupon.validate') }}",

                            'POST',

                            {
                                coupon_code: code
                            }

                        );


                    if (!data.valid) {

                        showCouponError(
                            data.message ||
                            'كود الخصم غير صالح.'
                        );

                        return;

                    }


                    showCouponSuccess(

                        data.code,

                        Number(data.discount),

                        Number(data.total)

                    );


                } catch (error) {

                    showCouponError(
                        error.message
                    );

                } finally {

                    couponButton.disabled =
                        false;

                    couponButton.textContent =
                        'تطبيق';

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Enter Key
        |--------------------------------------------------------------------------
        */

        couponInput.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    couponButton.click();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Remove Previous Result When Code Changes
        |--------------------------------------------------------------------------
        */

        couponInput.addEventListener(
            'input',
            function () {

                const currentCode =
                    this.value
                        .trim()
                        .toUpperCase();


                if (
                    appliedCouponCode &&
                    currentCode !== appliedCouponCode
                ) {

                    couponMessage.className = '';

                    couponMessage.textContent =
                        '';

                    resetCouponDisplay();

                }

            }
        );

    }

});

</script>

@endsection