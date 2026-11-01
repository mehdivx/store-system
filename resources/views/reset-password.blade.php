
@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reset-password.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/reset-password.js') }}" defer></script>
@endpush

@section('content')

<div class="reset-page">
    <div class="reset-card">

        <div class="reset-icon" aria-hidden="true">
            🔐
        </div>

        <h1>تغيير كلمة المرور</h1>

        <p class="reset-description">
            أدخل كلمة المرور الجديدة لحسابك.
        </p>

        @if ($errors->any())
            <div class="alert alert-error" role="alert" aria-live="polite">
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
                        aria-describedby="passwordError"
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
                        aria-describedby="passwordConfirmationError"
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

        <a href="{{ route('login') }}" class="back-link">
            العودة لتسجيل الدخول
        </a>

    </div>
</div>

@endsection
