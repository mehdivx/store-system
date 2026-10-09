@extends('admin.layout')

@section('title', 'حسابي')
@section('page-title', 'حسابي')
@section('page-description', 'إدارة معلومات حسابك وكلمة المرور')

@section('styles')
<style>
    .account-page {
        max-width: 1000px;
        margin: 0 auto;
    }

    .account-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .account-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 16px;
        padding: 24px;
    }

    .account-card.full {
        grid-column: 1 / -1;
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .card-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f3f3f3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .card-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #171717;
    }

    .card-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #777;
    }

    .account-summary {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #171717;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .summary-info h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .summary-info p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #888;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #333;
    }

    .form-input {
        width: 100%;
        height: 44px;
        padding: 0 13px;
        border: 1px solid #ddd;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #222;
        font-family: inherit;
        font-size: 13px;
        transition: .2s;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #171717;
        box-shadow: 0 0 0 3px rgba(23, 23, 23, .06);
    }

    .form-input[readonly] {
        background: #f7f7f7;
        color: #777;
        cursor: not-allowed;
    }

    .form-hint {
        margin-top: 7px;
        font-size: 11px;
        color: #888;
    }

    .form-error {
        margin-top: 7px;
        font-size: 11px;
        color: #c62828;
    }

    /* حقل كلمة المرور مع زر العين */
    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-input {
        padding-left: 44px;
    }

    .password-toggle {
        position: absolute;
        left: 0;
        top: 0;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: transparent;
        color: #777;
        cursor: pointer;
        padding: 0;
        font-family: inherit;
    }

    .password-toggle:hover {
        color: #171717;
    }

    .password-toggle:focus-visible {
        outline: 2px solid #171717;
        outline-offset: -4px;
        border-radius: 8px;
    }

    .password-toggle svg {
        width: 18px;
        height: 18px;
        pointer-events: none;
    }

    .card-footer {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-end;
    }

    .save-btn {
        height: 40px;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: #171717;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .save-btn:hover {
        opacity: .9;
    }

    .forgot-link {
        display: inline-block;
        margin-top: 12px;
        font-size: 11px;
        color: #555;
        text-decoration: none;
    }

    .forgot-link:hover {
        color: #171717;
        text-decoration: underline;
    }

    .logout-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .logout-info {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .logout-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fff1f1;
        color: #d33;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .logout-info h3 {
        margin: 0;
        font-size: 14px;
        color: #222;
    }

    .logout-info p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #888;
    }

    .logout-btn {
        height: 40px;
        padding: 0 18px;
        border: 1px solid #e2caca;
        border-radius: 9px;
        background: #fff;
        color: #c62828;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        flex-shrink: 0;
    }

    .logout-btn:hover {
        background: #fff5f5;
    }

    .alert {
        margin-bottom: 20px;
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
    }

    .alert-success {
        background: #eef8f0;
        color: #247a35;
        border: 1px solid #d4ead8;
    }

    .alert-error {
        background: #fff1f1;
        color: #c62828;
        border: 1px solid #f0d0d0;
    }

    @media (max-width: 800px) {
        .account-grid {
            grid-template-columns: 1fr;
        }

        .account-card.full {
            grid-column: auto;
        }
    }

    @media (max-width: 600px) {
        .account-card {
            padding: 18px;
            border-radius: 13px;
        }

        .logout-card {
            align-items: flex-start;
            flex-direction: column;
        }

        .logout-btn {
            width: 100%;
        }

        .card-footer {
            justify-content: stretch;
        }

        .save-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="account-page">

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="account-grid">

        {{-- معلومات الحساب --}}
        <div class="account-card">

            <div class="card-header">
                <div class="card-icon">👤</div>

                <div>
                    <h2>معلومات الحساب</h2>
                    <p>إدارة معلومات حساب صاحب المتجر</p>
                </div>
            </div>

            <div class="account-summary">

                <div class="avatar">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>

                <div class="summary-info">

                    <h3>
                        {{ $user->name }}
                    </h3>

                    <p>
                        {{ $user->email }}
                    </p>

                </div>

            </div>

            <form
                method="POST"
                action="{{ route('admin.account.update') }}"
            >

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label
                        class="form-label"
                        for="name"
                    >
                        الاسم
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        value="{{ old('name', $user->name) }}"
                        minlength="3"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >

                    @error('name')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="email"
                    >
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        value="{{ old('email', $user->email) }}"
                        maxlength="255"
                        autocomplete="email"
                        @if ($user->google_id)
                            readonly
                        @endif
                        required
                    >

                    @if ($user->google_id)
                        <div class="form-hint">
                            هذا البريد مرتبط بحساب Google ولا يمكن تغييره من هنا.
                        </div>
                    @endif

                    @error('email')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="card-footer">

                    <button
                        type="submit"
                        class="save-btn"
                    >
                        حفظ التغييرات
                    </button>

                </div>

            </form>

        </div>


        {{-- تغيير كلمة المرور --}}
        <div class="account-card">

            <div class="card-header">

                <div class="card-icon">
                    🔒
                </div>

                <div>
                    <h2>تغيير كلمة المرور</h2>
                    <p>تحديث كلمة المرور الخاصة بالحساب</p>
                </div>

            </div>


            <form
                method="POST"
                action="{{ route('admin.account.password.update') }}"
            >

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label
                        class="form-label"
                        for="currentPassword"
                    >
                        كلمة المرور الحالية
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="currentPassword"
                            name="current_password"
                            class="form-input"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="currentPassword"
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

                    @error('current_password')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="newPassword"
                    >
                        كلمة المرور الجديدة
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="newPassword"
                            name="new_password"
                            class="form-input"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="newPassword"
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

                    <div class="form-hint">
                        12 حرفاً على الأقل، وتحتوي على حرف كبير وصغير ورقم ورمز.
                    </div>

                    @error('new_password')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label
                        class="form-label"
                        for="confirmPassword"
                    >
                        تأكيد كلمة المرور الجديدة
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="confirmPassword"
                            name="new_password_confirmation"
                            class="form-input"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="confirmPassword"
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

                    @error('new_password_confirmation')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="card-footer">

                    <button
                        type="submit"
                        class="save-btn"
                    >
                        تحديث كلمة المرور
                    </button>

                </div>

            </form>

            <a
                href="{{ route('password.request') }}"
                class="forgot-link"
            >
                نسيت كلمة المرور؟
            </a>

        </div>


        {{-- تسجيل الخروج --}}
        <div class="account-card full">

            <div class="logout-card">

                <div class="logout-info">

                    <div class="logout-icon">
                        ↪
                    </div>

                    <div>

                        <h3>
                            تسجيل الخروج
                        </h3>

                        <p>
                            تسجيل الخروج من لوحة تحكم المتجر على هذا الجهاز
                        </p>

                    </div>

                </div>


                <form
                    method="POST"
                    action="{{ route('admin.account.logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-btn"
                    >
                        تسجيل الخروج
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {

            button.addEventListener('click', function () {

                const inputId = button.getAttribute('data-password-toggle');
                const input = document.getElementById(inputId);

                if (!input) {
                    return;
                }

                const isPassword = input.type === 'password';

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