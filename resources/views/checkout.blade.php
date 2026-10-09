@extends('layouts.app')

@section('title', 'إتمام الطلب')

@section('content')

<style>

    /* =========================================================
       CHECKOUT
    ========================================================= */

    .checkout-page {

        max-width: 1250px;

        margin: 0 auto;

        padding: 35px 18px 70px;

        direction: rtl;

    }

    .checkout-header {

        margin-bottom: 28px;

    }

    .checkout-header h1 {

        margin: 0 0 8px;

        font-size: 30px;

        font-weight: 900;

        color: #111827;

    }

    .checkout-header p {

        margin: 0;

        color: #6b7280;

        font-size: 14px;

    }

    /* =========================================================
       STEPS
    ========================================================= */

    .checkout-steps {

        display: flex;

        align-items: center;

        gap: 10px;

        margin-bottom: 30px;

        overflow-x: auto;

        padding-bottom: 4px;

    }

    .checkout-step {

        display: flex;

        align-items: center;

        gap: 9px;

        flex-shrink: 0;

        color: #9ca3af;

        font-size: 13px;

        font-weight: 800;

    }

    .checkout-step-number {

        width: 32px;

        height: 32px;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #f3f4f6;

        color: #6b7280;

        font-weight: 900;

    }

    .checkout-step.active {

        color: #4f46e5;

    }

    .checkout-step.active .checkout-step-number {

        background: #4f46e5;

        color: #fff;

    }

    .checkout-step-line {

        width: 45px;

        height: 1px;

        background: #e5e7eb;

        flex-shrink: 0;

    }

    /* =========================================================
       STORE ALERT
    ========================================================= */

    .store-alert {

        display: flex;

        align-items: flex-start;

        gap: 12px;

        padding: 16px 18px;

        border-radius: 14px;

        margin-bottom: 24px;

        background: #fff7ed;

        border: 1px solid #fed7aa;

        color: #9a3412;

    }

    .store-alert.success {

        background: #f0fdf4;

        border-color: #bbf7d0;

        color: #166534;

    }

    .store-alert-icon {

        width: 36px;

        height: 36px;

        border-radius: 10px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: rgba(255, 255, 255, .7);

        flex-shrink: 0;

        font-size: 18px;

    }

    .store-alert-content strong {

        display: block;

        margin-bottom: 4px;

        font-size: 14px;

        font-weight: 900;

    }

    .store-alert-content span {

        display: block;

        font-size: 12px;

        line-height: 1.7;

    }

    /* =========================================================
       LAYOUT
    ========================================================= */

    .checkout-layout {

        display: grid;

        grid-template-columns: minmax(0, 1fr) 380px;

        gap: 24px;

        align-items: start;

    }

    .checkout-main {

        min-width: 0;

    }

    .checkout-sidebar {

        position: sticky;

        top: 20px;

    }

    /* =========================================================
       CARDS
    ========================================================= */

    .checkout-card {

        background: #fff;

        border: 1px solid #eef0f4;

        border-radius: 18px;

        padding: 24px;

        margin-bottom: 18px;

        box-shadow: 0 8px 30px rgba(17, 24, 39, .04);

    }

    .card-title {

        display: flex;

        align-items: center;

        gap: 12px;

        margin-bottom: 22px;

    }

    .title-icon {

        width: 42px;

        height: 42px;

        border-radius: 12px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #eef2ff;

        color: #4f46e5;

        font-size: 19px;

        flex-shrink: 0;

    }

    .card-title h2 {

        margin: 0 0 4px;

        color: #111827;

        font-size: 17px;

        font-weight: 900;

    }

    .card-title p {

        margin: 0;

        color: #9ca3af;

        font-size: 12px;

    }

    /* =========================================================
       FORM
    ========================================================= */

    .form-grid {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 17px;

    }

    .form-group {

        min-width: 0;

    }

    .form-group.full {

        grid-column: 1 / -1;

    }

    .form-label {

        display: block;

        margin-bottom: 8px;

        color: #374151;

        font-size: 13px;

        font-weight: 800;

    }

    .required {

        color: #ef4444;

    }

    .form-input,

    .form-select,

    .form-textarea {

        width: 100%;

        box-sizing: border-box;

        border: 1px solid #e5e7eb;

        border-radius: 11px;

        background: #fff;

        color: #111827;

        font-family: inherit;

        font-size: 13px;

        outline: none;

        transition: .2s ease;

    }

    .form-input,

    .form-select {

        height: 46px;

        padding: 0 13px;

    }

    .form-textarea {

        min-height: 105px;

        padding: 12px 13px;

        resize: vertical;

    }

    .form-input:focus,

    .form-select:focus,

    .form-textarea:focus {

        border-color: #6366f1;

        box-shadow: 0 0 0 3px rgba(99, 102, 241, .08);

    }

    .form-input.is-invalid,

    .form-select.is-invalid,

    .form-textarea.is-invalid {

        border-color: #ef4444;

    }

    .field-error {

        margin-top: 6px;

        color: #dc2626;

        font-size: 11px;

        font-weight: 700;

    }

    /* =========================================================
       COUPON
    ========================================================= */

    .coupon-checkout-box {

        padding: 16px;

        border-radius: 14px;

        background: #f9fafb;

        border: 1px solid #eef0f4;

    }

    .coupon-checkout-box label {

        display: block;

        margin-bottom: 9px;

        color: #374151;

        font-size: 13px;

        font-weight: 800;

    }

    .coupon-checkout-input {

        display: flex;

        gap: 8px;

    }

    .coupon-checkout-input input {

        flex: 1;

        min-width: 0;

        height: 46px;

        padding: 0 13px;

        border: 1px solid #e5e7eb;

        border-radius: 11px;

        outline: none;

        background: #fff;

        color: #111827;

        font-family: inherit;

        font-size: 13px;

        font-weight: 700;

        text-transform: uppercase;

        direction: ltr;

        text-align: left;

        transition: .2s ease;

    }

    .coupon-checkout-input input:focus {

        border-color: #6366f1;

        box-shadow: 0 0 0 3px rgba(99, 102, 241, .08);

    }

    .coupon-checkout-input button {

        min-width: 90px;

        border: 0;

        padding: 0 18px;

        border-radius: 11px;

        background: #111827;

        color: #fff;

        font-family: inherit;

        font-size: 12px;

        font-weight: 900;

        cursor: pointer;

        transition: .2s ease;

    }

    .coupon-checkout-input button:hover {

        background: #1f2937;

    }

    .coupon-checkout-input button:disabled {

        opacity: .6;

        cursor: not-allowed;

    }

    .coupon-result {

        display: none;

        margin-top: 10px;

        padding: 10px 12px;

        border-radius: 10px;

        font-size: 12px;

        font-weight: 800;

        line-height: 1.7;

    }

    .coupon-result.success {

        display: block;

        background: #f0fdf4;

        color: #15803d;

        border: 1px solid #bbf7d0;

    }

    .coupon-result.error {

        display: block;

        background: #fef2f2;

        color: #dc2626;

        border: 1px solid #fecaca;

    }

    /* =========================================================
       PAYMENT
    ========================================================= */

    .payment-option {

        position: relative;

    }

    .payment-option input {

        position: absolute;

        opacity: 0;

        pointer-events: none;

    }

    .payment-label {

        display: flex;

        align-items: center;

        gap: 14px;

        padding: 15px;

        border: 1px solid #e5e7eb;

        border-radius: 13px;

        cursor: pointer;

        transition: .2s ease;

    }

    .payment-label:hover {

        border-color: #c7d2fe;

    }

    .payment-option input:checked + .payment-label {

        border-color: #6366f1;

        background: #f5f3ff;

        box-shadow: 0 0 0 2px rgba(99, 102, 241, .06);

    }

    .payment-icon {

        width: 42px;

        height: 42px;

        border-radius: 11px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #eef2ff;

        font-size: 19px;

        flex-shrink: 0;

    }

    .payment-info strong {

        display: block;

        margin-bottom: 4px;

        color: #111827;

        font-size: 13px;

        font-weight: 900;

    }

    .payment-info span {

        color: #6b7280;

        font-size: 11px;

    }

    /* =========================================================
       TERMS
    ========================================================= */

    .terms-box {

        display: flex;

        align-items: flex-start;

        gap: 10px;

        padding: 14px;

        border-radius: 12px;

        background: #f9fafb;

        border: 1px solid #eef0f4;

    }

    .terms-box input {

        width: 17px;

        height: 17px;

        margin-top: 1px;

        accent-color: #4f46e5;

        flex-shrink: 0;

    }

    .terms-box label {

        color: #4b5563;

        font-size: 12px;

        line-height: 1.8;

        cursor: pointer;

    }

    /* =========================================================
       SUMMARY
    ========================================================= */

    .summary-card {

        overflow: hidden;

    }

    .summary-title {

        margin-bottom: 18px;

        color: #111827;

        font-size: 17px;

        font-weight: 900;

    }

    .summary-products {

        display: flex;

        flex-direction: column;

        gap: 13px;

        margin-bottom: 20px;

    }

    .summary-product {

        display: flex;

        align-items: center;

        gap: 11px;

    }

    .summary-product-image {

        width: 58px;

        height: 58px;

        border-radius: 11px;

        overflow: hidden;

        background: #f3f4f6;

        flex-shrink: 0;

    }

    .summary-product-image img {

        width: 100%;

        height: 100%;

        object-fit: cover;

    }

    .summary-product-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #9ca3af;

        font-size: 20px;

    }

    .summary-product-info {

        min-width: 0;

        flex: 1;

    }

    .summary-product-name {

        margin-bottom: 4px;

        color: #111827;

        font-size: 12px;

        font-weight: 800;

        line-height: 1.5;

        display: -webkit-box;

        -webkit-line-clamp: 2;

        -webkit-box-orient: vertical;

        overflow: hidden;

    }

    .summary-product-meta {

        color: #9ca3af;

        font-size: 10px;

    }

    .summary-product-price {

        color: #111827;

        font-size: 12px;

        font-weight: 900;

        white-space: nowrap;

    }

    .summary-divider {

        height: 1px;

        background: #eef0f4;

        margin: 17px 0;

    }

    .summary-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        margin-bottom: 12px;

        color: #6b7280;

        font-size: 12px;

    }

    .summary-row strong {

        color: #111827;

        font-size: 13px;

        font-weight: 900;

        white-space: nowrap;

    }

    #coupon-summary-row {

        padding: 9px 10px;

        margin: 3px 0 12px;

        border-radius: 9px;

        background: #f0fdf4;

    }

    #coupon-summary-row span {

        color: #15803d;

        font-weight: 800;

    }

    #coupon-summary-discount {

        color: #16a34a !important;

    }

    .summary-total {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        padding-top: 16px;

        border-top: 1px solid #eef0f4;

    }

    .summary-total span {

        color: #111827;

        font-size: 14px;

        font-weight: 900;

    }

    .summary-total strong {

        color: #4f46e5;

        font-size: 21px;

        font-weight: 950;

        white-space: nowrap;

    }

    /* =========================================================
       SUBMIT
    ========================================================= */

    .checkout-submit {

        width: 100%;

        height: 52px;

        margin-top: 17px;

        border: 0;

        border-radius: 13px;

        background: #4f46e5;

        color: #fff;

        font-family: inherit;

        font-size: 14px;

        font-weight: 900;

        cursor: pointer;

        transition: .2s ease;

    }

    .checkout-submit:hover {

        background: #4338ca;

    }

    .checkout-submit:disabled {

        opacity: .55;

        cursor: not-allowed;

    }

    .back-to-cart {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 100%;

        height: 46px;

        margin-top: 9px;

        border-radius: 12px;

        background: #f9fafb;

        color: #374151;

        text-decoration: none;

        font-size: 12px;

        font-weight: 800;

        border: 1px solid #eef0f4;

        box-sizing: border-box;

    }

    .back-to-cart:hover {

        background: #f3f4f6;

    }

    /* =========================================================
       SECURITY NOTE
    ========================================================= */

    .secure-note {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        margin-top: 14px;

        color: #9ca3af;

        font-size: 10px;

        text-align: center;

    }

    /* =========================================================
       MOBILE BOTTOM
    ========================================================= */

    .mobile-submit {

        display: none;

    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 950px) {

        .checkout-layout {

            grid-template-columns: minmax(0, 1fr);

        }

        .checkout-sidebar {

            position: static;

        }

        .desktop-submit {

            display: none;

        }

        .mobile-submit {

            display: block;

        }

    }

    @media (max-width: 650px) {

        .checkout-page {

            padding: 25px 12px 40px;

        }

        .checkout-header h1 {

            font-size: 24px;

        }

        .checkout-card {

            padding: 17px;

            border-radius: 15px;

        }

        .form-grid {

            grid-template-columns: 1fr;

            gap: 14px;

        }

        .form-group.full {

            grid-column: auto;

        }

        .coupon-checkout-input {

            flex-direction: column;

        }

        .coupon-checkout-input button {

            width: 100%;

            height: 45px;

        }

        .summary-product-image {

            width: 52px;

            height: 52px;

        }

        .summary-total strong {

            font-size: 18px;

        }

    }

</style>

<div class="checkout-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="checkout-header">

        <h1>إتمام الطلب</h1>

        <p>

            راجع معلوماتك وأكمل الطلب حتى نجهزه إلك.

        </p>

    </div>

    {{-- =====================================================
         STEPS
    ====================================================== --}}

    <div class="checkout-steps">

        <div class="checkout-step active">

            <div class="checkout-step-number">

                1

            </div>

            <span>

                معلومات الطلب

            </span>

        </div>

        <div class="checkout-step-line"></div>

        <div class="checkout-step active">

            <div class="checkout-step-number">

                2

            </div>

            <span>

                العنوان

            </span>

        </div>

        <div class="checkout-step-line"></div>

        <div class="checkout-step active">

            <div class="checkout-step-number">

                3

            </div>

            <span>

                التأكيد

            </span>

        </div>

    </div>

    {{-- =====================================================
         STORE STATUS
    ====================================================== --}}

    @if (! $storeAcceptingOrders)

        <div class="store-alert">

            <div class="store-alert-icon">

                ⚠️

            </div>

            <div class="store-alert-content">

                <strong>

                    المتجر متوقف حالياً عن استقبال الطلبات

                </strong>

                <span>

                    حالياً ما نكدر نستقبل طلب جديد.

                    حاول مرة ثانية بعدين.

                </span>

            </div>

        </div>

    @else

        <div class="store-alert success">

            <div class="store-alert-icon">

                ✓

            </div>

            <div class="store-alert-content">

                <strong>

                    المتجر يستقبل الطلبات حالياً

                </strong>

                <span>

                    تگدر تكمل طلبك بشكل طبيعي.

                </span>

            </div>

        </div>

    @endif

    {{-- =====================================================
         GLOBAL VALIDATION ERRORS
    ====================================================== --}}

    @if ($errors->any())

        <div class="store-alert">

            <div class="store-alert-icon">

                ⚠️

            </div>

            <div class="store-alert-content">

                <strong>

                    راجع المعلومات المدخلة

                </strong>

                <span>

                    {{ $errors->first() }}

                </span>

            </div>

        </div>

    @endif

    {{-- =====================================================
         CHECKOUT FORM
    ====================================================== --}}

    <form

        id="checkout-form"

        method="POST"

        action="{{ route('checkout.store') }}"

    >

        @csrf

        <input

            type="hidden"

            name="checkout_token"

            value="{{ $checkoutToken }}"

        >

        <div class="checkout-layout">

            {{-- =================================================
                 MAIN
            ================================================== --}}

            <div class="checkout-main">

                {{-- =================================================
                     COUPON
                ================================================== --}}

                <div class="checkout-card">

                    <div class="card-title">

                        <div class="title-icon">

                            🎟️

                        </div>

                        <div>

                            <h2>

                                كود الخصم

                            </h2>

                            <p>

                                إذا عندك كوبون خصم دخله هنا

                            </p>

                        </div>

                    </div>

                    <div class="coupon-checkout-box">

                        <label for="coupon_code">

                            كود الخصم

                        </label>

                        <div class="coupon-checkout-input">

                            <input

                                type="text"

                                id="coupon_code"

                                name="coupon_code"

                                value="{{ old('coupon_code') }}"

                                maxlength="30"

                                autocomplete="off"

                                placeholder="مثال: WELCOME10"

                                spellcheck="false"

                            >

                            <button

                                type="button"

                                id="check-coupon"

                            >

                                تحقق

                            </button>

                        </div>

                        <div

                            id="coupon-result"

                            class="coupon-result"

                        ></div>

                    </div>

                </div>

                {{-- =================================================
                     CUSTOMER INFORMATION
                ================================================== --}}

                <div class="checkout-card">

                    <div class="card-title">

                        <div class="title-icon">

                            👤

                        </div>

                        <div>

                            <h2>

                                معلومات العميل

                            </h2>

                            <p>

                                المعلومات اللي راح نستخدمها للطلب والتواصل

                            </p>

                        </div>

                    </div>

                    <div class="form-grid">

                        {{-- Full Name --}}

                        <div class="form-group">

                            <label

                                class="form-label"

                                for="full_name"

                            >

                                الاسم الكامل

                                <span class="required">*</span>

                            </label>

                            <input

                                class="form-input @error('full_name') is-invalid @enderror"

                                type="text"

                                id="full_name"

                                name="full_name"

                                value="{{ old('full_name', auth()->user()->name) }}"

                                maxlength="100"

                                autocomplete="name"

                                required

                            >

                            @error('full_name')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Phone --}}

                        <div class="form-group">

                            <label

                                class="form-label"

                                for="phone"

                            >

                                رقم الهاتف

                                <span class="required">*</span>

                            </label>

                            <input

                                class="form-input @error('phone') is-invalid @enderror"

                                type="tel"

                                id="phone"

                                name="phone"

                                value="{{ old('phone', auth()->user()->phone) }}"

                                maxlength="11"

                                inputmode="numeric"

                                autocomplete="tel"

                                placeholder="07xxxxxxxxx"

                                required

                            >

                            @error('phone')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Email --}}

                        <div class="form-group full">

                            <label

                                class="form-label"

                                for="email_display"

                            >

                                البريد الإلكتروني

                            </label>

                            <input

                                class="form-input"

                                type="email"

                                id="email_display"

                                value="{{ auth()->user()->email }}"

                                readonly

                            >

                        </div>

                    </div>

                </div>

                {{-- =================================================
                     ADDRESS
                ================================================== --}}

                <div class="checkout-card">

                    <div class="card-title">

                        <div class="title-icon">

                            📍

                        </div>

                        <div>

                            <h2>

                                عنوان التوصيل

                            </h2>

                            <p>

                                اكتب العنوان بشكل واضح حتى يوصل الطلب بدون مشاكل

                            </p>

                        </div>

                    </div>

                    <div class="form-grid">

                        {{-- Province --}}

                        <div class="form-group">

                            <label

                                class="form-label"

                                for="province"

                            >

                                المحافظة

                                <span class="required">*</span>

                            </label>

                            <select

                                class="form-select @error('province') is-invalid @enderror"

                                id="province"

                                name="province"

                                required

                            >

                                <option value="">

                                    اختر المحافظة

                                </option>

                                <option

                                    value="basra"

                                    @selected(old('province') === 'basra')

                                >

                                    البصرة

                                </option>

                                <option

                                    value="baghdad"

                                    @selected(old('province') === 'baghdad')

                                >

                                    بغداد

                                </option>

                                <option

                                    value="najaf"

                                    @selected(old('province') === 'najaf')

                                >

                                    النجف

                                </option>

                                <option

                                    value="karbala"

                                    @selected(old('province') === 'karbala')

                                >

                                    كربلاء

                                </option>

                                <option

                                    value="dhiqar"

                                    @selected(old('province') === 'dhiqar')

                                >

                                    ذي قار

                                </option>

                                <option

                                    value="maysan"

                                    @selected(old('province') === 'maysan')

                                >

                                    ميسان

                                </option>

                                <option

                                    value="wasit"

                                    @selected(old('province') === 'wasit')

                                >

                                    واسط

                                </option>

                                <option

                                    value="babylon"

                                    @selected(old('province') === 'babylon')

                                >

                                    بابل

                                </option>

                                <option

                                    value="qadisiyah"

                                    @selected(old('province') === 'qadisiyah')

                                >

                                    القادسية

                                </option>

                                <option

                                    value="muthanna"

                                    @selected(old('province') === 'muthanna')

                                >

                                    المثنى

                                </option>

                                <option

                                    value="anbar"

                                    @selected(old('province') === 'anbar')

                                >

                                    الأنبار

                                </option>

                                <option

                                    value="diyala"

                                    @selected(old('province') === 'diyala')

                                >

                                    ديالى

                                </option>

                                <option

                                    value="salahuddin"

                                    @selected(old('province') === 'salahuddin')

                                >

                                    صلاح الدين

                                </option>

                                <option

                                    value="kirkuk"

                                    @selected(old('province') === 'kirkuk')

                                >

                                    كركوك

                                </option>

                                <option

                                    value="nineveh"

                                    @selected(old('province') === 'nineveh')

                                >

                                    نينوى

                                </option>

                                <option

                                    value="erbil"

                                    @selected(old('province') === 'erbil')

                                >

                                    أربيل

                                </option>

                                <option

                                    value="sulaymaniyah"

                                    @selected(old('province') === 'sulaymaniyah')

                                >

                                    السليمانية

                                </option>

                                <option

                                    value="duhok"

                                    @selected(old('province') === 'duhok')

                                >

                                    دهوك

                                </option>

                            </select>

                            @error('province')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- City --}}

                        <div class="form-group">

                            <label

                                class="form-label"

                                for="city"

                            >

                                المدينة / القضاء

                                <span class="required">*</span>

                            </label>

                            <input

                                class="form-input @error('city') is-invalid @enderror"

                                type="text"

                                id="city"

                                name="city"

                                value="{{ old('city') }}"

                                maxlength="100"

                                autocomplete="address-level2"

                                required

                            >

                            @error('city')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Address --}}

                        <div class="form-group full">

                            <label

                                class="form-label"

                                for="address"

                            >

                                العنوان بالتفصيل

                                <span class="required">*</span>

                            </label>

                            <textarea

                                class="form-textarea @error('address') is-invalid @enderror"

                                id="address"

                                name="address"

                                maxlength="1000"

                                autocomplete="street-address"

                                placeholder="المنطقة، الشارع، أقرب نقطة دالة، رقم الدار..."

                                required

                            >{{ old('address') }}</textarea>

                            @error('address')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Notes --}}

                        <div class="form-group full">

                            <label

                                class="form-label"

                                for="notes"

                            >

                                ملاحظات إضافية

                                <span style="color:#9ca3af;font-weight:600;">

                                    (اختياري)

                                </span>

                            </label>

                            <textarea

                                class="form-textarea @error('notes') is-invalid @enderror"

                                id="notes"

                                name="notes"

                                maxlength="2000"

                                placeholder="أي ملاحظة تخص الطلب أو التوصيل..."

                            >{{ old('notes') }}</textarea>

                            @error('notes')

                                <div class="field-error">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                </div>

                {{-- =================================================
                     PAYMENT
                ================================================== --}}

                <div class="checkout-card">

                    <div class="card-title">

                        <div class="title-icon">

                            💵

                        </div>

                        <div>

                            <h2>

                                طريقة الدفع

                            </h2>

                            <p>

                                اختر طريقة الدفع المتاحة حالياً

                            </p>

                        </div>

                    </div>

                    <div class="payment-option">

                        <input

                            type="radio"

                            id="cash_on_delivery"

                            name="payment_method"

                            value="cash_on_delivery"

                            @checked(

                                old(

                                    'payment_method',

                                    'cash_on_delivery'

                                ) === 'cash_on_delivery'

                            )

                        >

                        <label

                            class="payment-label"

                            for="cash_on_delivery"

                        >

                            <div class="payment-icon">

                                💵

                            </div>

                            <div class="payment-info">

                                <strong>

                                    الدفع عند الاستلام

                                </strong>

                                <span>

                                    تدفع المبلغ عند استلام الطلب

                                </span>

                            </div>

                        </label>

                    </div>

                    @error('payment_method')

                        <div class="field-error">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                {{-- =================================================
                     TERMS
                ================================================== --}}

                <div class="checkout-card">

                    <div class="terms-box">

                        <input

                            type="checkbox"

                            id="terms"

                            name="terms"

                            value="1"

                            @checked(old('terms'))

                            required

                        >

                        <label for="terms">

                            أؤكد أن المعلومات المدخلة صحيحة،

                            وأوافق على إتمام الطلب حسب البيانات أعلاه.

                        </label>

                    </div>

                    @error('terms')

                        <div class="field-error">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                {{-- =================================================
                     MOBILE SUBMIT
                ================================================== --}}

                <div class="mobile-submit">

                    <button

                        type="submit"

                        class="checkout-submit"

                        id="mobile-submit-button"

                        @disabled(! $storeAcceptingOrders)

                    >

                        تأكيد وإتمام الطلب

                    </button>

                    <a

                        href="{{ route('cart.index') }}"

                        class="back-to-cart"

                    >

                        العودة إلى السلة

                    </a>

                    <div class="secure-note">

                        🔒 بيانات الطلب محمية وتتم معالجتها بشكل آمن

                    </div>

                </div>

            </div>

            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside class="checkout-sidebar">

                <div class="checkout-card summary-card">

                    <div class="summary-title">

                        ملخص الطلب

                    </div>

                    {{-- Products --}}

                    <div class="summary-products">

                        @foreach ($cartItems as $item)

                            @php

                                $product = $item->product;

                                if (! $product) {

                                    continue;

                                }

                                $unitPrice = $product->activeDiscount

                                    ? $product->activeDiscount->discountedPrice()

                                    : $product->price;

                                $lineTotal =

                                    $unitPrice *

                                    (int) $item->quantity;

                            @endphp

                            <div class="summary-product">

                                <div class="summary-product-image">

                                    @if ($product->image_path)

                                        <img

                                            src="{{ asset('storage/' . $product->image_path) }}"

                                            alt="{{ $product->name }}"

                                        >

                                    @else

                                        <div class="summary-product-placeholder">

                                            🛍️

                                        </div>

                                    @endif

                                </div>

                                <div class="summary-product-info">

                                    <div class="summary-product-name">

                                        {{ $product->name }}

                                    </div>

                                    <div class="summary-product-meta">

                                        الكمية: {{ $item->quantity }}

                                    </div>

                                </div>

                                <div class="summary-product-price">

                                    {{ number_format($lineTotal) }}

                                    د.ع

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="summary-divider"></div>

                    {{-- Subtotal --}}

                    <div class="summary-row">

                        <span>

                            المجموع الفرعي

                        </span>

                        <strong id="checkout-subtotal">

                            {{ number_format($subtotal) }}

                            د.ع

                        </strong>

                    </div>

                    {{-- Shipping --}}

                    <div class="summary-row">

                        <span>

                            أجور التوصيل

                        </span>

                        <strong id="checkout-shipping">

                            {{ number_format($shippingFee) }}

                            د.ع

                        </strong>

                    </div>

                    {{-- Coupon discount --}}

                    <div

                        class="summary-row"

                        id="coupon-summary-row"

                        style="display:none;"

                    >

                        <span>

                            الخصم

                        </span>

                        <strong id="coupon-summary-discount">

                            0 د.ع

                        </strong>

                    </div>

                    {{-- Total --}}

                    <div class="summary-total">

                        <span>

                            الإجمالي

                        </span>

                        <strong id="checkout-total">

                            {{ number_format($total) }}

                            د.ع

                        </strong>

                    </div>

                    {{-- Desktop submit --}}

                    <div class="desktop-submit">

                        <button

                            type="submit"

                            class="checkout-submit"

                            id="desktop-submit-button"

                            @disabled(! $storeAcceptingOrders)

                        >

                            تأكيد وإتمام الطلب

                        </button>

                        <a

                            href="{{ route('cart.index') }}"

                            class="back-to-cart"

                        >

                            العودة إلى السلة

                        </a>

                        <div class="secure-note">

                            🔒 بيانات الطلب محمية وتتم معالجتها بشكل آمن

                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       ELEMENTS
    ========================================================= */

    const couponInput =

        document.getElementById('coupon_code');

    const couponButton =

        document.getElementById('check-coupon');

    const couponResult =

        document.getElementById('coupon-result');

    const couponSummaryRow =

        document.getElementById('coupon-summary-row');

    const couponSummaryDiscount =

        document.getElementById(

            'coupon-summary-discount'

        );

    const subtotalElement =

        document.getElementById(

            'checkout-subtotal'

        );

    const shippingElement =

        document.getElementById(

            'checkout-shipping'

        );

    const totalElement =

        document.getElementById(

            'checkout-total'

        );

    const checkoutForm =

        document.getElementById(

            'checkout-form'

        );

    const desktopSubmitButton =

        document.getElementById(

            'desktop-submit-button'

        );

    const mobileSubmitButton =

        document.getElementById(

            'mobile-submit-button'

        );



    /* =========================================================
       SERVER VALUES
    ========================================================= */

    const originalSubtotal =

        {{ (int) $subtotal }};

    const originalShipping =

        {{ (int) $shippingFee }};



    /* =========================================================
       STATE
    ========================================================= */

    let appliedCoupon = null;

    let checkoutSubmitting = false;



    /* =========================================================
       HELPERS
    ========================================================= */

    function formatPrice(value) {

        return new Intl.NumberFormat('en-US')

            .format(value) + ' د.ع';

    }



    function showCouponMessage(

        message,

        type

    ) {

        couponResult.textContent =

            message;

        couponResult.className =

            'coupon-result ' + type;

    }



    function clearCoupon() {

        appliedCoupon = null;

        couponSummaryRow.style.display =

            'none';

        couponSummaryDiscount.textContent =

            '0 د.ع';

        subtotalElement.textContent =

            formatPrice(originalSubtotal);

        shippingElement.textContent =

            formatPrice(originalShipping);

        totalElement.textContent =

            formatPrice(

                originalSubtotal +

                originalShipping

            );

    }



    function normalizeCouponInput() {

        couponInput.value =

            couponInput.value

                .trim()

                .toUpperCase();

    }



    /* =========================================================
       INPUT
    ========================================================= */

    couponInput.addEventListener(

        'input',

        function () {

            normalizeCouponInput();

            if (appliedCoupon) {

                clearCoupon();

            }

            couponResult.className =

                'coupon-result';

            couponResult.textContent =

                '';

        }

    );



    couponInput.addEventListener(

        'keydown',

        function (event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                couponButton.click();

            }

        }

    );



    /* =========================================================
       VALIDATE COUPON
    ========================================================= */

    couponButton.addEventListener(

        'click',

        async function () {

            normalizeCouponInput();

            const code =

                couponInput.value;

            if (! code) {

                showCouponMessage(

                    'اكتب كود الخصم أولاً.',

                    'error'

                );

                clearCoupon();

                return;

            }



            const pattern =

                /^[A-Za-z0-9\_-]{3,30}$/;

            if (! pattern.test(code)) {

                showCouponMessage(

                    'صيغة كود الخصم غير صحيحة.',

                    'error'

                );

                clearCoupon();

                return;

            }



            couponButton.disabled =

                true;

            couponButton.textContent =

                'جاري التحقق...';



            try {

                const response =

                    await fetch(

                        '{{ route('checkout.coupon.validate') }}',

                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':

                                    'application/json',

                                'Accept':

                                    'application/json',

                                'X-CSRF-TOKEN':

                                    document

                                        .querySelector(

                                            'meta[name="csrf-token"]'

                                        )

                                        .getAttribute(

                                            'content'

                                        ),

                                'X-Requested-With':

                                    'XMLHttpRequest',

                            },

                            body: JSON.stringify({

                                coupon_code: code,

                            }),

                        }

                    );



                const data =

                    await response.json();



                if (! response.ok) {

                    let message =

                        'تعذر التحقق من الكوبون.';



                    if (data.message) {

                        message =

                            data.message;

                    }



                    if (

                        data.errors &&

                        data.errors.coupon_code &&

                        data.errors.coupon_code.length

                    ) {

                        message =

                            data.errors

                                .coupon_code[0];

                    }



                    clearCoupon();

                    showCouponMessage(

                        message,

                        'error'

                    );

                    return;

                }



                if (! data.valid) {

                    clearCoupon();

                    showCouponMessage(

                        'كود الخصم غير صالح.',

                        'error'

                    );

                    return;

                }



                /* =================================================
                   APPLY PREVIEW ONLY
                ================================================== */

                const discount =

                    Number(data.discount) || 0;

                const subtotal =

                    Number(data.subtotal) ||

                    originalSubtotal;

                const shipping =

                    Number(data.shipping_fee) ||

                    originalShipping;

                const total =

                    Math.max(

                        0,

                        subtotal +

                        shipping -

                        discount

                    );



                appliedCoupon = {

                    code:

                        data.code,

                    discount:

                        discount,

                    subtotal:

                        subtotal,

                    shipping:

                        shipping,

                    total:

                        total,

                };



                subtotalElement.textContent =

                    formatPrice(subtotal);

                shippingElement.textContent =

                    formatPrice(shipping);

                couponSummaryDiscount.textContent =

                    '-' + formatPrice(discount);

                couponSummaryRow.style.display =

                    'flex';

                totalElement.textContent =

                    formatPrice(total);



                showCouponMessage(

                    'تم تطبيق الكوبون. الخصم: ' +

                    formatPrice(discount),

                    'success'

                );

            } catch (error) {

                clearCoupon();

                showCouponMessage(

                    'تعذر الاتصال بالخادم. حاول مرة أخرى.',

                    'error'

                );

            } finally {

                couponButton.disabled =

                    false;

                couponButton.textContent =

                    'تحقق';

            }

        }

    );



    /* =========================================================
       FINAL CHECKOUT
    =========================================================
       مهم:

       حتى لو المستخدم عدل JavaScript أو السعر

       بالمتصفح، السيرفر يعيد حساب كل شيء من جديد.

       بالإضافة إلى ذلك، checkout_token يمنع إنشاء

       طلب مكرر إذا أعاد المتصفح إرسال نفس الطلب.

    ========================================================= */

    checkoutForm.addEventListener(

        'submit',

        function (event) {

            /* =================================================
               STORE CLOSED
            ================================================== */

            @if (! $storeAcceptingOrders)

                event.preventDefault();

                return;

            @endif



            /* =================================================
               PREVENT DUPLICATE SUBMISSIONS
            ================================================== */

            if (checkoutSubmitting) {

                event.preventDefault();

                return;

            }



            checkoutSubmitting = true;



            /* =================================================
               DISABLE SUBMIT BUTTONS
            ================================================== */

            if (desktopSubmitButton) {

                desktopSubmitButton.disabled =

                    true;

                desktopSubmitButton.textContent =

                    'جاري إنشاء الطلب...';

            }



            if (mobileSubmitButton) {

                mobileSubmitButton.disabled =

                    true;

                mobileSubmitButton.textContent =

                    'جاري إنشاء الطلب...';

            }

        }

    );

});

</script>

@endsection