@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

@php
    $store = \App\Models\Store::query()->first();

    $storeAcceptingOrders =
        $store &&
        $store->is_active &&
        $store->accept_orders;
@endphp

<style>
    /* =========================
       HERO
    ========================= */

    .hero {
        position: relative;
        padding: 85px 0 95px;
        background:
            radial-gradient(circle at 82% 35%, rgba(99, 102, 241, 0.10), transparent 30%),
            radial-gradient(circle at 15% 80%, rgba(34, 197, 94, 0.06), transparent 25%),
            linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
        overflow: hidden;
    }

    .hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.06);
        top: -230px;
        right: -120px;
        filter: blur(8px);
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(34, 197, 94, 0.04);
        bottom: -180px;
        left: -100px;
        filter: blur(10px);
    }

    .hero-container {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 60px;
        align-items: center;
    }

    .hero-content {
        direction: rtl;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(229, 231, 235, 0.9);
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 24px;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05);
        backdrop-filter: blur(10px);
    }

    .hero-badge span {
        position: relative;
        width: 9px;
        height: 9px;
        background: #22c55e;
        border-radius: 50%;
    }

    .hero-badge span::after {
        content: "";
        position: absolute;
        inset: -4px;
        border: 1px solid rgba(34, 197, 94, 0.35);
        border-radius: 50%;
        animation: heroPulse 2s infinite;
    }

    @keyframes heroPulse {
        0% {
            transform: scale(0.8);
            opacity: 1;
        }

        70% {
            transform: scale(1.5);
            opacity: 0;
        }

        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .hero h1 {
        max-width: 650px;
        font-size: 54px;
        line-height: 1.2;
        color: #111827;
        margin: 0 0 22px;
        font-weight: 900;
        letter-spacing: -1.5px;
    }

    .hero-title-highlight {
        display: inline-block;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-description {
        color: #6b7280;
        font-size: 18px;
        line-height: 1.95;
        max-width: 600px;
        margin-bottom: 32px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        margin-bottom: 32px;
        flex-wrap: wrap;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 52px;
        padding: 0 23px;
        border-radius: 13px;
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
        transition: 0.25s ease;
    }

    .hero-btn-primary {
        background: #111827;
        color: white;
        box-shadow: 0 12px 25px rgba(17, 24, 39, 0.15);
    }

    .hero-btn-primary:hover {
        background: #1f2937;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 16px 30px rgba(17, 24, 39, 0.20);
    }

    .hero-btn-secondary {
        background: rgba(255, 255, 255, 0.9);
        color: #111827;
        border: 1px solid #e5e7eb;
    }

    .hero-btn-secondary:hover {
        background: white;
        color: #111827;
        transform: translateY(-3px);
        border-color: #d1d5db;
    }

    .hero-btn-arrow {
        font-size: 17px;
        transition: transform 0.25s ease;
    }

    .hero-btn:hover .hero-btn-arrow {
        transform: translateX(-4px);
    }

    .hero-benefits {
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        color: #4b5563;
        font-size: 14px;
    }

    .hero-benefit {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hero-benefit-icon {
        width: 28px;
        height: 28px;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
    }

    .hero-showcase {
        position: relative;
        min-height: 450px;
        display: flex;
        justify-content: center;
        align-items: center;
        direction: rtl;
    }

    .hero-showcase::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.11);
        filter: blur(45px);
    }

    .offer-card {
        width: 360px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 28px;
        padding: 16px;
        box-shadow:
            0 30px 75px rgba(15, 23, 42, 0.13),
            0 8px 25px rgba(15, 23, 42, 0.06);
        position: relative;
        direction: rtl;
        backdrop-filter: blur(15px);
        animation: heroFloat 5s ease-in-out infinite;
    }

    @keyframes heroFloat {
        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    .offer-image {
        position: relative;
        height: 250px;
        background:
            radial-gradient(circle at center, rgba(99, 102, 241, 0.13), transparent 42%),
            linear-gradient(145deg, #f8fafc, #eef2ff);
        border-radius: 21px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 88px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .offer-image::before {
        content: "";
        position: absolute;
        width: 155px;
        height: 155px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.08);
    }

    .offer-image-icon {
        position: relative;
        z-index: 2;
        font-size: 88px;
        filter: drop-shadow(0 14px 18px rgba(15, 23, 42, 0.12));
    }

    .offer-label {
        color: #9ca3af;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .offer-card h3 {
        margin: 0 0 11px;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .offer-prices {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .offer-new-price {
        font-size: 24px;
        font-weight: 900;
        color: #111827;
    }

    .offer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 17px;
        padding-top: 14px;
        border-top: 1px solid #f0f0f0;
    }

    .offer-status {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #16a34a;
        font-size: 11px;
        font-weight: 700;
    }

    .offer-status span {
        width: 7px;
        height: 7px;
        background: #22c55e;
        border-radius: 50%;
    }

    .offer-mini-btn {
        padding: 8px 13px;
        border-radius: 9px;
        background: #111827;
        color: white;
        font-size: 11px;
        font-weight: 700;
    }

    .floating-card {
        position: absolute;
        background: rgba(255, 255, 255, 0.94);
        padding: 13px 16px;
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
        display: flex;
        align-items: center;
        gap: 10px;
        direction: rtl;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        backdrop-filter: blur(12px);
    }

    .floating-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
        border-radius: 9px;
        font-size: 16px;
    }

    .floating-card:first-of-type {
        right: -5px;
        top: 35px;
        animation: floatingOne 4s ease-in-out infinite;
    }

    .floating-card:last-of-type {
        left: -5px;
        bottom: 35px;
        animation: floatingTwo 4.5s ease-in-out infinite;
    }

    @keyframes floatingOne {
        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-7px);
        }
    }

    @keyframes floatingTwo {
        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(7px);
        }
    }

    /* =========================
       GENERAL SECTIONS
    ========================= */

    .store-section {
        padding: 70px 0;
    }

    .store-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        direction: rtl;
    }

    .section-heading h2 {
        margin: 0;
        color: #111827;
        font-size: 28px;
        font-weight: 800;
    }

    .view-all {
        text-decoration: none;
        color: #374151;
        font-size: 14px;
        font-weight: 700;
    }

    .view-all:hover {
        color: #111827;
    }

    /* =========================
       SLIDER
    ========================= */

    .slider-wrapper {
        position: relative;
    }

    .slider {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 5px 2px 20px;
        scroll-behavior: smooth;
        scrollbar-width: none;
        cursor: grab;
        -webkit-overflow-scrolling: touch;
        user-select: none;
    }

    .slider::-webkit-scrollbar {
        display: none;
    }

    .slider.dragging {
        cursor: grabbing;
        scroll-behavior: auto;
    }

    /* =========================
       CATEGORY CARDS
    ========================= */

    .category-card {
        flex: 0 0 250px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        justify-content: space-between;
        direction: rtl;
        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease,
            background 0.2s ease;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .category-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }

    .category-text h3 {
        margin: 0 0 5px;
        font-size: 17px;
        color: #111827;
    }

    .category-text span {
        color: #9ca3af;
        font-size: 13px;
    }

    .category-arrow {
        color: #9ca3af;
        font-size: 18px;
    }

    /* =========================
       PRODUCT CARDS
    ========================= */

    .product-card {
        flex: 0 0 270px;
        background: #ffffff;
        border: 1px solid #e8eaf0;
        border-radius: 22px;
        overflow: hidden;
        position: relative;
        direction: rtl;
        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow:
            0 20px 45px rgba(15, 23, 42, 0.10),
            0 5px 15px rgba(15, 23, 42, 0.04);
        border-color: #dfe3ea;
    }

    /* =========================
       PRODUCT IMAGE
    ========================= */

    .product-image {
        height: 285px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
        background:
            radial-gradient(
                circle at center,
                rgba(99, 102, 241, 0.07),
                transparent 58%
            ),
            linear-gradient(
                145deg,
                #fafafa 0%,
                #f3f4f6 100%
            );
    }

    .product-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: contain;
        object-position: center;
        padding: 22px;
        transition:
            transform 0.35s ease,
            filter 0.35s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.055);
        filter: brightness(1.02);
    }

    .product-image::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                120deg,
                transparent 30%,
                rgba(255, 255, 255, 0.35) 50%,
                transparent 70%
            );
        transform: translateX(120%);
        transition: transform 0.6s ease;
        pointer-events: none;
    }

    .product-card:hover .product-image::after {
        transform: translateX(-120%);
    }

    /* =========================
       FALLBACK ICON
    ========================= */

    .product-image-icon {
        font-size: 70px;
        filter: drop-shadow(
            0 15px 20px rgba(15, 23, 42, 0.12)
        );
    }

    /* =========================
       DISCOUNT BADGE
    ========================= */

    .product-discount {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #ef4444;
        color: #ffffff;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        box-shadow:
            0 6px 15px rgba(239, 68, 68, 0.20);
        z-index: 4;
        pointer-events: none;
    }

    /* =========================
       FAVORITE
    ========================= */

    .favorite-btn {
        position: absolute;
        top: 14px;
        left: 14px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(229, 231, 235, 0.9);
        background: rgba(255, 255, 255, 0.94);
        color: #6b7280;
        cursor: pointer;
        box-shadow:
            0 7px 18px rgba(15, 23, 42, 0.09);
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition:
            transform 0.2s ease,
            color 0.2s ease,
            background 0.2s ease;
        z-index: 5;
    }

    .favorite-btn:hover {
        color: #ef4444;
        background: #ffffff;
        transform: scale(1.08);
    }

    .favorite-btn.active {
        color: #ef4444;
    }

    .favorite-btn.loading {
        opacity: 0.55;
        pointer-events: none;
        transform: scale(0.96);
    }

    /* =========================
       PRODUCT CONTENT
    ========================= */

    .product-content {
        padding: 18px 18px 19px;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 11px;
        color: #9ca3af;
        margin-bottom: 7px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-title {
        font-size: 16px;
        color: #111827;
        margin: 0 0 12px;
        font-weight: 800;
        line-height: 1.55;
        min-height: 50px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        display: flex;
        align-items: baseline;
        gap: 9px;
        min-height: 31px;
        margin-bottom: 16px;
    }

    .new-price {
        font-size: 21px;
        font-weight: 900;
        color: #111827;
        white-space: nowrap;
    }

    .old-price {
        font-size: 13px;
        color: #9ca3af;
        text-decoration: line-through;
        white-space: nowrap;
    }

    /* =========================
       ADD TO CART
    ========================= */

    .add-cart-btn {
        width: 100%;
        border: none;
        background: #111827;
        color: #ffffff;
        min-height: 44px;
        padding: 0 14px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 800;
        transition:
            background 0.2s ease,
            transform 0.2s ease,
            box-shadow 0.2s ease;
    }

    .add-cart-btn:hover {
        background: #1f2937;
        transform: translateY(-1px);
        box-shadow:
            0 8px 18px rgba(17, 24, 39, 0.15);
    }

    .add-cart-btn:active {
        transform: translateY(0);
    }

    .add-cart-btn:disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .add-cart-btn:disabled:hover {
        background: #e5e7eb;
        transform: none;
        box-shadow: none;
    }

    /* =========================
       RESPONSIVE PRODUCTS
    ========================= */

    @media (max-width: 1000px) {
        .product-card {
            flex-basis: 245px;
        }

        .product-image {
            height: 265px;
        }
    }

    @media (max-width: 700px) {
        .product-card {
            flex-basis: 225px;
            border-radius: 19px;
        }

        .product-image {
            height: 235px;
        }

        .product-image img {
            padding: 18px;
        }

        .product-content {
            padding: 16px;
        }

        .product-title {
            font-size: 15px;
        }

        .new-price {
            font-size: 19px;
        }
    }

    @media (max-width: 450px) {
        .product-card {
            flex-basis: 205px;
        }

        .product-image {
            height: 215px;
        }

        .product-image img {
            padding: 15px;
        }

        .product-content {
            padding: 14px;
        }

        .product-title {
            font-size: 14px;
            min-height: 44px;
        }

        .product-category {
            font-size: 10px;
        }

        .new-price {
            font-size: 18px;
        }

        .add-cart-btn {
            min-height: 42px;
            font-size: 12px;
        }
    }

    /* =========================
       SLIDER ARROWS
    ========================= */

    .slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        background: white;
        color: #111827;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.1);
        cursor: pointer;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: 0.2s ease;
    }

    .slider-arrow:hover {
        background: #111827;
        color: white;
    }

    .slider-arrow-prev {
        right: -18px;
    }

    .slider-arrow-next {
        left: -18px;
    }

    /* =========================
       TOAST NOTIFICATIONS
    ========================= */

    .store-toast {
        position: fixed;
        top: 90px;
        right: 24px;
        z-index: 99999;
        min-width: 280px;
        max-width: 360px;
        padding: 15px 17px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-right: 4px solid #22c55e;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.14);
        display: flex;
        align-items: center;
        gap: 12px;
        direction: rtl;
        opacity: 0;
        visibility: hidden;
        transform: translateX(30px);
        transition: all 0.3s ease;
    }

    .store-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }

    .store-toast.error {
        border-right-color: #ef4444;
    }

    .store-toast-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #dcfce7;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 900;
        flex-shrink: 0;
    }

    .store-toast.error .store-toast-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    .store-toast-text {
        color: #1f2937;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1000px) {
        .hero-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .hero-content {
            text-align: center;
        }

        .hero-description {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons,
        .hero-benefits {
            justify-content: center;
        }

        .hero-showcase {
            min-height: 400px;
        }

        .category-card {
            flex-basis: 230px;
        }

        .product-card {
            flex-basis: 230px;
        }
    }

    @media (max-width: 700px) {
        .hero {
            padding: 50px 0 60px;
        }

        .hero h1 {
            font-size: 36px;
        }

        .hero-description {
            font-size: 16px;
        }

        .offer-card {
            width: 310px;
        }

        .offer-image {
            height: 220px;
        }

        .floating-card {
            display: none;
        }

        .store-section {
            padding: 50px 0;
        }

        .section-heading h2 {
            font-size: 24px;
        }

        .category-card {
            flex-basis: 210px;
        }

        .product-card {
            flex-basis: 210px;
        }

        .product-image {
            height: 210px;
        }

        .slider-arrow {
            display: none;
        }

        .store-toast {
            right: 15px;
            left: 15px;
            top: 75px;
            min-width: auto;
            max-width: none;
        }
    }

    @media (max-width: 450px) {
        .hero h1 {
            font-size: 31px;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .hero-btn {
            width: 100%;
        }

        .hero-showcase {
            min-height: 350px;
        }

        .offer-card {
            width: 100%;
        }

        .category-card {
            flex-basis: 205px;
        }

        .product-card {
            flex-basis: 205px;
        }
    }
</style>

{{-- =========================
TOAST
========================= --}}

<div class="store-toast" id="storeToast">
    <div class="store-toast-icon" id="storeToastIcon">
        ✓
    </div>

    <div class="store-toast-text" id="storeToastText">
        تمت العملية بنجاح
    </div>
</div>

{{-- =========================
SESSION SUCCESS MESSAGE
========================= --}}

@if (session('status'))
    <div
        id="serverStatusMessage"
        data-message="{{ session('status') }}"
        hidden
    ></div>
@endif

@if (session('verified'))
    <div
        id="emailVerifiedMessage"
        data-message="تم تأكيد بريدك الإلكتروني بنجاح."
        hidden
    ></div>
@endif

{{-- =========================
HERO
========================= --}}

<section class="hero">
    <div class="hero-container">

        <div class="hero-content">

            <div class="hero-badge">
                <span></span>
                منتجات مختارة بعناية
            </div>

            <h1>
                تسوق بطريقة
                <br>
                <span class="hero-title-highlight">
                    أسهل وأذكى
                </span>
            </h1>

            <p class="hero-description">
                اكتشف مجموعة مميزة من المنتجات المختارة بعناية
                واحصل على تجربة تسوق سهلة ومريحة في مكان واحد
            </p>

            <div class="hero-buttons">

                <a
                    href="/products"
                    class="hero-btn hero-btn-primary"
                >
                    تسوق الآن

                    <span class="hero-btn-arrow">
                        ←
                    </span>
                </a>

                <a
                    href="/categories"
                    class="hero-btn hero-btn-secondary"
                >
                    استكشف الأقسام

                    <span class="hero-btn-arrow">
                        ←
                    </span>
                </a>

            </div>

            <div class="hero-benefits">

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">
                        ✓
                    </div>
                    منتجات مضمونة
                </div>

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">
                        ✓
                    </div>
                    أسعار منافسة
                </div>

                <div class="hero-benefit">
                    <div class="hero-benefit-icon">
                        ✓
                    </div>
                    توصيل سريع
                </div>

            </div>

        </div>

        <div class="hero-showcase">

            <div class="offer-card">

                <div class="offer-image">
                    <div class="offer-image-icon">
                        🛍️
                    </div>
                </div>

                <div class="offer-label">
                    تشكيلة مميزة
                </div>

                <h3>
                    اكتشف منتجاتنا
                </h3>

                <div class="offer-prices">
                    <span class="offer-new-price">
                        منتجات تناسب احتياجاتك
                    </span>
                </div>

                <div class="offer-bottom">

                    <div class="offer-status">
                        <span></span>
                        جودة واختيار بعناية
                    </div>

                    <div class="offer-mini-btn">
                        اكتشف الآن
                    </div>

                </div>

            </div>

            <div class="floating-card">
                <div class="floating-icon">
                    🛡️
                </div>

                <span>
                    جودة مضمونة
                </span>
            </div>

            <div class="floating-card">
                <div class="floating-icon">
                    📦
                </div>

                <span>
                    تشكيلة متنوعة
                </span>
            </div>

        </div>

    </div>
</section>

{{-- =========================
CATEGORIES
========================= --}}

<section class="store-section" id="categories">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                تصفح الأقسام
            </h2>

            <a
                href="/categories"
                class="view-all"
            >
                عرض الكل
            </a>

        </div>

        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="categoriesSlider"
                data-direction="prev"
                aria-label="السابق"
            >
                ❮
            </button>

            <div
                class="slider"
                id="categoriesSlider"
            >

                @forelse ($categories as $category)

                    <a
                        href="/products?category={{ urlencode($category->slug) }}"
                        class="category-card"
                    >

                        <div class="category-info">

                            <div class="category-icon">
                                {{ $category->icon ?? '📦' }}
                            </div>

                            <div class="category-text">

                                <h3>
                                    {{ $category->name }}
                                </h3>

                                <span>
                                    {{ $category->products_count }} منتج
                                </span>

                            </div>

                        </div>

                        <div class="category-arrow">
                            ←
                        </div>

                    </a>

                @empty

                    <div>
                        لا توجد أقسام حالياً
                    </div>

                @endforelse

            </div>

            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="categoriesSlider"
                data-direction="next"
                aria-label="التالي"
            >
                ❯
            </button>

        </div>

    </div>

</section>

{{-- =========================
PRODUCTS
========================= --}}

<section class="store-section">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                المنتجات
            </h2>

            <a
                href="/products"
                class="view-all"
            >
                عرض الكل
            </a>

        </div>

        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="productsSlider"
                data-direction="prev"
                aria-label="السابق"
            >
                ❮
            </button>

            <div
                class="slider"
                id="productsSlider"
            >

                @forelse ($products as $product)

                    @php
                        $discount = $product->activeDiscount;

                        $finalPrice = $discount
                            ? $discount->discountedPrice()
                            : $product->price;

                        $oldPrice = $discount
                            ? $product->price
                            : $product->old_price;

                        $isFavorite =
                            isset($favoriteProductIds[$product->id])
                            && $favoriteProductIds[$product->id];
                    @endphp

                    <div class="product-card">

                        <div
                            class="product-image product-link"
                            data-product-id="{{ $product->id }}"
                            role="link"
                            tabindex="0"
                            aria-label="عرض تفاصيل {{ $product->name }}"
                        >

                            @if ($product->image_path)

                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >

                            @else

                                <span class="product-image-icon">
                                    {{ $product->icon ?? '🛍️' }}
                                </span>

                            @endif

                            @if ($discount)

                                <div class="product-discount">

                                    @if ($discount->type === 'percentage')

                                        -{{ number_format($discount->value) }}%

                                    @else

                                        -{{ number_format($discount->value) }} د.ع

                                    @endif

                                </div>

                            @endif

                            <button
                                type="button"
                                class="favorite-btn {{ $isFavorite ? 'active' : '' }}"
                                data-product-id="{{ $product->id }}"
                                data-store-url="{{ route('favorites.store', $product) }}"
                                data-destroy-url="{{ route('favorites.destroy', $product) }}"
                                data-login-url="{{ route('login') }}"
                                aria-label="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                            >
                                {{ $isFavorite ? '♥' : '♡' }}
                            </button>

                        </div>

                        <div class="product-content">

                            <div class="product-category">
                                {{ $product->category?->name ?? 'بدون قسم' }}
                            </div>

                            <h3 class="product-title">
                                {{ $product->name }}
                            </h3>

                            <div class="product-price">

                                <span class="new-price">
                                    {{ number_format($finalPrice) }} د.ع
                                </span>

                                @if ($oldPrice)

                                    <span class="old-price">
                                        {{ number_format($oldPrice) }} د.ع
                                    </span>

                                @endif

                            </div>

                            <button
                                type="button"
                                class="add-cart-btn"
                                data-add-to-cart
                                data-product="{{ $product->name }}"
                                data-product-id="{{ $product->id }}"
                                data-quantity="{{ $product->stock > 0 && $storeAcceptingOrders ? 1 : 0 }}"
                                @disabled($product->stock <= 0 || ! $storeAcceptingOrders)
                            >

                                @if (! $storeAcceptingOrders)

                                    المتجر متوقف حالياً

                                @elseif ($product->stock > 0)

                                    أضف للسلة

                                @else

                                    غير متوفر

                                @endif

                            </button>

                        </div>

                    </div>

                @empty

                    <div>
                        لا توجد منتجات حالياً
                    </div>

                @endforelse

            </div>

            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="productsSlider"
                data-direction="next"
                aria-label="التالي"
            >
                ❯
            </button>

        </div>

    </div>

</section>

{{-- =========================
FEATURED PRODUCTS
========================= --}}

<section class="store-section">

    <div class="store-container">

        <div class="section-heading">

            <h2>
                المنتجات المميزة
            </h2>

            <a
                href="/products"
                class="view-all"
            >
                عرض الكل
            </a>

        </div>

        <div class="slider-wrapper">

            <button
                type="button"
                class="slider-arrow slider-arrow-prev"
                data-target="featuredSlider"
                data-direction="prev"
                aria-label="السابق"
            >
                ❮
            </button>

            <div
                class="slider"
                id="featuredSlider"
            >

                @forelse ($featuredProducts as $product)

                    @php
                        $discount = $product->activeDiscount;

                        $finalPrice = $discount
                            ? $discount->discountedPrice()
                            : $product->price;

                        $oldPrice = $discount
                            ? $product->price
                            : $product->old_price;

                        $isFavorite =
                            isset($favoriteProductIds[$product->id])
                            && $favoriteProductIds[$product->id];
                    @endphp

                    <div class="product-card">

                        <div
                            class="product-image product-link"
                            data-product-id="{{ $product->id }}"
                            role="link"
                            tabindex="0"
                            aria-label="عرض تفاصيل {{ $product->name }}"
                        >

                            @if ($product->image_path)

                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >

                            @else

                                <span class="product-image-icon">
                                    {{ $product->icon ?? '🛍️' }}
                                </span>

                            @endif

                            @if ($discount)

                                <div class="product-discount">

                                    @if ($discount->type === 'percentage')

                                        -{{ number_format($discount->value) }}%

                                    @else

                                        -{{ number_format($discount->value) }} د.ع

                                    @endif

                                </div>

                            @endif

                            <button
                                type="button"
                                class="favorite-btn {{ $isFavorite ? 'active' : '' }}"
                                data-product-id="{{ $product->id }}"
                                data-store-url="{{ route('favorites.store', $product) }}"
                                data-destroy-url="{{ route('favorites.destroy', $product) }}"
                                data-login-url="{{ route('login') }}"
                                aria-label="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                            >
                                {{ $isFavorite ? '♥' : '♡' }}
                            </button>

                        </div>

                        <div class="product-content">

                            <div class="product-category">
                                {{ $product->category?->name ?? 'بدون قسم' }}
                            </div>

                            <h3 class="product-title">
                                {{ $product->name }}
                            </h3>

                            <div class="product-price">

                                <span class="new-price">
                                    {{ number_format($finalPrice) }} د.ع
                                </span>

                                @if ($oldPrice)

                                    <span class="old-price">
                                        {{ number_format($oldPrice) }} د.ع
                                    </span>

                                @endif

                            </div>

                            <button
                                type="button"
                                class="add-cart-btn"
                                data-add-to-cart
                                data-product="{{ $product->name }}"
                                data-product-id="{{ $product->id }}"
                                data-quantity="{{ $product->stock > 0 && $storeAcceptingOrders ? 1 : 0 }}"
                                @disabled($product->stock <= 0 || ! $storeAcceptingOrders)
                            >

                                @if (! $storeAcceptingOrders)

                                    المتجر متوقف حالياً

                                @elseif ($product->stock > 0)

                                    أضف للسلة

                                @else

                                    غير متوفر

                                @endif

                            </button>

                        </div>

                    </div>

                @empty

                    <div>
                        لا توجد منتجات مميزة حالياً
                    </div>

                @endforelse

            </div>

            <button
                type="button"
                class="slider-arrow slider-arrow-next"
                data-target="featuredSlider"
                data-direction="next"
                aria-label="التالي"
            >
                ❯
            </button>

        </div>

    </div>

</section>

<script>
    /* ============================================
       LARAVEL CSRF TOKEN
    ============================================ */

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    /* ============================================
       AUTH STATE
    ============================================ */

    const userIsAuthenticated =
        @json(auth()->check() && auth()->user()->hasVerifiedEmail());

    /* ============================================
       TOAST
    ============================================ */

    let toastTimer;

    function showStoreToast(message, type = 'success') {
        const toast =
            document.getElementById('storeToast');

        const icon =
            document.getElementById('storeToastIcon');

        const text =
            document.getElementById('storeToastText');

        if (!toast || !icon || !text) {
            return;
        }

        clearTimeout(toastTimer);

        text.textContent = message;

        toast.classList.remove('error');

        if (type === 'error') {
            toast.classList.add('error');
            icon.textContent = '!';
        } else {
            icon.textContent = '✓';
        }

        toast.classList.add('show');

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3500);
    }

    /* ============================================
       LARAVEL SESSION MESSAGES
    ============================================ */

    document.addEventListener('DOMContentLoaded', function () {
        const serverStatus =
            document.getElementById('serverStatusMessage');

        const emailVerified =
            document.getElementById('emailVerifiedMessage');

        if (serverStatus) {
            const message =
                serverStatus.dataset.message;

            if (message) {
                showStoreToast(message);
            }
        } else if (emailVerified) {
            const message =
                emailVerified.dataset.message;

            if (message) {
                showStoreToast(message);
            }
        }
    });

    /* ============================================
       PRODUCT IMAGE -> PRODUCT DETAILS
    ============================================ */

    document.querySelectorAll('.product-link').forEach(function (image) {
        function openProduct() {
            const productId =
                this.dataset.productId;

            if (!productId) {
                showStoreToast(
                    'تعذر فتح تفاصيل المنتج',
                    'error'
                );

                return;
            }

            window.location.href =
                '/products/' + encodeURIComponent(productId);
        }

        image.addEventListener('click', function (e) {
            if (e.target.closest('.favorite-btn')) {
                return;
            }

            openProduct.call(this);
        });

        image.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();

                openProduct.call(this);
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    |
    | الإضافة للسلة تتم من خلال النظام المركزي الموجود في layouts.app
    | عن طريق data-add-to-cart.
    |
    | لا يوجد هنا fetch مستقل للإضافة للسلة.
    |
    |--------------------------------------------------------------------------
    */

    /* ============================================
       FAVORITES
    ============================================ */

    document.querySelectorAll('.favorite-btn').forEach(function (button) {
        button.addEventListener('click', async function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (!userIsAuthenticated) {
                const loginUrl =
                    this.dataset.loginUrl || '/login';

                window.location.href =
                    loginUrl;

                return;
            }

            if (this.classList.contains('loading')) {
                return;
            }

            const isFavorite =
                this.classList.contains('active');

            const storeUrl =
                this.dataset.storeUrl;

            const destroyUrl =
                this.dataset.destroyUrl;

            if (!storeUrl || !destroyUrl) {
                showStoreToast(
                    'تعذر تنفيذ عملية المفضلة',
                    'error'
                );

                return;
            }

            const url =
                isFavorite
                    ? destroyUrl
                    : storeUrl;

            const method =
                isFavorite
                    ? 'DELETE'
                    : 'POST';

            this.classList.add('loading');

            try {
                const response =
                    await fetch(url, {
                        method: method,

                        headers: {
                            'X-CSRF-TOKEN':
                                csrfToken,

                            'Accept':
                                'application/json',

                            'Content-Type':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        credentials: 'same-origin'
                    });

                if (response.status === 401) {
                    window.location.href =
                        this.dataset.loginUrl || '/login';

                    return;
                }

                if (!response.ok) {
                    let errorMessage =
                        'تعذر تنفيذ العملية. حاول مرة أخرى.';

                    try {
                        const errorData =
                            await response.json();

                        if (errorData.message) {
                            errorMessage =
                                errorData.message;
                        }
                    } catch (error) {
                        // تجاهل خطأ قراءة JSON
                    }

                    showStoreToast(
                        errorMessage,
                        'error'
                    );

                    return;
                }

                const data =
                    await response.json();

                if (data.favorited === true) {
                    this.classList.add('active');

                    this.textContent = '♥';

                    this.setAttribute(
                        'aria-label',
                        'إزالة من المفضلة'
                    );
                } else {
                    this.classList.remove('active');

                    this.textContent = '♡';

                    this.setAttribute(
                        'aria-label',
                        'إضافة إلى المفضلة'
                    );
                }

                if (
                    typeof data.favorite_count !== 'undefined' &&
                    typeof window.updateFavoriteCount === 'function'
                ) {
                    window.updateFavoriteCount(
                        data.favorite_count
                    );
                }

                if (data.message) {
                    showStoreToast(
                        data.message
                    );
                }

            } catch (error) {
                showStoreToast(
                    'تعذر الاتصال بالخادم. حاول مرة أخرى.',
                    'error'
                );

            } finally {
                this.classList.remove('loading');
            }
        });
    });

    /* ============================================
       SLIDER ARROWS
    ============================================ */

    document.querySelectorAll('.slider-arrow').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId =
                this.dataset.target;

            const direction =
                this.dataset.direction;

            const slider =
                document.getElementById(targetId);

            if (!slider) {
                return;
            }

            const amount = 530;

            if (direction === 'next') {
                slider.scrollBy({
                    left: -amount,
                    behavior: 'smooth'
                });
            } else {
                slider.scrollBy({
                    left: amount,
                    behavior: 'smooth'
                });
            }
        });
    });

    /* ============================================
       MOUSE DRAG
    ============================================ */

    document.querySelectorAll('.slider').forEach(function (slider) {
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', function (e) {
            isDown = true;

            slider.classList.add('dragging');

            startX =
                e.pageX - slider.offsetLeft;

            scrollLeft =
                slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', function () {
            isDown = false;

            slider.classList.remove('dragging');
        });

        slider.addEventListener('mouseup', function () {
            isDown = false;

            slider.classList.remove('dragging');
        });

        slider.addEventListener('mousemove', function (e) {
            if (!isDown) {
                return;
            }

            e.preventDefault();

            const x =
                e.pageX - slider.offsetLeft;

            const walk =
                (x - startX) * 1.5;

            slider.scrollLeft =
                scrollLeft - walk;
        });
    });
</script>

@endsection