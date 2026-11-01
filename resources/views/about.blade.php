@extends('layouts.app')

@section('title', 'عن ' . $store->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')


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

