@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@section('content')

<div class="reset-page">

    <div class="reset-card">

        <div class="reset-icon">
            🔐
        </div>

        <h1>تغيير كلمة المرور</h1>

        <p class="reset-description">
            أدخل كلمة المرور الجديدة لحسابك.
        </p>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('password.update') }}"
        >
            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $token }}"
            >

            <input
                type="hidden"
                name="email"
                value="{{ request('email') }}"
            >

            {{-- كلمة المرور الجديدة --}}
            <div class="form-group">

                <label for="password">
                    كلمة المرور الجديدة
                </label>

                <div class="password-wrapper">

                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        required
                        autofocus
                        placeholder="أدخل كلمة المرور الجديدة"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle="password"
                        aria-label="إظهار كلمة المرور"
                        aria-pressed="false"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>

                </div>

            </div>


            {{-- تأكيد كلمة المرور --}}
            <div class="form-group">

                <label for="password_confirmation">
                    تأكيد كلمة المرور
                </label>

                <div class="password-wrapper">

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        placeholder="أعد كتابة كلمة المرور"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle="password_confirmation"
                        aria-label="إظهار كلمة المرور"
                        aria-pressed="false"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>

                </div>

            </div>


            <button type="submit">
                تغيير كلمة المرور
            </button>

        </form>

        <a
            href="{{ route('login') }}"
            class="back-link"
        >
            العودة لتسجيل الدخول
        </a>

    </div>

</div>


<style>

.reset-page {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.reset-card {
    width: 100%;
    max-width: 460px;
    background: #ffffff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
}

.reset-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    border-radius: 50%;
    font-size: 28px;
}

.reset-card h1 {
    margin: 0;
    text-align: center;
    font-size: 28px;
}

.reset-description {
    margin: 10px 0 30px;
    text-align: center;
    color: #777;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}


/* =========================
   حقل كلمة المرور
========================= */

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 50px 13px 14px;
    border: 1px solid #ddd;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    transition: 0.2s;
}

.password-wrapper input:focus {
    border-color: #222;
}


/* =========================
   زر العين
========================= */

.password-toggle {
    position: absolute;

    right: 0;
    top: 0;

    width: 46px;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0;

    border: 0;

    background: transparent;

    color: #777;

    cursor: pointer;

    box-shadow: none;

    border-radius: 0;
}


.password-toggle:hover {
    opacity: 1;
    color: #111;
}


.password-toggle:focus-visible {
    outline: 2px solid #222;
    outline-offset: -4px;
    border-radius: 8px;
}


.password-toggle svg {
    width: 19px;
    height: 19px;
    pointer-events: none;
}


/* =========================
   الزر الرئيسي
========================= */

.reset-card form > button {
    width: 100%;
    padding: 14px;
    border: 0;
    border-radius: 10px;
    background: #111;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.reset-card form > button:hover {
    opacity: 0.9;
}


/* =========================
   رسالة الخطأ
========================= */

.alert {
    margin-bottom: 20px;
    padding: 14px 16px;
    border-radius: 10px;
}

.alert-error {
    background: #fff1f1;
    color: #b42318;
}

.alert ul {
    margin: 0;
    padding-right: 20px;
}


/* =========================
   العودة
========================= */

.back-link {
    display: block;
    margin-top: 22px;
    text-align: center;
    color: #555;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    document
        .querySelectorAll('[data-password-toggle]')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const inputId =
                    button.getAttribute(
                        'data-password-toggle'
                    );

                const input =
                    document.getElementById(inputId);

                if (!input) {
                    return;
                }

                const isPassword =
                    input.type === 'password';


                input.type = isPassword
                    ? 'text'
                    : 'password';


                button.setAttribute(
                    'aria-label',
                    isPassword
                        ? 'إخفاء كلمة المرور'
                        : 'إظهار كلمة المرور'
                );


                button.setAttribute(
                    'aria-pressed',
                    isPassword
                        ? 'true'
                        : 'false'
                );


                button.innerHTML = isPassword

                    ? `
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.1A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.2 18.2 0 0 1-3.1 3.9"/>
                            <path d="M6.1 6.1C3.5 8 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.1-.8"/>
                        </svg>
                    `

                    : `
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    `;

            });

        });

});

</script>

@endsection

<!-- Mahdfdg6di@24585 -->
<!-- erredsMvdsvd@24585 -->