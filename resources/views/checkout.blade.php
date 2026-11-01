@extends('layouts.app')

@section('title', 'إتمام الطلب')

@section('content')
<div
    id="checkout-config"
    data-subtotal="{{ (int) $subtotal }}"
    data-shipping="{{ (int) $shippingFee }}"
    data-coupon-validate-url="{{ route('checkout.coupon.validate') }}"
></div>

<div class="checkout-page">

    {{-- HEADER --}}
    <div class="checkout-header">
        <h1>إتمام الطلب</h1>
        <p>راجع معلوماتك وأكمل الطلب حتى نجهزه إلك.</p>
    </div>

    {{-- STEPS --}}
    <div class="checkout-steps">
        <div class="checkout-step active">
            <div class="checkout-step-number">1</div>
            <span>معلومات الطلب</span>
        </div>

        <div class="checkout-step-line"></div>

        <div class="checkout-step active">
            <div class="checkout-step-number">2</div>
            <span>العنوان</span>
        </div>

        <div class="checkout-step-line"></div>

        <div class="checkout-step active">
            <div class="checkout-step-number">3</div>
            <span>التأكيد</span>
        </div>
    </div>

    {{-- STORE STATUS --}}
    @if (! $storeAcceptingOrders)
        <div class="store-alert">
            <div class="store-alert-icon">⚠️</div>

            <div class="store-alert-content">
                <strong>المتجر متوقف حالياً عن استقبال الطلبات</strong>

                <span>
                    حالياً ما نكدر نستقبل طلب جديد.
                    حاول مرة ثانية بعدين.
                </span>
            </div>
        </div>
    @else
        <div class="store-alert success">
            <div class="store-alert-icon">✓</div>

            <div class="store-alert-content">
                <strong>المتجر يستقبل الطلبات حالياً</strong>

                <span>تگدر تكمل طلبك بشكل طبيعي.</span>
            </div>
        </div>
    @endif

    {{-- GLOBAL VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="store-alert">
            <div class="store-alert-icon">⚠️</div>

            <div class="store-alert-content">
                <strong>راجع المعلومات المدخلة</strong>
                <span>{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    {{-- CHECKOUT FORM --}}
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

            {{-- MAIN --}}
            <div class="checkout-main">

                {{-- COUPON --}}
                <div class="checkout-card">
                    <div class="card-title">
                        <div class="title-icon">🎟️</div>

                        <div>
                            <h2>كود الخصم</h2>
                            <p>إذا عندك كوبون خصم دخله هنا</p>
                        </div>
                    </div>

                    <div class="coupon-checkout-box">
                        <label for="coupon_code">كود الخصم</label>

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

                {{-- CUSTOMER INFORMATION --}}
                <div class="checkout-card">
                    <div class="card-title">
                        <div class="title-icon">👤</div>

                        <div>
                            <h2>معلومات العميل</h2>
                            <p>المعلومات اللي راح نستخدمها للطلب والتواصل</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        {{-- Full Name --}}
                        <div class="form-group">
                            <label class="form-label" for="full_name">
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
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="form-group">
                            <label class="form-label" for="phone">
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
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group full">
                            <label class="form-label" for="email_display">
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

                {{-- ADDRESS --}}
                <div class="checkout-card">
                    <div class="card-title">
                        <div class="title-icon">📍</div>

                        <div>
                            <h2>عنوان التوصيل</h2>
                            <p>اكتب العنوان بشكل واضح حتى يوصل الطلب بدون مشاكل</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        {{-- Province --}}
                        <div class="form-group">
                            <label class="form-label" for="province">
                                المحافظة
                                <span class="required">*</span>
                            </label>

                            <select
                                class="form-select @error('province') is-invalid @enderror"
                                id="province"
                                name="province"
                                required
                            >
                                <option value="">اختر المحافظة</option>

                                <option value="basra" @selected(old('province') === 'basra')>
                                    البصرة
                                </option>

                                <option value="baghdad" @selected(old('province') === 'baghdad')>
                                    بغداد
                                </option>

                                <option value="najaf" @selected(old('province') === 'najaf')>
                                    النجف
                                </option>

                                <option value="karbala" @selected(old('province') === 'karbala')>
                                    كربلاء
                                </option>

                                <option value="dhiqar" @selected(old('province') === 'dhiqar')>
                                    ذي قار
                                </option>

                                <option value="maysan" @selected(old('province') === 'maysan')>
                                    ميسان
                                </option>

                                <option value="wasit" @selected(old('province') === 'wasit')>
                                    واسط
                                </option>

                                <option value="babylon" @selected(old('province') === 'babylon')>
                                    بابل
                                </option>

                                <option value="qadisiyah" @selected(old('province') === 'qadisiyah')>
                                    القادسية
                                </option>

                                <option value="muthanna" @selected(old('province') === 'muthanna')>
                                    المثنى
                                </option>

                                <option value="anbar" @selected(old('province') === 'anbar')>
                                    الأنبار
                                </option>

                                <option value="diyala" @selected(old('province') === 'diyala')>
                                    ديالى
                                </option>

                                <option value="salahuddin" @selected(old('province') === 'salahuddin')>
                                    صلاح الدين
                                </option>

                                <option value="kirkuk" @selected(old('province') === 'kirkuk')>
                                    كركوك
                                </option>

                                <option value="nineveh" @selected(old('province') === 'nineveh')>
                                    نينوى
                                </option>

                                <option value="erbil" @selected(old('province') === 'erbil')>
                                    أربيل
                                </option>

                                <option value="sulaymaniyah" @selected(old('province') === 'sulaymaniyah')>
                                    السليمانية
                                </option>

                                <option value="duhok" @selected(old('province') === 'duhok')>
                                    دهوك
                                </option>

                                <option value="halabja" @selected(old('province') === 'halabja')>
                                    حلبجة
                                </option>
                            </select>

                            @error('province')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- City --}}
                        <div class="form-group">
                            <label class="form-label" for="city">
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
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Address --}}
                        <div class="form-group full">
                            <label class="form-label" for="address">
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
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="form-group full">
                            <label class="form-label" for="notes">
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
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- PAYMENT --}}
                <div class="checkout-card">
                    <div class="card-title">
                        <div class="title-icon">💵</div>

                        <div>
                            <h2>طريقة الدفع</h2>
                            <p>اختر طريقة الدفع المتاحة حالياً</p>
                        </div>
                    </div>

                    <div class="payment-option">
                        <input
                            type="radio"
                            id="cash_on_delivery"
                            name="payment_method"
                            value="cash_on_delivery"
                            @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')
                            required
                        >

                        <label
                            class="payment-label"
                            for="cash_on_delivery"
                        >
                            <div class="payment-icon">💵</div>

                            <div class="payment-info">
                                <strong>الدفع عند الاستلام</strong>
                                <span>تدفع المبلغ عند استلام الطلب</span>
                            </div>
                        </label>
                    </div>

                    @error('payment_method')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TERMS --}}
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
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- MOBILE SUBMIT --}}
                <div class="mobile-submit">
                    <button
                        type="submit"
                        class="checkout-submit"
                        id="mobile-submit-button"
                        @disabled(! $storeAcceptingOrders)
                    >
                        تأكيد وإتمام الطلب
                    </button>

                    <a href="{{ route('cart.index') }}" class="back-to-cart">
                        العودة إلى السلة
                    </a>

                    <div class="secure-note">
                        🔒 بيانات الطلب محمية وتتم معالجتها بشكل آمن
                    </div>
                </div>

            </div>

            {{-- SIDEBAR --}}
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

                                $lineTotal = $unitPrice * (int) $item->quantity;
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
                        <span>المجموع الفرعي</span>

                        <strong id="checkout-subtotal">
                            {{ number_format($subtotal) }}
                            د.ع
                        </strong>
                    </div>

                    {{-- Shipping --}}
                    <div class="summary-row">
                        <span>أجور التوصيل</span>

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
                        <span>الخصم</span>

                        <strong id="coupon-summary-discount">
                            0 د.ع
                        </strong>
                    </div>

                    {{-- Total --}}
                    <div class="summary-total">
                        <span>الإجمالي</span>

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

                        <a href="{{ route('cart.index') }}" class="back-to-cart">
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

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

<script src="{{ asset('js/checkout.js') }}" defer></script>
@endsection