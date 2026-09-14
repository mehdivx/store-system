@extends('layouts.app')

@section('content')

<div class="cart-page">

    <!-- Page Header -->
    <section class="cart-header">
        <div>
            <span class="cart-badge">🛒 سلة التسوق</span>
            <h1>سلة مشترياتك</h1>
            <p>راجع منتجاتك وكمياتها قبل إتمام الطلب</p>
        </div>

        <a href="/products" class="continue-top">
            ← متابعة التسوق
        </a>
    </section>


    <!-- Cart Content -->
    <section class="cart-layout">

        <!-- Products -->
        <div class="cart-products">

            <div class="cart-products-header">
                <div>
                    <h2>المنتجات</h2>
                    <span id="items-count">4 منتجات</span>
                </div>

                <button type="button" class="clear-cart" id="clear-cart">
                    حذف الكل
                </button>
            </div>


            <!-- Product 1 -->
            <div class="cart-item" data-price="35000">

                <div class="product-image">
                    <img
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=300&q=80"
                        alt="سماعات لاسلكية"
                    >
                </div>

                <div class="product-info">
                    <span class="product-category">إلكترونيات</span>

                    <h3>سماعات لاسلكية</h3>

                    <div class="product-rating">
                        ★ 4.8
                    </div>

                    <div class="mobile-price">
                        35,000 د.ع
                    </div>
                </div>

                <div class="quantity-box">
                    <button type="button" class="quantity-btn decrease">−</button>
                    <span class="quantity">1</span>
                    <button type="button" class="quantity-btn increase">+</button>
                </div>

                <div class="item-total">
                    <strong>35,000 د.ع</strong>
                </div>

                <button type="button" class="delete-item" aria-label="حذف المنتج">
                    ×
                </button>

            </div>


            <!-- Product 2 -->
            <div class="cart-item" data-price="45000">

                <div class="product-image">
                    <img
                        src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=300&q=80"
                        alt="حذاء رياضي"
                    >
                </div>

                <div class="product-info">
                    <span class="product-category">ملابس</span>

                    <h3>حذاء رياضي</h3>

                    <div class="product-rating">
                        ★ 4.7
                    </div>

                    <div class="mobile-price">
                        45,000 د.ع
                    </div>
                </div>

                <div class="quantity-box">
                    <button type="button" class="quantity-btn decrease">−</button>
                    <span class="quantity">2</span>
                    <button type="button" class="quantity-btn increase">+</button>
                </div>

                <div class="item-total">
                    <strong>90,000 د.ع</strong>
                </div>

                <button type="button" class="delete-item" aria-label="حذف المنتج">
                    ×
                </button>

            </div>


            <!-- Product 3 -->
            <div class="cart-item" data-price="75000">

                <div class="product-image">
                    <img
                        src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=300&q=80"
                        alt="ساعة ذكية"
                    >
                </div>

                <div class="product-info">
                    <span class="product-category">إكسسوارات</span>

                    <h3>ساعة ذكية</h3>

                    <div class="product-rating">
                        ★ 4.9
                    </div>

                    <div class="mobile-price">
                        75,000 د.ع
                    </div>
                </div>

                <div class="quantity-box">
                    <button type="button" class="quantity-btn decrease">−</button>
                    <span class="quantity">1</span>
                    <button type="button" class="quantity-btn increase">+</button>
                </div>

                <div class="item-total">
                    <strong>75,000 د.ع</strong>
                </div>

                <button type="button" class="delete-item" aria-label="حذف المنتج">
                    ×
                </button>

            </div>


            <!-- Empty State -->
            <div class="empty-cart" id="empty-cart">

                <div class="empty-icon">
                    🛒
                </div>

                <h2>السلة فارغة</h2>

                <p>
                    ما عندك منتجات بالسلة حاليا
                </p>

                <a href="/products" class="shop-btn">
                    ابدأ التسوق
                </a>

            </div>

        </div>


        <!-- Summary -->
        <aside class="cart-summary">

            <h2>ملخص الطلب</h2>


            <div class="summary-row">
                <span>عدد المنتجات</span>
                <strong id="summary-count">4</strong>
            </div>

            <div class="summary-row">
                <span>المجموع الفرعي</span>
                <strong id="subtotal">200,000 د.ع</strong>
            </div>

            <div class="summary-row">
                <span>التوصيل</span>
                <strong id="shipping">5,000 د.ع</strong>
            </div>


            <div class="divider"></div>


            <!-- Coupon -->
            <div class="coupon-box">

                <label for="coupon">
                    هل عندك كوبون خصم؟
                </label>

                <div class="coupon-input">
                    <input
                        type="text"
                        id="coupon"
                        placeholder="أدخل رمز الكوبون"
                    >

                    <button type="button" id="apply-coupon">
                        تطبيق
                    </button>
                </div>

                <small id="coupon-message"></small>

            </div>


            <div class="summary-row discount-row" id="discount-row">
                <span>الخصم</span>
                <strong id="discount">0 د.ع</strong>
            </div>


            <div class="divider"></div>


            <div class="total-row">
                <span>الإجمالي</span>
                <strong id="grand-total">
                    205,000 د.ع
                </strong>
            </div>


            <button type="button" class="checkout-btn" id="checkout-btn">
                متابعة إلى الدفع
                <span>←</span>
            </button>


            <a href="/products" class="continue-shopping">
                ← متابعة التسوق
            </a>


            <div class="secure-box">
                <div class="secure-icon">🔒</div>

                <div>
                    <strong>تسوق بأمان</strong>
                    <p>بيانات طلبك محمية وآمنة</p>
                </div>
            </div>

        </aside>

    </section>

</div>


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


    /* Header */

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


    /* Layout */

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 380px;
        gap: 25px;
        align-items: start;
    }


    /* Products */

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
    }


    /* Cart Item */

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

    .product-image {
        width: 100px;
        height: 100px;
        border-radius: 16px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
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
    }

    .product-rating {
        color: #f59e0b;
        font-size: 13px;
        font-weight: 700;
    }

    .mobile-price {
        display: none;
    }


    /* Quantity */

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
    }

    .quantity-btn:hover {
        background: #eef2ff;
        color: #4f46e5;
    }

    .quantity {
        min-width: 35px;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
    }


    /* Item Total */

    .item-total {
        text-align: center;
    }

    .item-total strong {
        font-size: 15px;
        white-space: nowrap;
    }


    /* Delete */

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
    }

    .delete-item:hover {
        background: #fee2e2;
        transform: scale(1.05);
    }


    /* Summary */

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

    .divider {
        height: 1px;
        background: #eef0f3;
        margin: 20px 0;
    }


    /* Coupon */

    .coupon-box label {
        display: block;
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 800;
    }

    .coupon-input {
        display: flex;
        gap: 8px;
    }

    .coupon-input input {
        width: 100%;
        min-width: 0;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px;
        outline: none;
        font-family: inherit;
    }

    .coupon-input input:focus {
        border-color: #6366f1;
    }

    .coupon-input button {
        border: 0;
        border-radius: 10px;
        background: #111827;
        color: white;
        padding: 0 15px;
        cursor: pointer;
        font-family: inherit;
        font-weight: 700;
    }

    #coupon-message {
        display: block;
        margin-top: 8px;
        font-size: 12px;
    }


    /* Discount */

    .discount-row {
        margin-top: 18px;
        display: none;
    }

    .discount-row strong {
        color: #16a34a;
    }


    /* Total */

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


    /* Checkout */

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


    /* Secure */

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


    /* Empty */

    .empty-cart {
        display: none;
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


    /* Responsive */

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

    }

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const cartItems = document.querySelectorAll('.cart-item');
    const subtotalElement = document.getElementById('subtotal');
    const grandTotalElement = document.getElementById('grand-total');
    const summaryCountElement = document.getElementById('summary-count');
    const itemsCountElement = document.getElementById('items-count');
    const shippingElement = document.getElementById('shipping');
    const emptyCart = document.getElementById('empty-cart');
    const clearCartButton = document.getElementById('clear-cart');

    let discountAmount = 0;


    function formatPrice(number) {
        return number.toLocaleString('en-US') + ' د.ع';
    }


    function updateCart() {

        const items = document.querySelectorAll('.cart-item');

        let subtotal = 0;
        let totalQuantity = 0;

        items.forEach(function (item) {

            const price = Number(item.dataset.price);
            const quantityElement = item.querySelector('.quantity');
            const itemTotalElement = item.querySelector('.item-total strong');

            const quantity = Number(quantityElement.textContent);

            const itemTotal = price * quantity;

            subtotal += itemTotal;
            totalQuantity += quantity;

            itemTotalElement.textContent = formatPrice(itemTotal);

        });


        const shipping = subtotal > 0 ? 5000 : 0;

        let grandTotal = subtotal + shipping - discountAmount;

        if (grandTotal < 0) {
            grandTotal = 0;
        }


        subtotalElement.textContent = formatPrice(subtotal);
        shippingElement.textContent = formatPrice(shipping);
        grandTotalElement.textContent = formatPrice(grandTotal);

        summaryCountElement.textContent = totalQuantity;
        itemsCountElement.textContent = totalQuantity + ' منتجات';


        if (items.length === 0) {

            emptyCart.style.display = 'block';
            clearCartButton.style.display = 'none';

        } else {

            emptyCart.style.display = 'none';
            clearCartButton.style.display = 'block';

        }

    }


    /* Increase */

    document.querySelectorAll('.increase').forEach(function (button) {

        button.addEventListener('click', function () {

            const item = this.closest('.cart-item');
            const quantityElement = item.querySelector('.quantity');

            let quantity = Number(quantityElement.textContent);

            quantity++;

            quantityElement.textContent = quantity;

            updateCart();

        });

    });


    /* Decrease */

    document.querySelectorAll('.decrease').forEach(function (button) {

        button.addEventListener('click', function () {

            const item = this.closest('.cart-item');
            const quantityElement = item.querySelector('.quantity');

            let quantity = Number(quantityElement.textContent);

            if (quantity > 1) {
                quantity--;
                quantityElement.textContent = quantity;
                updateCart();
            }

        });

    });


    /* Delete */

    document.querySelectorAll('.delete-item').forEach(function (button) {

        button.addEventListener('click', function () {

            const item = this.closest('.cart-item');

            item.remove();

            updateCart();

        });

    });


    /* Clear Cart */

    clearCartButton.addEventListener('click', function () {

        document.querySelectorAll('.cart-item').forEach(function (item) {
            item.remove();
        });

        updateCart();

    });


    /* Coupon */

    document.getElementById('apply-coupon').addEventListener('click', function () {

        const couponInput = document.getElementById('coupon');
        const couponMessage = document.getElementById('coupon-message');
        const discountRow = document.getElementById('discount-row');
        const discountElement = document.getElementById('discount');

        const code = couponInput.value.trim().toUpperCase();


        if (code === 'WELCOME10') {

            discountAmount = 20000;

            discountElement.textContent = formatPrice(discountAmount);

            discountRow.style.display = 'flex';

            couponMessage.textContent = 'تم تطبيق الكوبون بنجاح';
            couponMessage.style.color = '#16a34a';

            updateCart();

        } else {

            discountAmount = 0;

            discountRow.style.display = 'none';

            couponMessage.textContent = 'رمز الكوبون غير صحيح';
            couponMessage.style.color = '#ef4444';

            updateCart();

        }

    });


    /* Checkout */

    document.getElementById('checkout-btn').addEventListener('click', function () {

        const items = document.querySelectorAll('.cart-item');

        if (items.length === 0) {
            alert('السلة فارغة');
            return;
        }

        window.location.href = '/checkout';

    });


    updateCart();

});

</script>

@endsection