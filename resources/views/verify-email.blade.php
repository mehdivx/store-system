@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني')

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

<style>

* {
    box-sizing: border-box;
}

.verification-page {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;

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

.verification-card {
    width: 100%;
    max-width: 500px;
    padding: 45px;

    background: #ffffff;

    border: 1px solid #eef2f7;
    border-radius: 24px;

    box-shadow:
        0 25px 70px rgba(15, 23, 42, .10);

    text-align: center;
}

.verification-icon {
    width: 70px;
    height: 70px;

    margin: 0 auto 22px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 20px;

    background: #eef2ff;

    font-size: 30px;
}

.verification-badge {
    display: inline-flex;

    padding: 7px 12px;

    margin-bottom: 15px;

    border-radius: 30px;

    background: #eef2ff;
    color: #4f46e5;

    font-size: 11px;
    font-weight: 700;
}

.verification-header h1 {
    margin: 0 0 12px;

    color: #111827;

    font-size: 28px;
    font-weight: 800;
}

.verification-header p {
    margin: 0;

    color: #64748b;

    font-size: 13px;
    line-height: 1.9;
}

.email-box {
    margin-top: 25px;

    padding: 15px;

    display: flex;
    align-items: center;

    gap: 12px;

    text-align: right;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 13px;
}

.email-box-icon {
    width: 42px;
    height: 42px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 11px;

    font-size: 18px;
}

.email-box div {
    min-width: 0;

    display: flex;
    flex-direction: column;

    gap: 4px;
}

.email-box small {
    color: #94a3b8;

    font-size: 10px;
}

.email-box strong {
    color: #334155;

    font-size: 12px;

    word-break: break-word;
}

.verification-message {
    margin-top: 18px;

    padding: 11px 13px;

    border-radius: 10px;

    font-size: 11px;
    line-height: 1.7;
}

.verification-message.success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.verification-actions {
    margin-top: 22px;

    display: flex;
    flex-direction: column;

    gap: 10px;
}

.resend-button,
.logout-button {
    width: 100%;
    height: 47px;

    border-radius: 11px;

    font-size: 12px;
    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;
}

.resend-button {
    border: none;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #4f46e5
        );

    color: #ffffff;

    box-shadow:
        0 8px 20px rgba(79,70,229,.18);
}

.resend-button:hover {
    transform: translateY(-1px);

    box-shadow:
        0 12px 25px rgba(79,70,229,.25);
}

.logout-button {
    border: 1px solid #e2e8f0;

    background: #ffffff;

    color: #475569;
}

.logout-button:hover {
    background: #f8fafc;
}

.verification-help {
    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #eef2f7;

    color: #64748b;

    font-size: 11px;
    line-height: 1.8;
}

.verification-help span {
    color: #334155;

    font-weight: 700;
}

.verification-help p {
    margin: 3px 0 0;
}

@media (max-width: 500px) {

    .verification-page {
        min-height: calc(100vh - 65px);

        padding: 20px 10px;
    }

    .verification-card {
        padding: 30px 20px;

        border-radius: 20px;
    }

    .verification-header h1 {
        font-size: 24px;
    }

}

</style>

@endsection