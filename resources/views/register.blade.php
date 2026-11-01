@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush
<div class="register-page">

    <div class="register-wrapper">

        {{-- الجانب التعريفي --}}
        <div class="register-intro">

            <div class="intro-content">

                <div class="intro-logo">
                    <span>🛍️</span>
                    <strong>متجرنا</strong>
                </div>

                <div class="intro-badge">
                    ✨ انضم إلينا
                </div>

                <h1>
                    اصنع حسابك
                    <span>🚀</span>
                </h1>

                <p>
                    أنشئ حسابك الآن واستمتع بتجربة تسوق
                    أسهل، واحفظ منتجاتك المفضلة وتابع
                    طلباتك من مكان واحد
                </p>

                <div class="intro-features">

                    <div class="intro-feature">
                        <div class="feature-icon">
                            ❤️
                        </div>

                        <div>
                            <strong>قائمة المفضلة</strong>
                            <span>احفظ المنتجات التي تعجبك</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">
                            📦
                        </div>

                        <div>
                            <strong>تتبع طلباتك</strong>
                            <span>تابع حالة طلباتك بسهولة</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">
                            🔔
                        </div>

                        <div>
                            <strong>ابقَ على اطلاع</strong>
                            <span>استلم آخر التحديثات والإشعارات</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- بطاقة التسجيل --}}
        <div class="register-card">

            <div class="register-header">

                <div class="mobile-logo">
                    🛍️
                </div>

                <h2>
                    إنشاء حساب جديد
                </h2>

                <p>
                    أنشئ حسابك حتى تبدأ تجربة التسوق
                </p>

            </div>


            {{-- أخطاء Laravel العامة --}}
            @if ($errors->any())

                <div
                    class="server-message"
                    role="alert"
                    aria-live="polite"
                >

                    <strong>
                        تأكد من البيانات المدخلة
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>

                </div>

            @endif


            {{-- نموذج التسجيل --}}
            <form
                id="registerForm"
                method="POST"
                action="{{ route('register.store') }}"
                novalidate
            >

                @csrf


                {{-- الاسم --}}
                <div class="form-group">

                    <label for="name">
                        الاسم الكامل
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            👤
                        </span>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="أدخل اسمك الكامل"
                            autocomplete="name"
                            maxlength="100"
                            required
                        >

                    </div>

                    <small
                        class="error-message"
                        id="nameError"
                    >
                        @error('name')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- البريد --}}
                <div class="form-group">

                    <label for="email">
                        البريد الإلكتروني
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            ✉️
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >

                    </div>

                    <small
                        class="error-message"
                        id="emailError"
                    >
                        @error('email')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- رقم الهاتف --}}
                <div class="form-group">

                    <label for="phone">
                        رقم الهاتف
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            📱
                        </span>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="07xxxxxxxxx"
                            autocomplete="tel"
                            inputmode="tel"
                            maxlength="14"
                            required
                        >

                    </div>

                    <small
                        class="error-message"
                        id="phoneError"
                    >
                        @error('phone')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- كلمة المرور --}}
                <div class="form-group">

                    <label for="password">
                        كلمة المرور
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="اختر كلمة مرور قوية"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="إظهار كلمة المرور"
                            aria-pressed="false"
                        >
                            👁️
                        </button>

                    </div>


                    {{-- قوة كلمة المرور --}}
                    <div
                        class="password-strength"
                        id="passwordStrength"
                        aria-live="polite"
                    >

                        <div class="strength-bar">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <span
                            class="strength-text"
                            id="strengthText"
                        ></span>

                    </div>


                    <small
                        class="error-message"
                        id="passwordError"
                    >
                        @error('password')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- تأكيد كلمة المرور --}}
                <div class="form-group">

                    <label for="password_confirmation">
                        تأكيد كلمة المرور
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔐
                        </span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="أعد كتابة كلمة المرور"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="confirmPasswordToggle"
                            aria-label="إظهار تأكيد كلمة المرور"
                            aria-pressed="false"
                        >
                            👁️
                        </button>

                    </div>

                    <small
                        class="error-message"
                        id="confirmPasswordError"
                    >
                        @error('password_confirmation')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- الشروط --}}
                <div class="terms-row">

                    <label class="terms-label">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            value="1"
                            {{ old('terms') ? 'checked' : '' }}
                        >

                        <span class="custom-checkbox"></span>

                       <span>

                            أوافق على

                            <a href="{{ route('terms') }}">
                                الشروط والأحكام
                            </a>

                            و

                            <a href="{{ route('privacy') }}">
                                سياسة الخصوصية
                            </a>

                        </span>

                    </label>

                    <small
                        class="error-message"
                        id="termsError"
                    >
                        @error('terms')
                            {{ $message }}
                        @enderror
                    </small>

                </div>


                {{-- زر التسجيل --}}
                <button
                    type="submit"
                    class="register-button"
                    id="registerButton"
                >

                    <span class="button-text">
                        إنشاء الحساب
                    </span>

                    <span
                        class="button-loader"
                        aria-hidden="true"
                    ></span>

                </button>


                {{-- رسالة النموذج --}}
                <div
                    class="form-message"
                    id="formMessage"
                    role="alert"
                    aria-live="polite"
                ></div>

            </form>


            {{-- فاصل Google --}}
            <div class="google-divider">
                <span>أو</span>
            </div>


            {{-- إنشاء حساب عبر Google --}}
            <a
                href="{{ route('google.redirect') }}"
                class="google-button"
            >

                <span
                    class="google-icon"
                    aria-hidden="true"
                >

                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >

                        <path
                            fill="#4285F4"
                            d="M21.35 12.23c0-.71-.06-1.4-.18-2.05H12v3.88h5.24a4.48 4.48 0 0 1-1.94 2.94v2.45h3.14c1.84-1.69 2.91-4.18 2.91-7.22z"
                        />

                        <path
                            fill="#34A853"
                            d="M12 21.5c2.63 0 4.84-.87 6.45-2.35l-3.14-2.45c-.87.58-1.98.92-3.31.92-2.54 0-4.69-1.72-5.46-4.03H3.29v2.53A9.74 9.74 0 0 0 12 21.5z"
                        />

                        <path
                            fill="#FBBC05"
                            d="M6.54 13.59A5.85 5.85 0 0 1 6.23 12c0-.55.1-1.09.31-1.59V7.88H3.29A9.74 9.74 0 0 0 2.25 12c0 1.57.38 3.05 1.04 4.12l3.25-2.53z"
                        />

                        <path
                            fill="#EA4335"
                            d="M12 6.38c1.43 0 2.71.49 3.72 1.46l2.79-2.79C16.83 3.39 14.63 2.5 12 2.5a9.74 9.74 0 0 0-8.71 5.38l3.25 2.53 3.25 2.53C7.31 8.1 9.46 6.38 12 6.38z"
                        />

                    </svg>

                </span>

                <span>
                    إنشاء حساب باستخدام Google
                </span>

            </a>


            {{-- تسجيل الدخول --}}
            <div class="login-link">

                <span>
                    عندك حساب بالفعل؟
                </span>

                <a href="{{ route('login') }}">
                    تسجيل الدخول
                </a>

            </div>

        </div>

    </div>

</div>





@push('scripts')
    <script src="{{ asset('js/register.js') }}" defer></script>
@endpush

@endsection