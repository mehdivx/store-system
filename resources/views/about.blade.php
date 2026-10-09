@extends('layouts.app')

@section('title', 'عن ' . $store->name)

@section('content')

<style>

    /* =========================
       PAGE
    ========================= */

    .about-page {
        min-height: 100vh;
        background: #fafafa;
        color: #111827;
    }

    .about-container {
        width: min(1120px, calc(100% - 32px));
        margin: 0 auto;
    }



    /* =========================
       HERO
    ========================= */

    .about-hero {
        padding: 80px 0 70px;
        background:
            radial-gradient(
                circle at 15% 20%,
                rgba(37, 99, 235, 0.07),
                transparent 32%
            ),
            radial-gradient(
                circle at 85% 70%,
                rgba(17, 24, 39, 0.045),
                transparent 30%
            ),
            #fff;
        border-bottom: 1px solid #eef0f3;
    }

    .about-hero-inner {
        max-width: 820px;
        margin: 0 auto;
        text-align: center;
        min-width: 0;
    }



    /* =========================
       STORE LOGO
    ========================= */

    .about-logo {
        width: 92px;
        height: 92px;
        margin: 0 auto 24px;
        border-radius: 24px;
        overflow: hidden;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .about-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .about-logo-placeholder {
        font-size: 34px;
        font-weight: 800;
        color: #374151;
    }



    /* =========================
       EYEBROW
    ========================= */

    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 13px;
        margin-bottom: 16px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
    }



    /* =========================
       HERO TITLE
    ========================= */

    .about-hero h1 {
        margin: 0;
        color: #111827;
        font-size: clamp(30px, 5vw, 46px);
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -0.6px;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .about-hero-description {
        max-width: 680px;
        margin: 18px auto 0;
        color: #6b7280;
        font-size: 15px;
        line-height: 2;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
        white-space: pre-line;
    }



    /* =========================
       CONTENT
    ========================= */

    .about-content {
        padding: 70px 0;
    }

    .about-grid {
        display: grid;
        grid-template-columns:
            minmax(0, 1.25fr)
            minmax(0, 0.75fr);
        gap: 24px;
        align-items: start;
    }

    .about-grid > * {
        min-width: 0;
        max-width: 100%;
    }



    /* =========================
       CARDS
    ========================= */

    .about-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        min-width: 0;
        max-width: 100%;
    }

    .about-card-body {
        padding: 28px;
        min-width: 0;
        max-width: 100%;
    }

    .about-card-title {
        margin: 0 0 12px;
        color: #111827;
        font-size: 18px;
        font-weight: 800;
    }

    .about-card-text {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 2;
        white-space: pre-line;
        overflow-wrap: anywhere;
        word-break: break-word;
        max-width: 100%;
        min-width: 0;
    }



    /* =========================
       CONTACT
    ========================= */

    .contact-list {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f1f3;
        min-width: 0;
    }

    .contact-item:first-child {
        padding-top: 0;
    }

    .contact-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .contact-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #f3f4f6;
        color: #374151;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
    }

    .contact-info {
        min-width: 0;
        max-width: 100%;
        flex: 1;
    }

    .contact-label {
        display: block;
        margin-bottom: 3px;
        color: #9ca3af;
        font-size: 11px;
        font-weight: 600;
    }

    .contact-value {
        color: #374151;
        font-size: 13px;
        line-height: 1.6;
        min-width: 0;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    a.contact-value {
        text-decoration: none;
        transition: color 0.2s ease;
    }

    a.contact-value:hover {
        color: #2563eb;
    }



    /* =========================
       SOCIAL MEDIA
    ========================= */

    .social-section {
        margin-top: 24px;
    }

    .social-heading {
        margin-bottom: 20px;
    }

    .social-heading .about-card-title {
        margin-bottom: 5px;
    }

    .social-description {
        margin: 0;
        color: #9ca3af;
        font-size: 12px;
        line-height: 1.7;
    }

    .social-links {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .social-link {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 64px;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #fff;
        color: #374151;
        text-decoration: none;
        transition:
            border-color 0.2s ease,
            background 0.2s ease,
            transform 0.2s ease;
    }

    .social-link:hover {
        background: #fafafa;
        border-color: #d1d5db;
        transform: translateY(-2px);
    }



    /* =========================
       SOCIAL ICON
    ========================= */

    .social-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #f8f9fa;
        border: 1px solid #eef0f2;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .social-icon img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        display: block;
    }



    /* =========================
       SOCIAL CONTENT
    ========================= */

    .social-content {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .social-platform {
        color: #374151;
        font-size: 12px;
        font-weight: 800;
    }

    .social-username {
        color: #9ca3af;
        font-size: 11px;
        line-height: 1.5;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .social-arrow {
        color: #9ca3af;
        font-size: 14px;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .social-link:hover .social-arrow {
        transform: translateX(-3px);
    }



    /* =========================
       FOOTER
    ========================= */

    .about-footer {
        padding: 0 0 60px;
        text-align: center;
        color: #9ca3af;
        font-size: 12px;
    }



    /* =========================
       TABLET
    ========================= */

    @media (max-width: 800px) {

        .about-hero {
            padding: 60px 0 55px;
        }

        .about-content {
            padding: 50px 0;
        }

        .about-grid {
            grid-template-columns: 1fr;
        }
    }



    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 520px) {

        .about-container {
            width: min(100% - 22px, 1120px);
        }

        .about-hero h1 {
            font-size: 30px;
        }

        .about-hero-description {
            font-size: 13px;
        }

        .about-card-body {
            padding: 22px;
        }

        .social-links {
            grid-template-columns: 1fr;
        }
    }

</style>



<div class="about-page">



    {{-- =========================
         HERO
    ========================= --}}

    <section class="about-hero">

        <div class="about-container">

            <div class="about-hero-inner">



                {{-- STORE LOGO --}}

                <div class="about-logo">

                    @if ($store->logo_path)

                        <img
                            src="{{ asset('storage/' . $store->logo_path) }}"
                            alt="{{ $store->name }}"
                        >

                    @else

                        <div class="about-logo-placeholder">

                            {{ mb_substr($store->name, 0, 1) }}

                        </div>

                    @endif

                </div>



                {{-- LABEL --}}

                <div class="about-eyebrow">

                    عن المتجر

                </div>



                {{-- STORE NAME --}}

                <h1>

                    {{ $store->name }}

                </h1>



                {{-- DESCRIPTION --}}

                @if ($store->description)

                    <p class="about-hero-description">

                        {{ $store->description }}

                    </p>

                @endif

            </div>

        </div>

    </section>





    {{-- =========================
         CONTENT
    ========================= --}}

    <section class="about-content">

        <div class="about-container">



            {{-- =========================
                 ABOUT + CONTACT
            ========================= --}}

            <div class="about-grid">



                {{-- ABOUT --}}

                <div class="about-card">

                    <div class="about-card-body">

                        <h2 class="about-card-title">

                            من نحن

                        </h2>

                        @if ($store->description)

                            <p class="about-card-text">

                                {{ $store->description }}

                            </p>

                        @else

                            <p class="about-card-text">

                                مرحبًا بكم في {{ $store->name }}.

                                نسعد بتقديم منتجاتنا وخدمتكم بأفضل تجربة ممكنة.

                            </p>

                        @endif

                    </div>

                </div>





                {{-- CONTACT --}}

                <div class="about-card">

                    <div class="about-card-body">

                        <h2 class="about-card-title">

                            تواصل معنا

                        </h2>



                        <div class="contact-list">



                            {{-- PHONE --}}

                            @if ($store->phone)

                                <div class="contact-item">

                                    <div class="contact-icon">

                                        ☎

                                    </div>

                                    <div class="contact-info">

                                        <span class="contact-label">

                                            الهاتف

                                        </span>

                                        <a
                                            href="tel:{{ $store->phone }}"
                                            class="contact-value"
                                        >

                                            {{ $store->phone }}

                                        </a>

                                    </div>

                                </div>

                            @endif





                            {{-- WHATSAPP --}}

                            @if ($store->whatsapp)

                                <div class="contact-item">

                                    <div class="contact-icon">

                                        WA

                                    </div>

                                    <div class="contact-info">

                                        <span class="contact-label">

                                            WhatsApp

                                        </span>

                                        <a
                                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="contact-value"
                                        >

                                            {{ $store->whatsapp }}

                                        </a>

                                    </div>

                                </div>

                            @endif





                            {{-- EMAIL --}}

                            @if ($store->email)

                                <div class="contact-item">

                                    <div class="contact-icon">

                                        @

                                    </div>

                                    <div class="contact-info">

                                        <span class="contact-label">

                                            البريد الإلكتروني

                                        </span>

                                        <a
                                            href="mailto:{{ $store->email }}"
                                            class="contact-value"
                                        >

                                            {{ $store->email }}

                                        </a>

                                    </div>

                                </div>

                            @endif





                            {{-- ADDRESS --}}

                            @if ($store->address)

                                <div class="contact-item">

                                    <div class="contact-icon">

                                        ●

                                    </div>

                                    <div class="contact-info">

                                        <span class="contact-label">

                                            العنوان

                                        </span>

                                        <span class="contact-value">

                                            {{ $store->address }}

                                        </span>

                                    </div>

                                </div>

                            @endif



                        </div>

                    </div>

                </div>

            </div>





            {{-- =========================
                 SOCIAL MEDIA
                 ORDER:
                 WHATSAPP
                 TELEGRAM
                 INSTAGRAM
                 FACEBOOK
                 X
                 TIKTOK
            ========================= --}}

            @if (
                $store->whatsapp ||
                $store->telegram_url ||
                $store->instagram_url ||
                $store->facebook_url ||
                $store->x_url ||
                $store->tiktok_url
            )

                <div class="about-card social-section">

                    <div class="about-card-body">



                        <div class="social-heading">

                            <h2 class="about-card-title">

                                حساباتنا

                            </h2>

                            <p class="social-description">

                                تابعنا وتواصل معنا عبر حساباتنا الرسمية

                            </p>

                        </div>



                        <div class="social-links">



                            {{-- =========================
                                 1. WHATSAPP
                            ========================= --}}

                            @if ($store->whatsapp)

                                <a
                                    href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/whatsapp"
                                            alt="WhatsApp"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            WhatsApp

                                        </span>

                                        <span
                                            class="social-username"
                                            dir="ltr"
                                        >

                                            {{ $store->whatsapp }}

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif





                            {{-- =========================
                                 2. TELEGRAM
                            ========================= --}}

                            @if ($store->telegram_url)

                                @php

                                    $telegramPath = trim(
                                        parse_url(
                                            $store->telegram_url,
                                            PHP_URL_PATH
                                        ) ?? '',
                                        '/'
                                    );

                                    $telegramUsername =
                                        str_starts_with(
                                            $telegramPath,
                                            '@'
                                        )
                                        ? $telegramPath
                                        : '@' . $telegramPath;

                                @endphp



                                <a
                                    href="{{ $store->telegram_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/telegram"
                                            alt="Telegram"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            Telegram

                                        </span>

                                        <span
                                            class="social-username"
                                            dir="ltr"
                                        >

                                            {{ $telegramUsername }}

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif





                            {{-- =========================
                                 3. INSTAGRAM
                            ========================= --}}

                            @if ($store->instagram_url)

                                @php

                                    $instagramPath = trim(
                                        parse_url(
                                            $store->instagram_url,
                                            PHP_URL_PATH
                                        ) ?? '',
                                        '/'
                                    );

                                    $instagramUsername =
                                        str_starts_with(
                                            $instagramPath,
                                            '@'
                                        )
                                        ? $instagramPath
                                        : '@' . $instagramPath;

                                @endphp



                                <a
                                    href="{{ $store->instagram_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/instagram"
                                            alt="Instagram"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            Instagram

                                        </span>

                                        <span
                                            class="social-username"
                                            dir="ltr"
                                        >

                                            {{ $instagramUsername }}

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif





                            {{-- =========================
                                 4. FACEBOOK
                            ========================= --}}

                            @if ($store->facebook_url)

                                <a
                                    href="{{ $store->facebook_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/facebook"
                                            alt="Facebook"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            Facebook

                                        </span>

                                        <span class="social-username">

                                            صفحتنا الرسمية

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif





                            {{-- =========================
                                 5. X / TWITTER
                            ========================= --}}

                            @if ($store->x_url)

                                @php

                                    $xPath = trim(
                                        parse_url(
                                            $store->x_url,
                                            PHP_URL_PATH
                                        ) ?? '',
                                        '/'
                                    );

                                    $xUsername =
                                        str_starts_with(
                                            $xPath,
                                            '@'
                                        )
                                        ? $xPath
                                        : '@' . $xPath;

                                @endphp



                                <a
                                    href="{{ $store->x_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/x"
                                            alt="X"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            X

                                        </span>

                                        <span
                                            class="social-username"
                                            dir="ltr"
                                        >

                                            {{ $xUsername }}

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif





                            {{-- =========================
                                 6. TIKTOK
                            ========================= --}}

                            @if ($store->tiktok_url)

                                @php

                                    $tiktokPath = trim(
                                        parse_url(
                                            $store->tiktok_url,
                                            PHP_URL_PATH
                                        ) ?? '',
                                        '/'
                                    );

                                    $tiktokUsername =
                                        str_starts_with(
                                            $tiktokPath,
                                            '@'
                                        )
                                        ? $tiktokPath
                                        : '@' . $tiktokPath;

                                @endphp



                                <a
                                    href="{{ $store->tiktok_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="social-link"
                                >

                                    <span class="social-icon">

                                        <img
                                            src="https://cdn.simpleicons.org/tiktok"
                                            alt="TikTok"
                                        >

                                    </span>



                                    <span class="social-content">

                                        <span class="social-platform">

                                            TikTok

                                        </span>

                                        <span
                                            class="social-username"
                                            dir="ltr"
                                        >

                                            {{ $tiktokUsername }}

                                        </span>

                                    </span>



                                    <span class="social-arrow">

                                        ←

                                    </span>

                                </a>

                            @endif



                        </div>

                    </div>

                </div>

            @endif

        </div>

    </section>





    {{-- =========================
         FOOTER
    ========================= --}}

    <div class="about-footer">

        {{ $store->name }}

    </div>



</div>

@endsection