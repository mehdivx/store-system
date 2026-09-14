@extends('layouts.app')

@section('content')

<div class="checkout-page">

    <!-- Header -->
    <section class="checkout-header">

        <div>
            <span class="checkout-badge">📦 إتمام الطلب</span>

            <h1>إكمال طلبك</h1>

            <p>
                أدخل معلومات التوصيل واختر طريقة الدفع المناسبة
            </p>
        </div>

        <a href="/cart" class="back-cart">
            → العودة للسلة
        </a>

    </section>


    <!-- Steps -->
    <div class="checkout-steps">

        <div class="step active">
            <span>1</span>
            <div>
                <strong>معلومات الطلب</strong>
                <small>العنوان والتوصيل</small>
            </div>
        </div>

        <div class="step-line"></div>

        <div class="step">
            <span>2</span>
            <div>
                <strong>مراجعة الطلب</strong>
                <small>تأكد من التفاصيل</small>
            </div>
        </div>

        <div class="step-line"></div>

        <div class="step">
            <span>3</span>
            <div>
                <strong>تأكيد</strong>
                <small>إرسال الطلب</small>
            </div>
        </div>

    </div>


    <!-- Main -->
    <section class="checkout-layout">


        <!-- Left -->
        <div class="checkout-main">


            <!-- Customer Information -->
            <div class="checkout-card">

                <div class="card-title">

                    <div class="title-icon">
                        👤
                    </div>

                    <div>
                        <h2>معلومات الزبون</h2>
                        <p>أدخل معلوماتك حتى نتمكن من التواصل معك</p>
                    </div>

                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="full-name">
                            الاسم الكامل
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="full-name"
                            placeholder="مثال: محمد أحمد"
                        >

                        <small class="error-message"></small>

                    </div>


                    <div class="form-group">

                        <label for="phone">
                            رقم الهاتف
                            <span>*</span>
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            placeholder="07XXXXXXXXX"
                        >

                        <small class="error-message"></small>

                    </div>


                    <!-- <div class="form-group full">

                        <label for="email">
                            البريد الإلكتروني
                            <small>(اختياري)</small>
                        </label>

                        <input
                            type="email"
                            id="email"
                            placeholder="example@email.com"
                        >

                    </div> -->

                </div>

            </div>


            <!-- Address -->
            <div class="checkout-card">

                <div class="card-title">

                    <div class="title-icon">
                        📍
                    </div>

                    <div>
                        <h2>عنوان التوصيل</h2>
                        <p>أين تريد استلام طلبك؟</p>
                    </div>

                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label for="province">
                            المحافظة
                            <span>*</span>
                        </label>

                        <select id="province">

                            <option value="">
                                اختر المحافظة
                            </option>

                            <option value="basra">
                                البصرة
                            </option>

                            <option value="baghdad">
                                بغداد
                            </option>

                            <option value="najaf">
                                النجف
                            </option>

                            <option value="karbala">
                                كربلاء
                            </option>

                            <option value="dhiqar">
                                ذي قار
                            </option>

                            <option value="maysan">
                                ميسان
                            </option>

                            <option value="wasit">
                                واسط
                            </option>

                            <option value="babylon">
                                بابل
                            </option>

                            <option value="qadisiyah">
                                القادسية
                            </option>

                            <option value="muthanna">
                                المثنى
                            </option>

                            <option value="anbar">
                                الأنبار
                            </option>

                            <option value="diyala">
                                ديالى
                            </option>

                            <option value="salahuddin">
                                صلاح الدين
                            </option>

                            <option value="kirkuk">
                                كركوك
                            </option>

                            <option value="nineveh">
                                نينوى
                            </option>

                            <option value="erbil">
                                أربيل
                            </option>

                            <option value="sulaymaniyah">
                                السليمانية
                            </option>

                            <option value="duhok">
                                دهوك
                            </option>

                        </select>

                        <small class="error-message"></small>

                    </div>


                    <div class="form-group">

                        <label for="city">
                            المنطقة / القضاء
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="city"
                            placeholder="مثال: العشار"
                        >

                        <small class="error-message"></small>

                    </div>


                    <div class="form-group full">

                        <label for="address">
                            العنوان بالتفصيل
                            <span>*</span>
                        </label>

                        <textarea
                            id="address"
                            rows="4"
                            placeholder="الشارع، المحلة، الزقاق، أقرب نقطة دالة..."
                        ></textarea>

                        <small class="error-message"></small>

                    </div>


                    <div class="form-group full">

                        <label for="notes">
                            ملاحظات الطلب
                            <small>(اختياري)</small>
                        </label>

                        <textarea
                            id="notes"
                            rows="3"
                            placeholder="أي ملاحظات تريد إضافتها للطلب..."
                        ></textarea>

                    </div>

                </div>

            </div>


            <!-- Payment -->
            <div class="checkout-card">

                <div class="card-title">

                    <div class="title-icon">
                        💵
                    </div>

                    <div>
                        <h2>طريقة الدفع</h2>
                        <p>اختر طريقة الدفع المتاحة حاليا</p>
                    </div>

                </div>


                <div class="payment-option selected">

                    <div class="payment-radio">
                        <span></span>
                    </div>

                    <div class="payment-icon">
                        💵
                    </div>

                    <div class="payment-info">

                        <strong>الدفع عند الاستلام</strong>

                        <p>
                            ادفع قيمة الطلب نقدا عند استلامه
                        </p>

                    </div>

                    <div class="payment-status">
                        متاح
                    </div>

                </div>


                <div class="payment-note">

                    <span>ℹ️</span>

                    <p>
                        حاليا الدفع المتاح هو الدفع عند الاستلام فقط
                    </p>

                </div>

            </div>


            <!-- Confirmation -->
            <div class="confirmation-box">

                <label class="checkbox-wrapper">

                    <input type="checkbox" id="terms">

                    <span class="custom-checkbox"></span>

                    <span class="checkbox-text">
                        أوافق على بيانات الطلب وأتعهد بأن المعلومات المدخلة صحيحة
                    </span>

                </label>

                <small id="terms-error"></small>

            </div>


            <!-- Mobile Confirm -->
            <button
                type="button"
                class="mobile-submit"
                id="mobile-submit"
            >
                تأكيد الطلب
                <span>←</span>
            </button>


        </div>


        <!-- Right Summary -->
        <aside class="checkout-summary">

            <div class="summary-header">

                <div>
                    <h2>ملخص الطلب</h2>
                    <span>3 منتجات</span>
                </div>

                <a href="/cart">
                    تعديل
                </a>

            </div>


            <!-- Product 1 -->
            <div class="summary-product">

                <div class="summary-image">

                    <img
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80"
                        alt="سماعات لاسلكية"
                    >

                    <span>1</span>

                </div>

                <div class="summary-product-info">

                    <strong>سماعات لاسلكية</strong>

                    <small>
                        35,000 د.ع
                    </small>

                </div>

                <strong class="summary-product-price">
                    35,000
                </strong>

            </div>


            <!-- Product 2 -->
            <div class="summary-product">

                <div class="summary-image">

                    <img
                        src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=200&q=80"
                        alt="حذاء رياضي"
                    >

                    <span>2</span>

                </div>

                <div class="summary-product-info">

                    <strong>حذاء رياضي</strong>

                    <small>
                        45,000 د.ع × 2
                    </small>

                </div>

                <strong class="summary-product-price">
                    90,000
                </strong>

            </div>


            <!-- Product 3 -->
            <div class="summary-product">

                <div class="summary-image">

                    <img
                        src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=200&q=80"
                        alt="ساعة ذكية"
                    >

                    <span>1</span>

                </div>

                <div class="summary-product-info">

                    <strong>ساعة ذكية</strong>

                    <small>
                        75,000 د.ع
                    </small>

                </div>

                <strong class="summary-product-price">
                    75,000
                </strong>

            </div>


            <div class="summary-divider"></div>


            <div class="summary-row">

                <span>المجموع الفرعي</span>

                <strong>
                    200,000 د.ع
                </strong>

            </div>


            <div class="summary-row">

                <span>التوصيل</span>

                <strong>
                    5,000 د.ع
                </strong>

            </div>


            <div class="summary-divider"></div>


            <div class="summary-total">

                <span>الإجمالي</span>

                <strong>
                    205,000 د.ع
                </strong>

            </div>


            <!-- Desktop Confirm -->
            <button
                type="button"
                class="submit-order"
                id="submit-order"
            >
                <span>تأكيد الطلب</span>
                <span>←</span>
            </button>


            <a href="/cart" class="summary-back">
                → العودة إلى السلة
            </a>


            <div class="delivery-info">

                <div class="delivery-item">

                    <div class="delivery-icon">
                        🚚
                    </div>

                    <div>
                        <strong>توصيل للعنوان</strong>
                        <p>سيتم التواصل معك لتأكيد الطلب</p>
                    </div>

                </div>


                <div class="delivery-item">

                    <div class="delivery-icon">
                        🔒
                    </div>

                    <div>
                        <strong>طلب آمن</strong>
                        <p>معلوماتك تستخدم لإتمام الطلب فقط</p>
                    </div>

                </div>

            </div>

        </aside>

    </section>

</div>


<!-- Success Modal -->
<div class="success-overlay" id="success-overlay">

    <div class="success-modal">

        <div class="success-icon">
            ✓
        </div>

        <span class="success-label">
            تم بنجاح
        </span>

        <h2>
            تم إرسال طلبك
        </h2>

        <p>
            شكرا لطلبك من متجرنا
            سيتم التواصل معك لتأكيد الطلب وتفاصيل التوصيل
        </p>

        <div class="order-number">

            <span>
                رقم الطلب
            </span>

            <strong id="generated-order">
                #ST-000001
            </strong>

        </div>

        <a href="/" class="success-home">
            العودة للرئيسية
        </a>

    </div>

</div>


<style>

    * {
        box-sizing: border-box;
    }


    .checkout-page {
        max-width: 1250px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        color: #111827;
    }


    /* Header */

    .checkout-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 30px;
        margin-bottom: 30px;
    }

    .checkout-badge {
        display: inline-flex;
        padding: 8px 14px;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .checkout-header h1 {
        margin: 0;
        font-size: 38px;
        font-weight: 900;
        letter-spacing: -1px;
    }

    .checkout-header p {
        margin: 10px 0 0;
        color: #6b7280;
        font-size: 15px;
    }

    .back-cart {
        color: #4f46e5;
        text-decoration: none;
        font-weight: 800;
        white-space: nowrap;
    }


    /* Steps */

    .checkout-steps {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        padding: 18px 25px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 11px;
        flex: 1;
    }

    .step > span {
        width: 36px;
        height: 36px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: #f3f4f6;
        color: #9ca3af;
        font-size: 13px;
        font-weight: 900;
    }

    .step.active > span {
        background: #4f46e5;
        color: white;
    }

    .step strong {
        display: block;
        font-size: 13px;
    }

    .step small {
        display: block;
        margin-top: 3px;
        color: #9ca3af;
        font-size: 11px;
    }

    .step-line {
        width: 55px;
        height: 1px;
        background: #e5e7eb;
        margin: 0 20px;
    }


    /* Layout */

    .checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 390px;
        gap: 25px;
        align-items: start;
    }

    .checkout-main {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }


    /* Cards */

    .checkout-card {
        padding: 25px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 21px;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 25px;
    }

    .title-icon {
        width: 44px;
        height: 44px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #eef2ff;
        border-radius: 12px;
        font-size: 20px;
    }

    .card-title h2 {
        margin: 0 0 4px;
        font-size: 19px;
    }

    .card-title p {
        margin: 0;
        color: #9ca3af;
        font-size: 12px;
    }


    /* Forms */

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 19px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
    }

    .form-group label > span {
        color: #ef4444;
    }

    .form-group label small {
        color: #9ca3af;
        font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 11px;
        padding: 13px 14px;
        background: #ffffff;
        color: #111827;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 90px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
    }

    .form-group.invalid input,
    .form-group.invalid select,
    .form-group.invalid textarea {
        border-color: #ef4444;
    }

    .error-message {
        display: none;
        margin-top: 5px;
        color: #ef4444;
        font-size: 11px;
    }

    .form-group.invalid .error-message {
        display: block;
    }


    /* Payment */

    .payment-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 2px solid #4f46e5;
        background: #f8f7ff;
        border-radius: 15px;
    }

    .payment-radio {
        width: 20px;
        height: 20px;
        border: 2px solid #4f46e5;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .payment-radio span {
        width: 9px;
        height: 9px;
        background: #4f46e5;
        border-radius: 50%;
    }

    .payment-icon {
        width: 42px;
        height: 42px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: white;
        border-radius: 11px;
        font-size: 20px;
    }

    .payment-info {
        flex: 1;
    }

    .payment-info strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .payment-info p {
        margin: 0;
        color: #9ca3af;
        font-size: 11px;
    }

    .payment-status {
        padding: 6px 9px;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
    }

    .payment-note {
        display: flex;
        gap: 9px;
        align-items: center;
        margin-top: 12px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
    }

    .payment-note p {
        margin: 0;
        color: #6b7280;
        font-size: 11px;
    }


    /* Confirmation */

    .confirmation-box {
        padding: 17px 20px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        user-select: none;
    }

    .checkbox-wrapper input {
        display: none;
    }

    .custom-checkbox {
        width: 20px;
        height: 20px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        flex-shrink: 0;
        position: relative;
    }

    .checkbox-wrapper input:checked + .custom-checkbox {
        background: #4f46e5;
        border-color: #4f46e5;
    }

    .checkbox-wrapper input:checked + .custom-checkbox::after {
        content: "✓";
        position: absolute;
        color: white;
        font-size: 13px;
        font-weight: 900;
        left: 4px;
        top: 0px;
    }

    .checkbox-text {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.7;
    }

    #terms-error {
        display: none;
        margin-top: 8px;
        color: #ef4444;
        font-size: 11px;
    }


    /* Summary */

    .checkout-summary {
        position: sticky;
        top: 25px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.05);
    }

    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .summary-header h2 {
        margin: 0 0 4px;
        font-size: 20px;
    }

    .summary-header span {
        color: #9ca3af;
        font-size: 11px;
    }

    .summary-header a {
        color: #4f46e5;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
    }


    /* Summary Products */

    .summary-product {
        display: grid;
        grid-template-columns: 58px minmax(0, 1fr) auto;
        align-items: center;
        gap: 11px;
        margin-bottom: 16px;
    }

    .summary-image {
        width: 58px;
        height: 58px;
        position: relative;
        overflow: visible;
        border-radius: 11px;
    }

    .summary-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 11px;
        display: block;
    }

    .summary-image span {
        position: absolute;
        top: -7px;
        right: -7px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #4f46e5;
        color: white;
        border: 2px solid white;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 900;
    }

    .summary-product-info {
        min-width: 0;
    }

    .summary-product-info strong {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 12px;
    }

    .summary-product-info small {
        display: block;
        margin-top: 4px;
        color: #9ca3af;
        font-size: 10px;
    }

    .summary-product-price {
        font-size: 12px;
        white-space: nowrap;
    }


    /* Summary Rows */

    .summary-divider {
        height: 1px;
        background: #eef0f3;
        margin: 19px 0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 14px;
        color: #6b7280;
        font-size: 13px;
    }

    .summary-row strong {
        color: #111827;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .summary-total span {
        font-size: 15px;
        font-weight: 900;
    }

    .summary-total strong {
        color: #4f46e5;
        font-size: 21px;
    }


    /* Submit */

    .submit-order,
    .mobile-submit {
        width: 100%;
        height: 52px;
        border: 0;
        border-radius: 13px;
        background: #4f46e5;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 13px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
        transition: 0.2s;
    }

    .submit-order:hover,
    .mobile-submit:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }

    .summary-back {
        display: block;
        margin-top: 14px;
        text-align: center;
        color: #6b7280;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }


    /* Delivery */

    .delivery-info {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef0f3;
    }

    .delivery-item {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 15px;
    }

    .delivery-item:last-child {
        margin-bottom: 0;
    }

    .delivery-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border-radius: 9px;
        font-size: 15px;
    }

    .delivery-item strong {
        display: block;
        font-size: 11px;
    }

    .delivery-item p {
        margin: 3px 0 0;
        color: #9ca3af;
        font-size: 9px;
    }


    .mobile-submit {
        display: none;
    }


    /* Success */

    .success-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(6px);
    }

    .success-modal {
        width: 100%;
        max-width: 450px;
        padding: 38px 30px;
        text-align: center;
        background: white;
        border-radius: 25px;
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2);
        animation: modalIn 0.25s ease;
    }

    @keyframes modalIn {

        from {
            opacity: 0;
            transform: translateY(15px) scale(0.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

    }

    .success-icon {
        width: 70px;
        height: 70px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 50%;
        font-size: 35px;
        font-weight: 900;
    }

    .success-label {
        color: #16a34a;
        font-size: 12px;
        font-weight: 800;
    }

    .success-modal h2 {
        margin: 8px 0 10px;
        font-size: 25px;
    }

    .success-modal > p {
        margin: 0 auto 20px;
        max-width: 340px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.8;
    }

    .order-number {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 15px;
        margin-bottom: 18px;
        background: #f8fafc;
        border-radius: 11px;
    }

    .order-number span {
        color: #6b7280;
        font-size: 11px;
    }

    .order-number strong {
        color: #4f46e5;
        font-size: 13px;
    }

    .success-home {
        display: block;
        padding: 13px;
        background: #4f46e5;
        color: white;
        text-decoration: none;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 800;
    }


    /* Responsive */

    @media (max-width: 1000px) {

        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-summary {
            position: static;
        }

    }


    @media (max-width: 700px) {

        .checkout-page {
            padding: 30px 14px 60px;
        }

        .checkout-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .checkout-header h1 {
            font-size: 30px;
        }

        .checkout-steps {
            padding: 15px;
            overflow-x: auto;
        }

        .step {
            min-width: 145px;
        }

        .step-line {
            width: 20px;
            margin: 0 8px;
        }

        .step strong {
            font-size: 11px;
        }

        .step small {
            font-size: 9px;
        }

        .checkout-card {
            padding: 20px 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .payment-option {
            flex-wrap: wrap;
        }

        .payment-status {
            margin-right: 32px;
        }

        .checkout-summary {
            padding: 20px 16px;
        }

        .submit-order {
            display: none;
        }

        .mobile-submit {
            display: flex;
        }

    }

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const submitButtons = [
        document.getElementById('submit-order'),
        document.getElementById('mobile-submit')
    ];

    const successOverlay = document.getElementById('success-overlay');

    const requiredFields = [
        {
            id: 'full-name',
            message: 'اكتب الاسم الكامل'
        },
        {
            id: 'phone',
            message: 'اكتب رقم الهاتف'
        },
        {
            id: 'province',
            message: 'اختر المحافظة'
        },
        {
            id: 'city',
            message: 'اكتب المنطقة أو القضاء'
        },
        {
            id: 'address',
            message: 'اكتب العنوان بالتفصيل'
        }
    ];


    function validateForm() {

        let valid = true;

        requiredFields.forEach(function (field) {

            const element = document.getElementById(field.id);
            const group = element.closest('.form-group');
            const error = group.querySelector('.error-message');

            group.classList.remove('invalid');
            error.textContent = '';

            if (!element.value.trim()) {

                group.classList.add('invalid');
                error.textContent = field.message;

                valid = false;

            }

        });


        const terms = document.getElementById('terms');
        const termsError = document.getElementById('terms-error');

        termsError.style.display = 'none';

        if (!terms.checked) {

            termsError.textContent =
                'يجب الموافقة على بيانات الطلب قبل التأكيد';

            termsError.style.display = 'block';

            valid = false;

        }


        return valid;

    }


    submitButtons.forEach(function (button) {

        if (!button) {
            return;
        }

        button.addEventListener('click', function () {

            if (!validateForm()) {

                const firstInvalid =
                    document.querySelector('.form-group.invalid');

                if (firstInvalid) {

                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                }

                return;

            }


            const orderNumber =
                'ST-' +
                Math.floor(100000 + Math.random() * 900000);

            document.getElementById('generated-order').textContent =
                '#' + orderNumber;


            successOverlay.style.display = 'flex';

        });

    });


    /* Remove validation message while typing */

    document.querySelectorAll(
        '.form-group input, .form-group select, .form-group textarea'
    ).forEach(function (element) {

        element.addEventListener('input', function () {

            const group = this.closest('.form-group');

            if (this.value.trim()) {

                group.classList.remove('invalid');

                const error =
                    group.querySelector('.error-message');

                if (error) {
                    error.textContent = '';
                }

            }

        });

        element.addEventListener('change', function () {

            const group = this.closest('.form-group');

            if (this.value.trim()) {

                group.classList.remove('invalid');

                const error =
                    group.querySelector('.error-message');

                if (error) {
                    error.textContent = '';
                }

            }

        });

    });


    document.getElementById('terms').addEventListener(
        'change',
        function () {

            if (this.checked) {
                document.getElementById('terms-error').style.display =
                    'none';
            }

        }
    );

});

</script>

@endsection