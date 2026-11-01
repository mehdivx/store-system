@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush
<div class="login-page">

    <div class="login-wrapper">

        {{-- الجانب التعريفي --}}
        <div class="login-intro">

            <div class="intro-content">

                <div class="intro-logo">
                    <span>🛍️</span>
                    <strong>متجرنا</strong>
                </div>

                <h1>
                    أهلاً بعودتك
                    <span>👋</span>
                </h1>

                <p>
                    سجل دخولك حتى تقدر تتابع طلباتك
                    وتحفظ منتجاتك المفضلة وتستمتع بتجربة
                    تسوق أسهل وأسرع
                </p>

                <div class="intro-features">

                    <div class="intro-feature">
                        <div class="feature-icon">📦</div>
                        <div>
                            <strong>تابع طلباتك</strong>
                            <span>اعرف حالة طلبك بكل سهولة</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">❤️</div>
                        <div>
                            <strong>احفظ المفضلة</strong>
                            <span>خلي منتجاتك المفضلة محفوظة بحسابك</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">⚡</div>
                        <div>
                            <strong>تجربة أسرع</strong>
                            <span>بياناتك محفوظة حتى ما تعيد كتابتها</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- نموذج تسجيل الدخول --}}
        <div class="login-card">

            <div class="login-header">

                <div class="mobile-logo">
                    🛍️
                </div>

                <h2>تسجيل الدخول</h2>

                <p>
                    سجل دخولك للوصول إلى حسابك
                </p>

            </div>

            @if ($errors->any())
                <div
                    class="form-message error"
                    role="alert"
                >
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                id="loginForm"
                method="POST"
                action="{{ route('login.store') }}"
            >

                @csrf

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
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <small class="error-message">
                            {{ $message }}
                        </small>
                    @else
                        <small class="error-message"></small>
                    @enderror

                </div>

                {{-- كلمة المرور --}}
                <div class="form-group">

                    <div class="password-label-row">

                        <label for="password">
                            كلمة المرور
                        </label>

                        <a href="{{ route('password.request') }}">
                            نسيت كلمة المرور؟
                        </a>

                    </div>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="أدخل كلمة المرور"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="إظهار كلمة المرور"
                        >
                            👁️
                        </button>

                    </div>

                    @error('password')
                        <small class="error-message">
                            {{ $message }}
                        </small>
                    @else
                        <small class="error-message"></small>
                    @enderror

                </div>

                {{-- تذكرني --}}
                <div class="remember-row">

                    <label class="remember-label">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span class="custom-checkbox"></span>

                        <span>
                            تذكرني
                        </span>

                    </label>

                </div>

                {{-- زر الدخول --}}
                <button
                    type="submit"
                    class="login-button"
                    id="loginButton"
                >

                    <span class="button-text">
                        تسجيل الدخول
                    </span>

                    <span class="button-loader"></span>

                </button>

            </form>

            {{-- تسجيل الدخول عبر Google --}}
            <div class="google-divider">
                <span>أو</span>
            </div>

            <a
                href="{{ route('google.redirect') }}"
                class="google-button"
            >

                <svg
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path
                        fill="#4285F4"
                        d="M21.35 12.27c0-.79-.07-1.55-.22-2.27H12v4.3h5.24a4.48 4.48 0 0 1-1.94 2.94v2.45h3.14c1.84-1.69 2.91-4.18 2.91-7.42Z"
                    />
                    <path
                        fill="#34A853"
                        d="M12 21.75c2.63 0 4.84-.87 6.45-2.36l-3.14-2.45c-.87.58-1.98.93-3.31.93-2.54 0-4.69-1.72-5.46-4.03H3.29v2.53A9.74 9.74 0 0 0 12 21.75Z"
                    />
                    <path
                        fill="#FBBC05"
                        d="M6.54 13.84A5.85 5.85 0 0 1 6.24 12c0-.64.11-1.26.3-1.84V7.63H3.29A9.75 9.75 0 0 0 2.25 12c0 1.57.38 3.06 1.04 4.37l3.25-2.53Z"
                    />
                    <path
                        fill="#EA4335"
                        d="M12 6.13c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.84 3.2 14.63 2.25 12 2.25a9.74 9.74 0 0 0-8.71 5.38l3.25 2.53C7.31 7.85 9.46 6.13 12 6.13Z"
                    />
                </svg>

                <span>
                    تسجيل الدخول عبر Google
                </span>

            </a>

            {{-- التسجيل --}}
            <div class="register-link">

                <span>
                    ما عندك حساب؟
                </span>

                <a href="{{ route('register') }}">
                    إنشاء حساب جديد
                </a>

            </div>

        </div>

    </div>

</div>

@push('scripts')
    <script src="{{ asset('js/login.js') }}" defer></script>
@endpush

@endsection