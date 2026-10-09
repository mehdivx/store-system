<!DOCTYPE html>
<html lang="ar" dir="rtl">

@php

    use App\Models\Store;

    $store = Store::query()->first();

    $storeName = $store?->name ?: 'متجرنا';

    $storeInitial = mb_substr(
        $storeName,
        0,
        1
    );

@endphp

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @hasSection('title')
            @yield('title') - {{ $storeName }}
        @else
            {{ $storeName }}
        @endif
    </title>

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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {
            font-family: Tahoma, Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }


        a {
            text-decoration: none;
            color: inherit;
        }


        button,
        input {
            font-family: inherit;
        }


        .admin-layout {
            min-height: 100vh;
        }


        /* =========================
           Sidebar
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 270px;
            height: 100vh;
            background: #111827;
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }


        .sidebar-header {
            height: 80px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            color: #fff;
        }


        .sidebar-header:hover {
            color: #fff;
        }


        .store-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fff;
            color: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            overflow: hidden;
            flex-shrink: 0;
        }


        .store-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }


        .store-name {
            font-size: 17px;
            font-weight: 700;
        }


        .store-label {
            margin-top: 3px;
            color: #9ca3af;
            font-size: 12px;
        }


        .sidebar-content {
            padding: 20px 14px;
        }


        .menu-section {
            margin-bottom: 24px;
        }


        .menu-title {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            margin: 0 10px 9px;
        }


        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 0 12px;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #d1d5db;
            font-size: 14px;
            transition: 0.2s;
        }


        .menu-item:hover {
            background: rgba(255,255,255,0.07);
            color: #fff;
        }


        .menu-item.active {
            background: #2563eb;
            color: #fff;
        }


        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }


        /* =========================
           Main
        ========================= */

        .main {
            margin-right: 270px;
            min-height: 100vh;
        }


        /* =========================
           Topbar
        ========================= */

        .topbar {
            height: 80px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 900;
        }


        .topbar-right,
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }


        .page-heading h1 {
            font-size: 21px;
            color: #111827;
        }


        .page-heading p {
            margin-top: 4px;
            font-size: 12px;
            color: #6b7280;
        }


        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-right: 12px;
            border-right: 1px solid #e5e7eb;
        }


        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #374151;
            overflow: hidden;
            flex-shrink: 0;
        }


        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }


        .admin-name {
            font-size: 13px;
            font-weight: 700;
        }


        .admin-role {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }


        .icon-button {
            width: 42px;
            height: 42px;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            color: #374151;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .icon-button:hover {
            background: #f9fafb;
        }


        .mobile-menu-button {
            display: none;
        }


        /* =========================
           Content
        ========================= */

        .content {
            padding: 30px;
        }


        .content-container {
            max-width: 1500px;
            margin: auto;
        }


        /* =========================
           Overlay
        ========================= */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 999;
        }


        /* =========================
           Responsive
        ========================= */

        @media (max-width: 900px) {

            .sidebar {
                transform: translateX(100%);
            }


            .sidebar.open {
                transform: translateX(0);
            }


            .sidebar-overlay.show {
                display: block;
            }


            .main {
                margin-right: 0;
            }


            .mobile-menu-button {
                display: flex;
            }


            .topbar {
                padding: 0 18px;
            }


            .content {
                padding: 20px;
            }


            .admin-user-info {
                display: none;
            }

        }


        @media (max-width: 600px) {

            .topbar {
                height: 70px;
            }


            .page-heading h1 {
                font-size: 18px;
            }


            .page-heading p {
                display: none;
            }


            .content {
                padding: 15px;
            }


            .admin-user {
                border-right: 0;
                padding-right: 0;
            }

        }

    </style>


    @yield('styles')

</head>


<body>


<div class="admin-layout">


    <!-- Sidebar -->

    <aside
        class="sidebar"
        id="adminSidebar"
    >


        <!-- Store Header -->

        <a
            href="/"
            class="sidebar-header"
            title="العودة إلى المتجر"
        >

            <div class="store-logo">

                @if ($store?->logo_path)

                    <img
                        src="{{ asset('storage/' . $store->logo_path) }}"
                        alt="{{ $storeName }}"
                    >

                @else

                    {{ $storeInitial }}

                @endif

            </div>


            <div>

                <div class="store-name">

                    {{ $storeName }}

                </div>


                <div class="store-label">

                    لوحة التحكم

                </div>

            </div>

        </a>


        <div class="sidebar-content">


            <!-- الرئيسية -->

            <div class="menu-section">

                <div class="menu-title">

                    الرئيسية

                </div>


                <a
                    href="/admin"
                    class="menu-item {{ request()->is('admin') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ⌂
                    </span>


                    <span>
                        لوحة التحكم
                    </span>

                </a>

            </div>


            <!-- المتجر -->

            <div class="menu-section">

                <div class="menu-title">

                    المتجر

                </div>


                <a
                    href="/admin/store-settings"
                    class="menu-item {{ request()->is('admin/store-settings') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ⚙
                    </span>


                    <span>
                        إعدادات المتجر
                    </span>

                </a>


                <a
                    href="/admin/categories"
                    class="menu-item {{ request()->is('admin/categories') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ▦
                    </span>


                    <span>
                        الأقسام
                    </span>

                </a>


                <a
                    href="/admin/products"
                    class="menu-item {{ request()->is('admin/products') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        □
                    </span>


                    <span>
                        المنتجات
                    </span>

                </a>

            </div>


            <!-- المبيعات -->

            <div class="menu-section">

                <div class="menu-title">

                    المبيعات

                </div>


                <a
                    href="/admin/orders"
                    class="menu-item {{ request()->is('admin/orders*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ▤
                    </span>


                    <span>
                        الطلبات
                    </span>

                </a>


                <a
                    href="/admin/customers"
                    class="menu-item {{ request()->is('admin/customers*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ♙
                    </span>


                    <span>
                        العملاء
                    </span>

                </a>

            </div>


            <!-- المخزون -->

            <div class="menu-section">

                <div class="menu-title">

                    المخزون

                </div>


                <a
                    href="/admin/inventory"
                    class="menu-item {{ request()->is('admin/inventory*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ▥
                    </span>


                    <span>
                        إدارة المخزون
                    </span>

                </a>

            </div>


            <!-- التسويق -->

            <div class="menu-section">

                <div class="menu-title">

                    التسويق

                </div>


                <a
                    href="/admin/discounts"
                    class="menu-item {{ request()->is('admin/discounts*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        %
                    </span>


                    <span>
                        الخصومات
                    </span>

                </a>


                <a
                    href="/admin/coupons"
                    class="menu-item {{ request()->is('admin/coupons*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ▱
                    </span>


                    <span>
                        أكواد الخصم
                    </span>

                </a>

            </div>


            <!-- التفاعل -->

            <!--

            <div class="menu-section">

                <div class="menu-title">
                    التفاعل
                </div>

                <a
                    href="/admin/reviews"
                    class="menu-item {{ request()->is('admin/reviews*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ★
                    </span>

                    <span>
                        التقييمات
                    </span>

                </a>

            </div>

            -->


            <!-- المحتوى -->

            <!--

            <div class="menu-section">

                <div class="menu-title">
                    المحتوى
                </div>

                <a
                    href="/admin/pages"
                    class="menu-item {{ request()->is('admin/pages*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ▤
                    </span>

                    <span>
                        الصفحات
                    </span>

                </a>

            </div>

            -->


            <!-- الحساب -->

            <div class="menu-section">

                <div class="menu-title">

                    الحساب

                </div>


                <a
                    href="/admin/account"
                    class="menu-item {{ request()->is('admin/account*') ? 'active' : '' }}"
                >

                    <span class="menu-icon">
                        ♙
                    </span>


                    <span>
                        حسابي
                    </span>

                </a>

            </div>

        </div>

    </aside>


    <!-- Overlay -->

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
    ></div>


    <!-- Main -->

    <main class="main">


        <!-- Topbar -->

        <header class="topbar">


            <div class="topbar-right">


                <button
                    class="icon-button mobile-menu-button"
                    id="mobileMenuButton"
                    type="button"
                    aria-label="فتح القائمة"
                >

                    ☰

                </button>


                <div class="page-heading">

                    <h1>

                        @yield(
                            'page-title',
                            'لوحة التحكم'
                        )

                    </h1>


                    <p>

                        @yield(
                            'page-description',
                            'إدارة متجرك من مكان واحد'
                        )

                    </p>

                </div>

            </div>


            <div class="topbar-left">


                <button
                    class="icon-button"
                    type="button"
                    title="زيارة المتجر"
                    onclick="window.open('/', '_blank')"
                >

                    ↗

                </button>


                <div class="admin-user">

                    <div class="admin-avatar">

                        @if ($store?->logo_path)

                            <img
                                src="{{ asset('storage/' . $store->logo_path) }}"
                                alt="{{ $storeName }}"
                            >

                        @else

                            {{ $storeInitial }}

                        @endif

                    </div>


                    <div class="admin-user-info">

                        <div class="admin-name">

                            {{ auth()->user()?->name ?? 'مدير المتجر' }}

                        </div>


                        <div class="admin-role">

                            صاحب المتجر

                        </div>

                    </div>

                </div>

            </div>

        </header>


        <!-- Page Content -->

        <div class="content">

            <div class="content-container">

                @yield('content')

            </div>

        </div>

    </main>

</div>


<script>

    const sidebar =
        document.getElementById('adminSidebar');

    const overlay =
        document.getElementById('sidebarOverlay');

    const mobileMenuButton =
        document.getElementById('mobileMenuButton');


    function openSidebar() {

        sidebar.classList.add('open');

        overlay.classList.add('show');

    }


    function closeSidebar() {

        sidebar.classList.remove('open');

        overlay.classList.remove('show');

    }


    if (mobileMenuButton) {

        mobileMenuButton.addEventListener(
            'click',
            openSidebar
        );

    }


    if (overlay) {

        overlay.addEventListener(
            'click',
            closeSidebar
        );

    }


    document
        .querySelectorAll('.menu-item')
        .forEach(item => {

            item.addEventListener(
                'click',
                function () {

                    if (window.innerWidth <= 900) {

                        closeSidebar();

                    }

                }
            );

        });

</script>


@yield('scripts')


</body>

</html>