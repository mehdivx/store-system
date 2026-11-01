@extends('layouts.app')

@section('title', 'نسيت كلمة المرور')

@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/forgot-password.css') }}">
@endpush
<div class="forgot-page">

    <div class="forgot-wrapper">

        {{-- الجانب التعريفي --}}

        <div class="forgot-intro">

            <div class="intro-content">

                <div class="intro-logo">
                    <span>🛍️</span>
                    <strong>متجرنا</strong>
                </div>

                <div class="intro-icon">
                    🔐
                </div>

                <h1>
                    استرجع حسابك
                </h1>

                <p>
                    لا تشيل هم إذا نسيت كلمة المرور
                    نساعدك تستعيد الوصول إلى حسابك
                    بخطوات بسيطة
                </p>

                <div class="intro-steps">

                    <div class="intro-step">

                        <div class="step-number">
                            1
                        </div>

                        <div>
                            <strong>أدخل بريدك</strong>
                            <span>اكتب البريد المرتبط بحسابك</span>
                        </div>

                    </div>

                    <div class="intro-step">

                        <div class="step-number">
                            2
                        </div>

                        <div>
                            <strong>استلم رابط الاسترجاع</strong>
                            <span>سيتم إرسال رابط إلى بريدك</span>
                        </div>

                    </div>

                    <div class="intro-step">

                        <div class="step-number">
                            3
                        </div>

                        <div>
                            <strong>غيّر كلمة المرور</strong>
                            <span>أنشئ كلمة مرور جديدة لحسابك</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- بطاقة الاسترجاع --}}

        <div class="forgot-card">

            <div class="forgot-header">

                <div class="mobile-icon">
                    🔐
                </div>

                <h2>
                    نسيت كلمة المرور؟
                </h2>

                <p>
                    أدخل بريدك الإلكتروني وسنرسل لك
                    رابطا آمنا لاستعادة حسابك
                </p>

            </div>


            @if (session('status'))

                <div class="form-message success">
                    {{ session('status') }}
                </div>

            @endif


            @if ($errors->any())

                <div class="form-message error">
                    {{ $errors->first('email') }}
                </div>

            @endif


            <form
                method="POST"
                action="{{ route('password.email') }}"
                id="forgotForm"
            >

                @csrf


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


                <button
                    type="submit"
                    class="reset-button"
                    id="resetButton"
                >

                    <span class="button-text">
                        إرسال رابط الاسترجاع
                    </span>

                    <span class="button-loader"></span>

                </button>

            </form>


            {{-- العودة لتسجيل الدخول --}}

            <a
                href="{{ route('login') }}"
                class="back-login"
            >

                <span>→</span>

                العودة إلى تسجيل الدخول

            </a>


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
    <script src="{{ asset('js/forgot-password.js') }}" defer></script>
@endpush

@endsection