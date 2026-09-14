@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')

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
                        <div class="feature-icon">❤️</div>

                        <div>
                            <strong>قائمة المفضلة</strong>
                            <span>احفظ المنتجات التي تعجبك</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">📦</div>

                        <div>
                            <strong>تتبع طلباتك</strong>
                            <span>تابع حالة طلباتك بسهولة</span>
                        </div>
                    </div>

                    <div class="intro-feature">
                        <div class="feature-icon">🔔</div>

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

                <h2>إنشاء حساب جديد</h2>

                <p>
                    أنشئ حسابك حتى تبدأ تجربة التسوق
                </p>

            </div>


            <form id="registerForm" novalidate>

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
                            placeholder="أدخل اسمك الكامل"
                            autocomplete="name"
                        >

                    </div>

                    <small
                        class="error-message"
                        id="nameError"
                    ></small>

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
                            placeholder="example@email.com"
                            autocomplete="email"
                        >

                    </div>

                    <small
                        class="error-message"
                        id="emailError"
                    ></small>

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
                            placeholder="07xxxxxxxxx"
                            autocomplete="tel"
                            inputmode="tel"
                        >

                    </div>

                    <small
                        class="error-message"
                        id="phoneError"
                    ></small>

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
                            placeholder="6 أحرف على الأقل"
                            autocomplete="new-password"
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

                    <small
                        class="error-message"
                        id="passwordError"
                    ></small>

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
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="confirmPasswordToggle"
                            aria-label="إظهار تأكيد كلمة المرور"
                        >
                            👁️
                        </button>

                    </div>

                    <small
                        class="error-message"
                        id="confirmPasswordError"
                    ></small>

                </div>


                {{-- الشروط --}}
                <div class="terms-row">

                    <label class="terms-label">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                        >

                        <span class="custom-checkbox"></span>

                        <span>
                            أوافق على
                            <a href="/terms">
                                الشروط والأحكام
                            </a>
                            و
                            <a href="/privacy">
                                سياسة الخصوصية
                            </a>
                        </span>

                    </label>

                    <small
                        class="error-message"
                        id="termsError"
                    ></small>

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

                    <span class="button-loader"></span>

                </button>


                {{-- رسالة --}}
                <div
                    class="form-message"
                    id="formMessage"
                    role="alert"
                ></div>

            </form>


            {{-- Login --}}
            <div class="login-link">

                <span>
                    عندك حساب بالفعل؟
                </span>

                <a href="/login">
                    تسجيل الدخول
                </a>

            </div>

        </div>

    </div>

</div>


<style>

* {
    box-sizing: border-box;
}


/* =========================
   الصفحة
========================= */

.register-page {
    min-height: calc(100vh - 80px);

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 45px 20px;

    background:
        radial-gradient(
            circle at top right,
            rgba(99, 102, 241, .10),
            transparent 30%
        ),
        radial-gradient(
            circle at bottom left,
            rgba(59, 130, 246, .08),
            transparent 30%
        ),
        #f8fafc;
}


.register-wrapper {
    width: 100%;
    max-width: 1080px;

    min-height: 700px;

    display: grid;
    grid-template-columns: 1fr 1fr;

    background: #ffffff;

    border-radius: 28px;

    overflow: hidden;

    border: 1px solid #eef2f7;

    box-shadow:
        0 25px 70px rgba(15, 23, 42, .10);
}


/* =========================
   الجانب التعريفي
========================= */

.register-intro {

    position: relative;

    padding: 55px;

    display: flex;
    align-items: center;

    color: white;

    overflow: hidden;

    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(255,255,255,.16),
            transparent 25%
        ),
        radial-gradient(
            circle at 10% 90%,
            rgba(255,255,255,.10),
            transparent 30%
        ),
        linear-gradient(
            145deg,
            #111827,
            #1e293b 55%,
            #312e81
        );
}


.register-intro::before {

    content: "";

    position: absolute;

    width: 270px;
    height: 270px;

    border-radius: 50%;

    border: 1px solid rgba(255,255,255,.10);

    right: -100px;
    top: -90px;
}


.register-intro::after {

    content: "";

    position: absolute;

    width: 190px;
    height: 190px;

    border-radius: 50%;

    border: 1px solid rgba(255,255,255,.08);

    left: -85px;
    bottom: -75px;
}


.intro-content {

    position: relative;

    z-index: 2;

    max-width: 430px;
}


.intro-logo {

    display: flex;
    align-items: center;

    gap: 10px;

    margin-bottom: 38px;

    font-size: 21px;
}


.intro-logo span {

    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 13px;

    background: rgba(255,255,255,.12);

    backdrop-filter: blur(10px);

    font-size: 22px;
}


.intro-logo strong {
    font-size: 22px;
}


.intro-badge {

    width: fit-content;

    padding: 7px 12px;

    margin-bottom: 17px;

    border-radius: 30px;

    background: rgba(255,255,255,.10);

    border: 1px solid rgba(255,255,255,.10);

    color: rgba(255,255,255,.85);

    font-size: 12px;
}


.register-intro h1 {

    margin: 0 0 18px;

    font-size: 40px;

    line-height: 1.3;

    font-weight: 800;
}


.register-intro h1 span {
    font-size: 30px;
}


.register-intro > .intro-content > p {

    margin: 0;

    color: rgba(255,255,255,.72);

    font-size: 15px;

    line-height: 2;
}


.intro-features {

    margin-top: 42px;

    display: flex;

    flex-direction: column;

    gap: 20px;
}


.intro-feature {

    display: flex;

    align-items: center;

    gap: 14px;
}


.feature-icon {

    width: 46px;
    height: 46px;

    flex-shrink: 0;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background: rgba(255,255,255,.10);

    border: 1px solid rgba(255,255,255,.08);

    font-size: 20px;
}


.intro-feature div:last-child {

    display: flex;

    flex-direction: column;

    gap: 3px;
}


.intro-feature strong {
    font-size: 14px;
}


.intro-feature span {

    font-size: 12px;

    color: rgba(255,255,255,.58);
}


/* =========================
   بطاقة التسجيل
========================= */

.register-card {

    padding: 48px 55px;

    display: flex;

    flex-direction: column;

    justify-content: center;
}


.register-header {
    margin-bottom: 25px;
}


.mobile-logo {

    display: none;
}


.register-header h2 {

    margin: 0 0 8px;

    color: #111827;

    font-size: 29px;

    font-weight: 800;
}


.register-header p {

    margin: 0;

    color: #64748b;

    font-size: 13px;
}


/* =========================
   Form
========================= */

.form-group {
    margin-bottom: 12px;
}


.form-group label {

    display: block;

    margin-bottom: 7px;

    color: #334155;

    font-size: 12px;

    font-weight: 700;
}


.input-wrapper {
    position: relative;
}


.input-icon {

    position: absolute;

    right: 15px;

    top: 50%;

    transform: translateY(-50%);

    font-size: 16px;

    pointer-events: none;

    opacity: .7;
}


.input-wrapper input {

    width: 100%;

    height: 47px;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    outline: none;

    padding: 0 45px 0 45px;

    background: #f8fafc;

    color: #0f172a;

    font-size: 13px;

    transition: .2s ease;
}


.input-wrapper input::placeholder {
    color: #94a3b8;
}


.input-wrapper input:focus {

    background: white;

    border-color: #6366f1;

    box-shadow:
        0 0 0 4px rgba(99,102,241,.08);
}


.input-wrapper input.input-error {

    border-color: #ef4444;

    background: #fffafa;
}


.password-toggle {

    position: absolute;

    left: 12px;

    top: 50%;

    transform: translateY(-50%);

    border: none;

    background: transparent;

    cursor: pointer;

    padding: 5px;

    opacity: .7;

    font-size: 15px;
}


.password-toggle:hover {
    opacity: 1;
}


.error-message {

    display: block;

    min-height: 14px;

    margin-top: 3px;

    color: #dc2626;

    font-size: 10px;
}


/* =========================
   الشروط
========================= */

.terms-row {

    margin: 4px 0 18px;
}


.terms-label {

    display: flex;

    align-items: flex-start;

    gap: 9px;

    color: #64748b;

    font-size: 11px;

    line-height: 1.8;

    cursor: pointer;
}


.terms-label input {

    position: absolute;

    opacity: 0;

    pointer-events: none;
}


.custom-checkbox {

    width: 18px;
    height: 18px;

    flex-shrink: 0;

    margin-top: 1px;

    border: 1px solid #cbd5e1;

    border-radius: 5px;

    background: white;

    position: relative;

    transition: .2s;
}


.terms-label input:checked + .custom-checkbox {

    background: #6366f1;

    border-color: #6366f1;
}


.terms-label input:checked + .custom-checkbox::after {

    content: "✓";

    position: absolute;

    color: white;

    font-size: 12px;

    font-weight: bold;

    left: 3px;

    top: -1px;
}


.terms-label a {

    color: #4f46e5;

    text-decoration: none;

    font-weight: 700;
}


.terms-label a:hover {
    text-decoration: underline;
}


/* =========================
   الزر
========================= */

.register-button {

    width: 100%;

    height: 50px;

    border: none;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #4f46e5
        );

    color: white;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

    position: relative;

    transition: .2s ease;

    box-shadow:
        0 8px 20px rgba(79,70,229,.20);
}


.register-button:hover {

    transform: translateY(-1px);

    box-shadow:
        0 12px 25px rgba(79,70,229,.28);
}


.register-button:active {
    transform: translateY(0);
}


.register-button.loading {

    pointer-events: none;

    opacity: .8;
}


.button-loader {

    display: none;

    width: 18px;
    height: 18px;

    border: 2px solid rgba(255,255,255,.4);

    border-top-color: white;

    border-radius: 50%;

    animation: spin .7s linear infinite;

    position: absolute;

    left: 50%;
    top: 50%;

    transform: translate(-50%, -50%);
}


.register-button.loading .button-text {
    visibility: hidden;
}


.register-button.loading .button-loader {
    display: block;
}


@keyframes spin {

    to {
        transform:
            translate(-50%, -50%)
            rotate(360deg);
    }
}


/* =========================
   الرسالة
========================= */

.form-message {

    display: none;

    margin-top: 12px;

    padding: 10px 13px;

    border-radius: 10px;

    font-size: 11px;

    line-height: 1.7;
}


.form-message.success {

    display: block;

    background: #ecfdf5;

    color: #047857;

    border: 1px solid #a7f3d0;
}


.form-message.error {

    display: block;

    background: #fef2f2;

    color: #b91c1c;

    border: 1px solid #fecaca;
}


/* =========================
   تسجيل الدخول
========================= */

.login-link {

    margin-top: 21px;

    padding-top: 19px;

    border-top: 1px solid #eef2f7;

    display: flex;

    justify-content: center;

    gap: 5px;

    color: #64748b;

    font-size: 12px;
}


.login-link a {

    color: #4f46e5;

    text-decoration: none;

    font-weight: 700;
}


.login-link a:hover {
    text-decoration: underline;
}


/* =========================
   Responsive
========================= */

@media (max-width: 850px) {

    .register-wrapper {

        max-width: 560px;

        grid-template-columns: 1fr;
    }


    .register-intro {
        display: none;
    }


    .register-card {
        padding: 45px;
    }


    .mobile-logo {

        width: 48px;
        height: 48px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 18px;

        border-radius: 14px;

        background: #eef2ff;

        font-size: 22px;
    }
}


@media (max-width: 500px) {

    .register-page {

        min-height: calc(100vh - 65px);

        padding: 15px 10px;
    }


    .register-wrapper {

        border-radius: 20px;

        min-height: auto;
    }


    .register-card {

        padding: 28px 18px;
    }


    .register-header h2 {
        font-size: 25px;
    }


    .login-link {

        flex-direction: column;

        align-items: center;
    }
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registerForm');

    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');

    const password = document.getElementById('password');
    const passwordConfirmation =
        document.getElementById('password_confirmation');

    const terms = document.getElementById('terms');

    const nameError = document.getElementById('nameError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');

    const passwordError =
        document.getElementById('passwordError');

    const confirmPasswordError =
        document.getElementById('confirmPasswordError');

    const termsError =
        document.getElementById('termsError');

    const passwordToggle =
        document.getElementById('passwordToggle');

    const confirmPasswordToggle =
        document.getElementById('confirmPasswordToggle');

    const registerButton =
        document.getElementById('registerButton');

    const formMessage =
        document.getElementById('formMessage');


    /* =========================
       إظهار كلمة المرور
    ========================= */

    passwordToggle.addEventListener('click', function () {

        if (password.type === 'password') {

            password.type = 'text';

            passwordToggle.textContent = '🙈';

        } else {

            password.type = 'password';

            passwordToggle.textContent = '👁️';
        }

    });


    /* =========================
       إظهار تأكيد كلمة المرور
    ========================= */

    confirmPasswordToggle.addEventListener(
        'click',
        function () {

            if (
                passwordConfirmation.type === 'password'
            ) {

                passwordConfirmation.type = 'text';

                confirmPasswordToggle.textContent = '🙈';

            } else {

                passwordConfirmation.type = 'password';

                confirmPasswordToggle.textContent = '👁️';
            }

        }
    );


    /* =========================
       إزالة الأخطاء أثناء الكتابة
    ========================= */

    name.addEventListener('input', function () {
        nameError.textContent = '';
        name.classList.remove('input-error');
    });


    email.addEventListener('input', function () {
        emailError.textContent = '';
        email.classList.remove('input-error');
    });


    phone.addEventListener('input', function () {
        phoneError.textContent = '';
        phone.classList.remove('input-error');
    });


    password.addEventListener('input', function () {
        passwordError.textContent = '';
        password.classList.remove('input-error');
    });


    passwordConfirmation.addEventListener(
        'input',
        function () {

            confirmPasswordError.textContent = '';

            passwordConfirmation.classList.remove(
                'input-error'
            );
        }
    );


    terms.addEventListener('change', function () {
        termsError.textContent = '';
    });


    /* =========================
       إنشاء الحساب
    ========================= */

    form.addEventListener('submit', function (event) {

        event.preventDefault();


        /* تنظيف الأخطاء */

        nameError.textContent = '';
        emailError.textContent = '';
        phoneError.textContent = '';

        passwordError.textContent = '';
        confirmPasswordError.textContent = '';
        termsError.textContent = '';

        formMessage.className = 'form-message';
        formMessage.textContent = '';


        name.classList.remove('input-error');
        email.classList.remove('input-error');
        phone.classList.remove('input-error');
        password.classList.remove('input-error');
        passwordConfirmation.classList.remove(
            'input-error'
        );


        let valid = true;


        /* الاسم */

        if (name.value.trim() === '') {

            nameError.textContent =
                'يرجى إدخال الاسم الكامل';

            name.classList.add('input-error');

            valid = false;

        } else if (name.value.trim().length < 3) {

            nameError.textContent =
                'الاسم يجب أن يكون 3 أحرف على الأقل';

            name.classList.add('input-error');

            valid = false;
        }


        /* البريد */

        if (email.value.trim() === '') {

            emailError.textContent =
                'يرجى إدخال البريد الإلكتروني';

            email.classList.add('input-error');

            valid = false;

        } else {

            const emailPattern =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (
                !emailPattern.test(
                    email.value.trim()
                )
            ) {

                emailError.textContent =
                    'يرجى إدخال بريد إلكتروني صحيح';

                email.classList.add('input-error');

                valid = false;
            }
        }


        /* الهاتف */

        if (phone.value.trim() === '') {

            phoneError.textContent =
                'يرجى إدخال رقم الهاتف';

            phone.classList.add('input-error');

            valid = false;

        } else {

            const phoneClean =
                phone.value.replace(/\s|-/g, '');

            const phonePattern =
                /^(07\d{9}|009647\d{9}|\+9647\d{9})$/;

            if (!phonePattern.test(phoneClean)) {

                phoneError.textContent =
                    'يرجى إدخال رقم عراقي صحيح';

                phone.classList.add('input-error');

                valid = false;
            }
        }


        /* كلمة المرور */

        if (password.value === '') {

            passwordError.textContent =
                'يرجى إدخال كلمة المرور';

            password.classList.add('input-error');

            valid = false;

        } else if (password.value.length < 6) {

            passwordError.textContent =
                'كلمة المرور يجب أن تكون 6 أحرف على الأقل';

            password.classList.add('input-error');

            valid = false;
        }


        /* تأكيد كلمة المرور */

        if (passwordConfirmation.value === '') {

            confirmPasswordError.textContent =
                'يرجى تأكيد كلمة المرور';

            passwordConfirmation.classList.add(
                'input-error'
            );

            valid = false;

        } else if (
            passwordConfirmation.value !== password.value
        ) {

            confirmPasswordError.textContent =
                'كلمتا المرور غير متطابقتين';

            passwordConfirmation.classList.add(
                'input-error'
            );

            valid = false;
        }


        /* الشروط */

        if (!terms.checked) {

            termsError.textContent =
                'يجب الموافقة على الشروط والأحكام';

            valid = false;
        }


        /* إذا البيانات غير صحيحة */

        if (!valid) {
            return;
        }


        /* محاكاة إنشاء الحساب */

        registerButton.classList.add('loading');


        setTimeout(function () {

            registerButton.classList.remove('loading');

            formMessage.className =
                'form-message success';

            formMessage.textContent =
                'تم التحقق من البيانات تجريبيا بنجاح ويمكننا الآن ربط الحساب بقاعدة البيانات';

        }, 1000);

    });

});

</script>

@endsection
