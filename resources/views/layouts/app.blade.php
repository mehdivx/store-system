@php

use App\Models\Store;

$store = Store::query()->first();

$favoriteCount = auth()->check()
    ? auth()->user()->favorites()->count()
    : 0;

$cartCount = auth()->check()
    ? auth()->user()->cartItems()->sum('quantity')
    : 0;

$storeName = $store?->name ?? 'متجري';

$storeInitial = mb_substr(
    $storeName,
    0,
    1
);

@endphp

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- =========================================================
     BROWSER TAB TITLE
========================================================= --}}

<title>
    @hasSection('title')
        @yield('title') — {{ $storeName }}
    @else
        {{ $storeName }}
    @endif
</title>

{{-- =========================================================
     FAVICON
========================================================= --}}

<link
    rel="icon"
    type="image/png"
    href="{{ route('favicon') }}?v={{ optional($store?->updated_at)->timestamp }}"
>

<link
    rel="apple-touch-icon"
    href="{{ route('favicon') }}?v={{ optional($store?->updated_at)->timestamp }}"
>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #111827;
    --text: #1f2937;
    --muted: #6b7280;
    --border: #e5e7eb;
    --background: #f8fafc;
    --white: #ffffff;
    --danger: #dc2626;
    --danger-background: #fef2f2;
}

body {
    font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    background: var(--background);
    color: var(--text);
    line-height: 1.6;
}

a {
    text-decoration: none;
    color: inherit;
}

button {
    font-family: inherit;
    border: none;
    cursor: pointer;
}

.container {
    width: min(1200px, calc(100% - 40px));
    margin: 0 auto;
}


/* =========================
   NAVBAR
========================= */

.navbar {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.navbar-inner {
    min-height: 76px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}


/* =========================
   LOGO
========================= */

.logo {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 23px;
    font-weight: 700;
    letter-spacing: -0.5px;
    color: var(--primary);
}

.logo-image {
    width: 38px;
    height: 38px;
    object-fit: contain;
    border-radius: 10px;
}


/* =========================
   NAVIGATION
========================= */

.nav-links {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 30px;
    flex: 1;
}

.nav-links a {
    position: relative;
    color: #4b5563;
    font-size: 15px;
    font-weight: 500;
    white-space: nowrap;
    transition: color 0.2s ease;
}

.nav-links a:hover {
    color: var(--primary);
}

.nav-links a::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: -8px;
    width: 0;
    height: 2px;
    background: var(--primary);
    transition: width 0.2s ease;
}

.nav-links a:hover::after {
    width: 100%;
}


/* =========================
   ACTIONS
========================= */

.nav-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-shrink: 0;
}

.nav-action {
    position: relative;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f3f4f6;
    color: var(--text);
    font-size: 18px;
    transition: all 0.2s ease;
}

.nav-action:hover {
    background: #e5e7eb;
    transform: translateY(-1px);
}


/* =========================
   BADGE
========================= */

.badge {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 18px;
    height: 18px;
    padding: 0 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    font-size: 10px;
    font-weight: 600;
}


/* =========================
   LOGIN
========================= */

.login-btn {
    padding: 10px 17px;
    border-radius: 9px;
    background: var(--primary);
    color: white;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    transition: 0.2s ease;
}

.login-btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}


/* =========================
   USER MENU
========================= */

.user-menu {
    position: relative;
}

.user-menu-button {
    position: relative;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f3f4f6;
    color: var(--text);
    font-size: 18px;
    transition: all 0.2s ease;
}

.user-menu-button:hover {
    background: #e5e7eb;
    transform: translateY(-1px);
}

.user-menu-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    width: 190px;
    padding: 7px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 13px;
    box-shadow: 0 15px 35px rgba(15, 23, 42, .12);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    transition:
        opacity .18s ease,
        transform .18s ease,
        visibility .18s ease;
}

.user-menu-dropdown.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-menu-dropdown a,
.user-menu-dropdown button {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 11px;
    border-radius: 9px;
    background: transparent;
    color: #374151;
    font-size: 13px;
    font-weight: 600;
    text-align: right;
    transition: .15s ease;
}

.user-menu-dropdown a:hover,
.user-menu-dropdown button:hover {
    background: #f3f4f6;
}

.user-menu-dropdown .logout-dropdown-button {
    color: var(--danger);
}

.user-menu-dropdown .logout-dropdown-button:hover {
    background: var(--danger-background);
}

.dropdown-divider {
    height: 1px;
    margin: 5px 4px;
    background: var(--border);
}

.dropdown-logout-form {
    margin: 0;
}


/* =========================
   LOGOUT
========================= */

.logout-form {
    margin: 0;
}

.logout-btn {
    padding: 10px 17px;
    border-radius: 9px;
    background: var(--danger-background);
    color: var(--danger);
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    transition: 0.2s ease;
}

.logout-btn:hover {
    background: #fee2e2;
    transform: translateY(-1px);
}


/* =========================
   MOBILE MENU
========================= */

.menu-btn {
    display: none;
    width: 42px;
    height: 42px;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f3f4f6;
    font-size: 20px;
}


/* =========================
   MAIN
========================= */

main {
    min-height: calc(100vh - 150px);
}


/* =========================================================
   FOOTER
========================================================= */

.site-footer {
    margin-top: 80px;
    background: #111827;
    color: white;
}


/* =========================
   FOOTER MAIN
========================= */

.footer-main {
    padding: 58px 0 48px;
}

.footer-grid {
    display: grid;
    grid-template-columns:
        minmax(260px, 1.4fr)
        minmax(150px, .7fr)
        minmax(190px, .9fr)
        minmax(220px, 1fr);
    gap: 42px;
}


/* =========================
   FOOTER BRAND
========================= */

.footer-brand {
    min-width: 0;
}

.footer-brand-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.footer-logo {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    border-radius: 14px;
    background: rgba(255, 255, 255, .08);
    border: 1px solid rgba(255, 255, 255, .10);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.footer-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.footer-logo-placeholder {
    color: white;
    font-size: 22px;
    font-weight: 800;
}

.footer-store-name {
    color: white;
    font-size: 19px;
    font-weight: 800;
    line-height: 1.4;
}

.footer-brand-description {
    max-width: 380px;
    margin: 0;
    color: #9ca3af;
    font-size: 13px;
    line-height: 2;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 4;
    overflow: hidden;

    overflow-wrap: break-word;
    word-break: normal;
}
.footer-description-more {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 8px;
    color: #d1d5db;
    font-size: 12px;
    font-weight: 600;
    transition: color .2s ease, transform .2s ease;
}

.footer-description-more:hover {
    color: white;
    transform: translateX(-3px);
}

/* =========================
   FOOTER TITLES
========================= */

.footer-title {
    margin: 0 0 18px;
    color: white;
    font-size: 14px;
    font-weight: 800;
}


/* =========================
   FOOTER LINKS
========================= */

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.footer-link {
    width: fit-content;
    color: #9ca3af;
    font-size: 13px;
    transition:
        color .2s ease,
        transform .2s ease;
}

.footer-link:hover {
    color: white;
    transform: translateX(-3px);
}


/* =========================
   FOOTER CONTACT
========================= */

.footer-contact {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #9ca3af;
    font-size: 13px;
    line-height: 1.8;
}

.footer-contact-icon {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    border-radius: 8px;
    background: rgba(255, 255, 255, .07);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d1d5db;
    font-size: 12px;
}

.footer-contact-text {
    min-width: 0;
    overflow-wrap: anywhere;
}

.footer-contact-link {
    transition: color .2s ease;
}

.footer-contact-link:hover {
    color: white;
}


/* =========================
   SOCIAL
========================= */

.footer-social {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.footer-social-link {
    min-height: 42px;
    padding: 8px 10px;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 10px;
    background: rgba(255, 255, 255, .035);
    color: #d1d5db;
    transition:
        background .2s ease,
        border-color .2s ease,
        transform .2s ease;
}

.footer-social-link:hover {
    background: rgba(255, 255, 255, .08);
    border-color: rgba(255, 255, 255, .15);
    color: white;
    transform: translateY(-2px);
}

.footer-social-icon {
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    border-radius: 7px;
    background: rgba(255, 255, 255, .08);
    display: flex;
    align-items: center;
    justify-content: center;
}

.footer-social-icon img {
    width: 15px;
    height: 15px;
    object-fit: contain;
    filter: grayscale(1) brightness(0) invert(1);
    opacity: .85;
}

.footer-social-name {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 11px;
    font-weight: 600;
}


/* =========================
   FOOTER BOTTOM
========================= */

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, .08);
    padding: 20px 0;
}

.footer-bottom-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.footer-copyright {
    color: #6b7280;
    font-size: 11px;
}

.footer-legal {
    display: flex;
    align-items: center;
    gap: 18px;
}

.footer-legal a {
    color: #9ca3af;
    font-size: 11px;
    transition: color .2s ease;
}

.footer-legal a:hover {
    color: white;
}


/* =========================
   TABLET
========================= */

@media (max-width: 1000px) {

    .footer-grid {
        grid-template-columns:
            1.3fr
            1fr
            1fr;

        gap: 35px;
    }

    .footer-brand {
        grid-column: 1 / -1;
    }
}


/* =========================
   NAV TABLET
========================= */

@media (max-width: 950px) {

    .navbar-inner {
        gap: 15px;
    }

    .nav-links {
        gap: 18px;
    }

    .nav-links a {
        font-size: 14px;
    }

    .login-btn,
    .logout-btn {
        padding: 9px 13px;
    }
}


/* =========================
   MOBILE
========================= */

@media (max-width: 760px) {

    .container {
        width: min(100% - 28px, 600px);
    }

    .navbar-inner {
        min-height: 68px;
        gap: 8px;
    }

    .logo {
        font-size: 21px;
    }

    .menu-btn {
        display: flex;
    }

    .nav-links {
        display: none;
        position: absolute;
        top: 68px;
        right: 14px;
        left: 14px;
        padding: 15px;
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .nav-links.active {
        display: flex;
    }

    .nav-links a {
        padding: 12px;
        border-radius: 8px;
        font-size: 15px;
    }

    .nav-links a:hover {
        background: #f3f4f6;
    }

    .nav-links a::after {
        display: none;
    }

    .mobile-login-link {
        display: block;
    }

    .nav-actions {
        margin-right: auto;
    }

    .nav-action,
    .user-menu-button {
        width: 38px;
        height: 38px;
        font-size: 16px;
    }

    .nav-actions > .login-btn,
    .nav-actions > .logout-form {
        display: none;
    }


    /* FOOTER */

    .site-footer {
        margin-top: 55px;
    }

    .footer-main {
        padding: 45px 0 35px;
    }

    .footer-grid {
        grid-template-columns: 1fr;
        gap: 32px;
    }

    .footer-brand {
        grid-column: auto;
    }

    .footer-brand-description {
        max-width: 100%;
    }

    .footer-social {
        grid-template-columns: repeat(2, 1fr);
    }

    .footer-bottom {
        padding: 18px 0;
    }

    .footer-bottom-inner {
        flex-direction: column;
        justify-content: center;
        text-align: center;
        gap: 12px;
    }

    .footer-legal {
        justify-content: center;
        flex-wrap: wrap;
        gap: 14px;
    }
}


/* =========================
   DESKTOP
========================= */

@media (min-width: 761px) {

    .mobile-login-link {
        display: none;
    }
}


/* =========================
   SMALL MOBILE
========================= */

@media (max-width: 430px) {

    .container {
        width: calc(100% - 20px);
    }

    .logo {
        font-size: 19px;
    }

    .nav-action,
    .user-menu-button {
        width: 36px;
        height: 36px;
    }

    .menu-btn {
        width: 36px;
        height: 36px;
    }

    .user-menu-dropdown {
        left: -45px;
    }

    .footer-social {
        grid-template-columns: 1fr;
    }
}

</style>

</head>

<body>


<header class="navbar">

<div class="container navbar-inner">


    {{-- =========================
         STORE LOGO / NAME
    ========================= --}}

    <a href="/" class="logo">

        @if ($store?->logo_path)

            <img
                src="{{ asset('storage/' . $store->logo_path) }}"
                alt="{{ $storeName }}"
                class="logo-image"
            >

        @endif

        <span>
            {{ $storeName }}
        </span>

    </a>


    {{-- =========================
         NAVIGATION
    ========================= --}}

    <nav class="nav-links" id="navLinks">

        <a href="/">
            الرئيسية
        </a>

        <a href="/products">
            المنتجات
        </a>

        <a href="/categories">
            التصنيفات
        </a>

        <a href="/offers">
            العروض
        </a>

        <a href="/about">
            عن المتجر
        </a>

        @auth

        @else

            <a
                href="{{ route('login') }}"
                class="mobile-login-link"
            >
                تسجيل الدخول
            </a>

        @endauth

    </nav>


    {{-- =========================
         ACTIONS
    ========================= --}}

    <div class="nav-actions">


        {{-- FAVORITES --}}

        <a
            href="/favorites"
            class="nav-action"
            title="المفضلة"
        >

            ♡

            <span
                class="badge"
                data-favorite-count
            >
                {{ $favoriteCount }}
            </span>

        </a>


        {{-- CART --}}

        <a
            href="/cart"
            class="nav-action"
            title="السلة"
        >

            🛒

            <span
                class="badge"
                data-cart-count
            >
                {{ $cartCount }}
            </span>

        </a>


        @auth

            <div class="user-menu">

                <button
                    type="button"
                    class="user-menu-button"
                    id="userMenuButton"
                    aria-label="قائمة الحساب"
                    aria-expanded="false"
                >
                    👤
                </button>


                <div
                    class="user-menu-dropdown"
                    id="userMenuDropdown"
                >

                    <a href="/profile">

                        👤

                        <span>
                            الملف الشخصي
                        </span>

                    </a>


                    <a href="/orders">

                        📦

                        <span>
                            طلباتي
                        </span>

                    </a>


                    @if(auth()->user()->hasRole('admin'))

                        <div class="dropdown-divider"></div>

                        <a href="/admin">

                            ⚙️

                            <span>
                                إدارة الموقع
                            </span>

                        </a>

                    @endif


                    <div class="dropdown-divider"></div>


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="dropdown-logout-form"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="logout-dropdown-button"
                        >

                            🚪

                            <span>
                                تسجيل الخروج
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        @else

            <a
                href="{{ route('login') }}"
                class="login-btn"
            >
                تسجيل الدخول
            </a>

        @endauth


        <button
            type="button"
            class="menu-btn"
            id="menuBtn"
            aria-label="فتح القائمة"
            aria-expanded="false"
        >
            ☰
        </button>

    </div>

</div>

</header>


<main>

@yield('content')

</main>


{{-- =========================================================
     FOOTER
========================================================= --}}

<footer class="site-footer">


    <div class="footer-main">

        <div class="container">

            <div class="footer-grid">


                {{-- =================================================
                     STORE INFORMATION
                ================================================= --}}

                <div class="footer-brand">


                    <div class="footer-brand-header">

                        <div class="footer-logo">

                            @if ($store?->logo_path)

                                <img
                                    src="{{ asset('storage/' . $store->logo_path) }}"
                                    alt="{{ $storeName }}"
                                >

                            @else

                                <span class="footer-logo-placeholder">
                                    {{ $storeInitial }}
                                </span>

                            @endif

                        </div>


                        <div class="footer-store-name">

                            {{ $storeName }}

                        </div>

                    </div>


                   @if ($store?->description)

    <p class="footer-brand-description">
        {{ $store->description }}
    </p>

    @if (mb_strlen($store->description) > 180)
        <a
            href="/about"
            class="footer-description-more"
        >
            عرض المزيد
            <span>←</span>
        </a>
    @endif

@else

    <p class="footer-brand-description">
        متجرنا الإلكتروني يوفر لك تجربة سهلة
        ومريحة لاختيار منتجاتك وإتمام طلباتك.
    </p>

@endif

                </div>


                {{-- =================================================
                     SITE LINKS
                ================================================= --}}

                <div>

                    <h3 class="footer-title">
                        تصفح المتجر
                    </h3>


                    <div class="footer-links">

                        <a
                            href="/"
                            class="footer-link"
                        >
                            الرئيسية
                        </a>


                        <a
                            href="/products"
                            class="footer-link"
                        >
                            المنتجات
                        </a>


                        <a
                            href="/categories"
                            class="footer-link"
                        >
                            التصنيفات
                        </a>


                        <a
                            href="/offers"
                            class="footer-link"
                        >
                            العروض
                        </a>


                        <a
                            href="/about"
                            class="footer-link"
                        >
                            عن المتجر
                        </a>


                        @auth

                            <a
                                href="/orders"
                                class="footer-link"
                            >
                                طلباتي
                            </a>


                            <a
                                href="/favorites"
                                class="footer-link"
                            >
                                المفضلة
                            </a>

                        @endauth

                    </div>

                </div>


                {{-- =================================================
                     CONTACT
                ================================================= --}}

                <div>

                    <h3 class="footer-title">
                        تواصل معنا
                    </h3>


                    <div class="footer-contact">


                        {{-- PHONE --}}

                        @if ($store?->phone)

                            <a
                                href="tel:{{ $store->phone }}"
                                class="footer-contact-item footer-contact-link"
                            >

                                <span class="footer-contact-icon">
                                    ☎
                                </span>

                                <span class="footer-contact-text">
                                    {{ $store->phone }}
                                </span>

                            </a>

                        @endif


                        {{-- WHATSAPP --}}

                        @if ($store?->whatsapp)

                            <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-contact-item footer-contact-link"
                            >

                                <span class="footer-contact-icon">
                                    WA
                                </span>

                                <span class="footer-contact-text">
                                    {{ $store->whatsapp }}
                                </span>

                            </a>

                        @endif


                        {{-- EMAIL --}}

                        @if ($store?->email)

                            <a
                                href="mailto:{{ $store->email }}"
                                class="footer-contact-item footer-contact-link"
                            >

                                <span class="footer-contact-icon">
                                    @
                                </span>

                                <span class="footer-contact-text">
                                    {{ $store->email }}
                                </span>

                            </a>

                        @endif


                        {{-- ADDRESS --}}

                        @if ($store?->address)

                            <div class="footer-contact-item">

                                <span class="footer-contact-icon">
                                    ●
                                </span>

                                <span class="footer-contact-text">
                                    {{ $store->address }}
                                </span>

                            </div>

                        @endif


                    </div>

                </div>


                {{-- =================================================
                     SOCIAL MEDIA
                ================================================= --}}

                <div>

                    <h3 class="footer-title">
                        حساباتنا
                    </h3>


                    <div class="footer-social">


                        {{-- WHATSAPP --}}

                        @if ($store?->whatsapp)

                            <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/whatsapp"
                                        alt="WhatsApp"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    WhatsApp
                                </span>

                            </a>

                        @endif


                        {{-- TELEGRAM --}}

                        @if ($store?->telegram_url)

                            <a
                                href="{{ $store->telegram_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/telegram"
                                        alt="Telegram"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    Telegram
                                </span>

                            </a>

                        @endif


                        {{-- INSTAGRAM --}}

                        @if ($store?->instagram_url)

                            <a
                                href="{{ $store->instagram_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/instagram"
                                        alt="Instagram"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    Instagram
                                </span>

                            </a>

                        @endif


                        {{-- FACEBOOK --}}

                        @if ($store?->facebook_url)

                            <a
                                href="{{ $store->facebook_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/facebook"
                                        alt="Facebook"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    Facebook
                                </span>

                            </a>

                        @endif


                        {{-- X --}}

                        @if ($store?->x_url)

                            <a
                                href="{{ $store->x_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/x"
                                        alt="X"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    X
                                </span>

                            </a>

                        @endif


                        {{-- TIKTOK --}}

                        @if ($store?->tiktok_url)

                            <a
                                href="{{ $store->tiktok_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="footer-social-link"
                            >

                                <span class="footer-social-icon">

                                    <img
                                        src="https://cdn.simpleicons.org/tiktok"
                                        alt="TikTok"
                                    >

                                </span>

                                <span class="footer-social-name">
                                    TikTok
                                </span>

                            </a>

                        @endif


                    </div>

                </div>


            </div>

        </div>

    </div>


    {{-- =========================================================
         FOOTER BOTTOM
    ========================================================= --}}

    <div class="footer-bottom">

        <div class="container">

            <div class="footer-bottom-inner">


                <div class="footer-copyright">

                    © {{ date('Y') }}

                    {{ $storeName }}

                    — جميع الحقوق محفوظة

                </div>


                <div class="footer-legal">

                    <a href="/terms">
                        الشروط والأحكام
                    </a>

                    <a href="/privacy">
                        سياسة الخصوصية
                    </a>

                </div>


            </div>

        </div>

    </div>


</footer>


<script>

document.addEventListener('DOMContentLoaded', function () {


    const cartStoreUrl =
        @json(route('cart.items.store'));


    const loginUrl =
        @json(route('login'));


    const verificationUrl =
        @json(route('verification.notice'));


    const isAuthenticated =
        @json(auth()->check());


    const isEmailVerified =
        @json(
            auth()->check() &&
            auth()->user()->hasVerifiedEmail()
        );


    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');


    /* =========================
       MOBILE MENU
    ========================= */

    const menuBtn =
        document.getElementById('menuBtn');

    const navLinks =
        document.getElementById('navLinks');


    if (menuBtn && navLinks) {

        menuBtn.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                const isOpen =
                    navLinks.classList.toggle('active');

                menuBtn.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );

            }
        );

    }


    /* =========================
       USER DROPDOWN
    ========================= */

    const userMenuButton =
        document.getElementById('userMenuButton');

    const userMenuDropdown =
        document.getElementById('userMenuDropdown');


    if (userMenuButton && userMenuDropdown) {

        userMenuButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                const isOpen =
                    userMenuDropdown.classList.toggle('active');

                userMenuButton.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );

            }
        );


        document.addEventListener(
            'click',
            function () {

                userMenuDropdown.classList.remove('active');

                userMenuButton.setAttribute(
                    'aria-expanded',
                    'false'
                );

            }
        );

    }


    /* =========================
       CLOSE MOBILE MENU
    ========================= */

    document.addEventListener(
        'click',
        function (event) {

            if (
                navLinks &&
                menuBtn &&
                !navLinks.contains(event.target) &&
                !menuBtn.contains(event.target)
            ) {

                navLinks.classList.remove('active');

                menuBtn.setAttribute(
                    'aria-expanded',
                    'false'
                );

            }

        }
    );


    /* =========================
       CLOSE MOBILE MENU
       AFTER LINK CLICK
    ========================= */

    if (navLinks) {

        navLinks.querySelectorAll('a').forEach(
            function (link) {

                link.addEventListener(
                    'click',
                    function () {

                        navLinks.classList.remove('active');

                        if (menuBtn) {

                            menuBtn.setAttribute(
                                'aria-expanded',
                                'false'
                            );

                        }

                    }
                );

            }
        );

    }


    /* ========================================================
       CART TOAST
    ======================================================== */

    function showCartToast(message) {

        let toast =
            document.getElementById('globalCartToast');


        if (!toast) {

            toast =
                document.createElement('div');

            toast.id =
                'globalCartToast';

            toast.style.position =
                'fixed';

            toast.style.bottom =
                '25px';

            toast.style.right =
                '25px';

            toast.style.background =
                '#111';

            toast.style.color =
                '#fff';

            toast.style.padding =
                '14px 20px';

            toast.style.borderRadius =
                '12px';

            toast.style.fontSize =
                '14px';

            toast.style.opacity =
                '0';

            toast.style.visibility =
                'hidden';

            toast.style.transform =
                'translateY(15px)';

            toast.style.transition =
                '0.25s';

            toast.style.zIndex =
                '99999';

            document.body.appendChild(toast);

        }


        toast.textContent =
            message;


        toast.style.opacity =
            '1';

        toast.style.visibility =
            'visible';

        toast.style.transform =
            'translateY(0)';


        clearTimeout(
            toast._hideTimer
        );


        toast._hideTimer =
            setTimeout(
                function () {

                    toast.style.opacity =
                        '0';

                    toast.style.visibility =
                        'hidden';

                    toast.style.transform =
                        'translateY(15px)';

                },
                2500
            );

    }


    /* =========================
       UPDATE CART COUNT
    ========================= */

    function updateCartCount(count) {

        document
            .querySelectorAll('[data-cart-count]')
            .forEach(
                function (badge) {

                    badge.textContent =
                        count;

                }
            );

    }


    /* =========================
       UPDATE FAVORITE COUNT
    ========================= */

    function updateFavoriteCount(count) {

        document
            .querySelectorAll('[data-favorite-count]')
            .forEach(
                function (badge) {

                    badge.textContent =
                        count;

                }
            );

    }


    /* ========================================================
       ADD TO CART
    ======================================================== */

    document.addEventListener(
        'click',
        async function (event) {


            const button =
                event.target.closest(
                    '[data-add-to-cart]'
                );


            if (!button) {
                return;
            }


            event.preventDefault();


            if (
                button.disabled ||
                button.dataset.loading === 'true'
            ) {
                return;
            }


            if (!isAuthenticated) {

                window.location.href =
                    loginUrl;

                return;
            }


            if (!isEmailVerified) {

                window.location.href =
                    verificationUrl;

                return;
            }


            const productId =
                button.dataset.productId;


            const quantity =
                parseInt(
                    button.dataset.quantity || '1',
                    10
                );


            if (!productId) {

                showCartToast(
                    'تعذر تحديد المنتج.'
                );

                return;
            }


            if (
                !Number.isInteger(quantity) ||
                quantity < 1
            ) {

                showCartToast(
                    'الكمية غير صالحة.'
                );

                return;
            }


            button.dataset.loading =
                'true';


            button.disabled =
                true;


            const originalText =
                button.textContent;


            button.textContent =
                'جاري الإضافة...';


            try {


                const response =
                    await fetch(
                        cartStoreUrl,
                        {
                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken,

                                'X-Requested-With':
                                    'XMLHttpRequest',

                            },

                            body: JSON.stringify({

                                product_id:
                                    productId,

                                quantity:
                                    quantity,

                            }),

                        }
                    );


                if (response.status === 401) {

                    window.location.href =
                        loginUrl;

                    return;
                }


                if (response.status === 419) {

                    showCartToast(
                        'انتهت الجلسة، أعد تحميل الصفحة وحاول مرة أخرى.'
                    );

                    return;
                }


                const data =
                    await response.json();


                if (!response.ok) {

                    let message =
                        data.message ||
                        'تعذر إضافة المنتج إلى السلة.';


                    if (
                        data.errors &&
                        typeof data.errors === 'object'
                    ) {

                        const firstField =
                            Object.values(
                                data.errors
                            )[0];


                        if (
                            Array.isArray(firstField) &&
                            firstField.length
                        ) {

                            message =
                                firstField[0];

                        }

                    }


                    throw new Error(
                        message
                    );

                }


                if (
                    typeof data.cart_count !== 'undefined'
                ) {

                    updateCartCount(
                        data.cart_count
                    );

                }


                showCartToast(
                    data.message ||
                    'تمت إضافة المنتج إلى السلة.'
                );


            } catch (error) {

                showCartToast(
                    error.message ||
                    'تعذر إضافة المنتج إلى السلة حالياً.'
                );

            } finally {

                button.dataset.loading =
                    'false';

                button.disabled =
                    false;

                button.textContent =
                    originalText;

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | إتاحة تحديث المفضلة للصفحات الأخرى
    |--------------------------------------------------------------------------
    */

    window.updateFavoriteCount =
        updateFavoriteCount;

});

</script>


</body>

</html>