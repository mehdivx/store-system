
@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/verification.css') }}">
@endpush

@section('content')

<div class="verification-page">

    <div class="verification-card">

        <div class="verification-icon">
            ✉️
        </div>

        <div class="verification-header">

            <span class="verification-badge">
                خطوة أخيرة
            </span>

            <h1>
                أكد بريدك الإلكتروني
            </h1>

            <p>
                أرسلنا لك رابط تأكيد إلى بريدك الإلكتروني.
                افتح الرسالة واضغط على الرابط لتفعيل حسابك.
            </p>

        </div>

        @if (session('status'))
            <div class="verification-message success">
                {{ session('status') }}
            </div>
        @endif

        @if (session('verified'))
            <div class="verification-message success">
                تم تأكيد بريدك الإلكتروني بنجاح.
            </div>
        @endif

        <div class="email-box">

            <span class="email-box-icon">
                📧
            </span>

            <div>
                <small>
                    البريد الإلكتروني
                </small>

                <strong>
                    {{ auth()->user()->email }}
                </strong>
            </div>

        </div>

        <div class="verification-actions">

            <form
                method="POST"
                action="{{ route('verification.send') }}"
            >
                @csrf

                <button
                    type="submit"
                    class="resend-button"
                >
                    إرسال رابط جديد
                </button>
            </form>

            <form
                method="POST"
                action="{{ route('logout') }}"
            >
                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    تسجيل الخروج
                </button>
            </form>

        </div>

        <div class="verification-help">

            <span>
                ما وصلتك الرسالة؟
            </span>

            <p>
                افحص مجلد البريد غير المرغوب فيه
                أو أرسل رابط تأكيد جديد.
            </p>

        </div>

    </div>

</div>

@endsection
