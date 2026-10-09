<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    @php
        use App\Models\Store;

        $store = Store::query()->first();
    @endphp

    <title>الصفحة غير موجودة | {{ $store?->name ?? 'متجري' }}</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family:
                "Segoe UI",
                Tahoma,
                Arial,
                sans-serif;

            background:
                radial-gradient(
                    circle at 50% 20%,
                    rgba(0, 0, 0, 0.035),
                    transparent 38%
                ),
                #f8f9fb;

            color: #171717;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px;
        }

        .error-page {
            width: 100%;
            max-width: 680px;
            text-align: center;
        }

        /* =========================
           LOGO
        ========================= */

        .store-logo {
            width: 72px;
            height: 72px;

            margin: 0 auto 22px;

            border-radius: 20px;

            background: #fff;

            border: 1px solid #e8e8e8;

            box-shadow:
                0 12px 35px rgba(0, 0, 0, 0.06);

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
        }

        .store-logo img {
            width: 100%;
            height: 100%;

            object-fit: contain;

            padding: 10px;
        }

        .store-logo-placeholder {
            font-size: 25px;
            font-weight: 700;
            color: #222;
        }

        /* =========================
           404
        ========================= */

        .error-number {
            font-size: clamp(90px, 18vw, 170px);

            line-height: 0.9;

            font-weight: 800;

            letter-spacing: -8px;

            color: #171717;

            margin-bottom: 24px;

            user-select: none;
        }

        .error-number span {
            color: #b7b7b7;
        }

        /* =========================
           CONTENT
        ========================= */

        .error-title {
            font-size: 28px;

            font-weight: 700;

            margin-bottom: 12px;
        }

        .error-description {
            max-width: 500px;

            margin: 0 auto;

            color: #777;

            font-size: 15px;

            line-height: 1.9;
        }

        /* =========================
           ACTIONS
        ========================= */

        .error-actions {
            margin-top: 30px;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 12px;

            flex-wrap: wrap;
        }

        .error-button {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            min-width: 170px;

            height: 48px;

            padding: 0 24px;

            border-radius: 12px;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                background 0.2s ease;
        }

        .error-button-primary {
            background: #171717;

            color: #fff;

            box-shadow:
                0 8px 22px rgba(0, 0, 0, 0.12);
        }

        .error-button-primary:hover {
            background: #000;

            transform: translateY(-2px);

            box-shadow:
                0 12px 28px rgba(0, 0, 0, 0.16);
        }

        .error-button-secondary {
            background: #fff;

            color: #222;

            border: 1px solid #e4e4e4;
        }

        .error-button-secondary:hover {
            background: #f5f5f5;

            transform: translateY(-2px);
        }

        /* =========================
           STORE NAME
        ========================= */

        .store-name {
            margin-top: 42px;

            font-size: 13px;

            color: #999;
        }

        .store-name strong {
            color: #555;
            font-weight: 600;
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 600px) {

            body {
                padding: 20px;
            }

            .store-logo {
                width: 64px;
                height: 64px;

                border-radius: 17px;

                margin-bottom: 20px;
            }

            .error-number {
                font-size: 105px;

                letter-spacing: -5px;

                margin-bottom: 20px;
            }

            .error-title {
                font-size: 23px;
            }

            .error-description {
                font-size: 14px;

                line-height: 1.8;
            }

            .error-actions {
                flex-direction: column;

                width: 100%;
            }

            .error-button {
                width: 100%;

                max-width: 320px;
            }

            .store-name {
                margin-top: 32px;
            }

        }

    </style>

</head>

<body>

    <main class="error-page">

        {{-- شعار المتجر --}}
        <div class="store-logo">

            @if ($store?->logo_path)

                <img
                    src="{{ asset('storage/' . $store->logo_path) }}"
                    alt="{{ $store->name }}"
                >

            @else

                <div class="store-logo-placeholder">
                    {{ mb_substr($store?->name ?? 'م', 0, 1) }}
                </div>

            @endif

        </div>


        {{-- رقم الخطأ --}}
        <div class="error-number">
            4<span>0</span>4
        </div>


        {{-- الرسالة --}}
        <h1 class="error-title">
            الصفحة غير موجودة
        </h1>

        <p class="error-description">
            يبدو أن الصفحة التي تبحث عنها غير موجودة
            أو ربما تم نقلها أو حذفها.
            يمكنك العودة إلى الصفحة الرئيسية ومتابعة التصفح.
        </p>


        {{-- الأزرار --}}
        <div class="error-actions">

            <a
                href="{{ url('/') }}"
                class="error-button error-button-primary"
            >
                العودة للرئيسية
            </a>

            <a
                href="{{ route('products.index') }}"
                class="error-button error-button-secondary"
            >
                تصفح المنتجات
            </a>

        </div>


        {{-- اسم المتجر --}}
        <div class="store-name">

            أنت في
            <strong>
                {{ $store?->name ?? 'متجري' }}
            </strong>

        </div>

    </main>

</body>

</html>