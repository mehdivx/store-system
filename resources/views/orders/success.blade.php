@extends('layouts.app')

@section('content')

<div class="order-success-page">


<div class="success-card">

    <div class="success-icon">
        <span>✓</span>
    </div>

    <div class="success-content">

        <span class="success-label">
            تم استلام الطلب
        </span>

        <h1>
            شكراً لطلبك
        </h1>

        <p class="success-description">
            تم تسجيل طلبك بنجاح.
            سيتم التواصل معك قريباً لتأكيد الطلب
            وتفاصيل التوصيل.
        </p>

        <div class="order-number">

            <span>
                رقم الطلب
            </span>

            <strong>
                #{{ $order->order_number }}
            </strong>

        </div>

        <div class="success-info">

            <div class="info-item">

                <span>
                    حالة الطلب
                </span>

                <strong class="status">
                    قيد المعالجة
                </strong>

            </div>

            <div class="info-item">

                <span>
                    إجمالي الطلب
                </span>

                <strong>
                    {{ number_format($order->total) }}
                    <small>د.ع</small>
                </strong>

            </div>

        </div>

        <div class="tracking-message">

            <div class="tracking-icon">
                <span>↗</span>
            </div>

            <div>

                <strong>
                    تقدر تتابع طلبك بسهولة
                </strong>

                <p>
                    من ملفك الشخصي تقدر تشوف تفاصيل الطلب
                    وحالته بأي وقت.
                </p>

            </div>

        </div>

        <div class="success-actions">

            <a
                href="{{ route('orders.show', $order) }}"
                class="primary-button"
            >
                <span>عرض تفاصيل الطلب</span>
                <span class="button-arrow">←</span>
            </a>

            <a
                href="{{ route('profile') }}"
                class="secondary-button"
            >
                الملف الشخصي
            </a>

        </div>

    </div>

</div>


</div>

<style>

/* =========================
   الصفحة
========================= */

.order-success-page {
    min-height: calc(100vh - 80px);
    padding: 70px 20px;
    display: flex;
    align-items: center;
    justify-content: center;

    background:
        radial-gradient(
            circle at 50% 0%,
            #eef2ff 0,
            #f8fafc 42%,
            #f8fafc 100%
        );

    direction: rtl;
}


/* =========================
   البطاقة
========================= */

.success-card {
    width: 100%;
    max-width: 520px;
    padding: 42px;

    border: 1px solid #e8edf5;
    border-radius: 24px;

    background: rgba(255, 255, 255, .96);

    box-shadow:
        0 20px 60px rgba(15, 23, 42, .07);

    text-align: center;

    animation:
        successCardIn .45s ease both;
}

@keyframes successCardIn {

    from {
        opacity: 0;
        transform:
            translateY(12px)
            scale(.98);
    }

    to {
        opacity: 1;
        transform:
            translateY(0)
            scale(1);
    }
}


/* =========================
   أيقونة النجاح
========================= */

.success-icon {
    width: 68px;
    height: 68px;

    margin: 0 auto 22px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 20px;

    background: #ecfdf5;
    color: #16a34a;

    box-shadow:
        inset 0 0 0 1px #d1fae5;
}

.success-icon span {
    width: 34px;
    height: 34px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #16a34a;
    color: white;

    font-size: 19px;
    font-weight: 800;
    line-height: 1;
}


/* =========================
   المحتوى
========================= */

.success-label {
    display: inline-block;

    margin-bottom: 9px;

    color: #16a34a;

    font-size: 11px;
    font-weight: 800;

    letter-spacing: .2px;
}

.success-content h1 {
    margin: 0;

    color: #0f172a;

    font-size: 29px;
    line-height: 1.3;
    font-weight: 850;

    letter-spacing: -.5px;
}

.success-description {
    max-width: 410px;

    margin: 13px auto 0;

    color: #64748b;

    font-size: 13px;
    line-height: 1.9;
}


/* =========================
   رقم الطلب
========================= */

.order-number {
    margin-top: 28px;
    padding: 17px 20px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 15px;

    border: 1px solid #e8edf5;
    border-radius: 14px;

    background: #f8fafc;

    text-align: right;
}

.order-number span {
    color: #64748b;

    font-size: 11px;
    font-weight: 600;
}

.order-number strong {
    color: #1e293b;

    font-size: 15px;
    font-weight: 800;

    direction: ltr;
}


/* =========================
   معلومات الطلب
========================= */

.success-info {
    display: grid;
    grid-template-columns: 1fr 1fr;

    margin-top: 10px;

    border: 1px solid #e8edf5;
    border-radius: 14px;

    overflow: hidden;

    background: white;
}

.info-item {
    padding: 16px 18px;

    display: flex;
    flex-direction: column;
    align-items: flex-start;

    gap: 6px;

    text-align: right;
}

.info-item + .info-item {
    border-right: 1px solid #e8edf5;
}

.info-item span {
    color: #94a3b8;

    font-size: 10px;
    font-weight: 600;
}

.info-item strong {
    color: #1e293b;

    font-size: 13px;
    font-weight: 800;
}

.info-item strong small {
    color: #64748b;

    font-size: 10px;
    font-weight: 700;
}

.info-item .status {
    color: #d97706;
}


/* =========================
   رسالة المتابعة
========================= */

.tracking-message {
    margin-top: 20px;
    padding: 16px;

    display: flex;
    align-items: flex-start;

    gap: 12px;

    border: 1px solid #e8edf5;
    border-radius: 14px;

    background: #fafbff;

    text-align: right;
}

.tracking-icon {
    flex: 0 0 34px;

    width: 34px;
    height: 34px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #eef2ff;
    color: #6366f1;

    font-size: 17px;
    font-weight: 700;
}

.tracking-message strong {
    display: block;

    margin-bottom: 4px;

    color: #334155;

    font-size: 11px;
    font-weight: 800;
}

.tracking-message p {
    margin: 0;

    color: #64748b;

    font-size: 11px;
    line-height: 1.8;
}


/* =========================
   الأزرار
========================= */

.success-actions {
    display: flex;
    flex-direction: column;

    gap: 10px;

    margin-top: 25px;
}

.success-actions a {
    width: 100%;
    min-height: 45px;

    padding: 0 18px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    text-decoration: none;

    font-size: 12px;
    font-weight: 750;

    box-sizing: border-box;

    transition:
        transform .2s ease,
        background .2s ease,
        border-color .2s ease,
        box-shadow .2s ease;
}

.primary-button {
    gap: 10px;

    background: #4f46e5;
    color: white;

    box-shadow:
        0 7px 18px rgba(79, 70, 229, .16);
}

.primary-button:hover {
    background: #4338ca;

    transform: translateY(-1px);

    box-shadow:
        0 10px 22px rgba(79, 70, 229, .20);
}

.button-arrow {
    font-size: 15px;

    transition:
        transform .2s ease;
}

.primary-button:hover .button-arrow {
    transform:
        translateX(-3px);
}

.secondary-button {
    border: 1px solid #e2e8f0;

    background: white;
    color: #475569;
}

.secondary-button:hover {
    border-color: #cbd5e1;

    background: #f8fafc;
    color: #1e293b;

    transform: translateY(-1px);
}


/* =========================
   Mobile
========================= */

@media (max-width: 550px) {

    .order-success-page {
        min-height: calc(100vh - 70px);

        padding: 35px 14px 50px;

        align-items: flex-start;
    }

    .success-card {
        padding: 30px 20px 22px;

        border-radius: 20px;
    }

    .success-icon {
        width: 62px;
        height: 62px;

        margin-bottom: 19px;

        border-radius: 18px;
    }

    .success-icon span {
        width: 31px;
        height: 31px;

        font-size: 17px;
    }

    .success-content h1 {
        font-size: 25px;
    }

    .success-description {
        font-size: 12px;
        line-height: 1.85;
    }

    .order-number {
        padding: 15px;
        margin-top: 23px;
    }

    .info-item {
        padding: 14px 13px;
    }

    .tracking-message {
        padding: 14px;
        gap: 10px;
    }
}

</style>

@endsection
