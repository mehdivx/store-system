
<!DOCTYPE html>
<html lang="ar" dir="rtl">

@php
    use App\Models\Store;

    $store = Store::query()->first();
    $storeName = $store?->name ?: 'متجرنا';
    $storeInitial = mb_substr($storeName, 0, 1);
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">

    @stack('styles')
    @yield('styles')
</head>

<body>
<div class="admin-layout">

    <aside class="sidebar" id="adminSidebar">
        <a
            href="{{ route('home') }}"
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
                <div class="store-name">{{ $storeName }}</div>
                <div class="store-label">لوحة التحكم</div>
            </div>
        </a>

        <div class="sidebar-content">

            <div class="menu-section">
                <div class="menu-title">الرئيسية</div>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                >
                    <span class="menu-icon">⌂</span>
                    <span>لوحة التحكم</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">المتجر</div>

                <a
                    href="{{ route('admin.store-settings.edit') }}"
                    class="menu-item {{ request()->routeIs('admin.store-settings.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">⚙</span>
                    <span>إعدادات المتجر</span>
                </a>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">▦</span>
                    <span>الأقسام</span>
                </a>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="menu-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">□</span>
                    <span>المنتجات</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">المبيعات</div>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">▤</span>
                    <span>الطلبات</span>
                </a>

                <a
                    href="{{ route('admin.customers.index') }}"
                    class="menu-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">♙</span>
                    <span>العملاء</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">المخزون</div>

                <a
                    href="{{ route('admin.inventory.index') }}"
                    class="menu-item {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">▥</span>
                    <span>إدارة المخزون</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">التسويق</div>

                <a
                    href="{{ route('admin.discounts.index') }}"
                    class="menu-item {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">%</span>
                    <span>الخصومات</span>
                </a>

                <a
                    href="{{ route('admin.coupons.index') }}"
                    class="menu-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
                >
                    <span class="menu-icon">▱</span>
                    <span>أكواد الخصم</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">الحساب</div>

                <a
                    href="{{ route('admin.account') }}"
                    class="menu-item {{ request()->routeIs('admin.account', 'admin.account.update', 'admin.account.password.update', 'admin.account.logout') ? 'active' : '' }}"
                >
                    <span class="menu-icon">♙</span>
                    <span>حسابي</span>
                </a>
            </div>

        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <header class="topbar">

            <div class="topbar-right">
                <button
                    class="icon-button mobile-menu-button"
                    id="mobileMenuButton"
                    type="button"
                    aria-label="فتح القائمة"
                    aria-controls="adminSidebar"
                    aria-expanded="false"
                >☰</button>

                <div class="page-heading">
                    <h1>@yield('page-title', 'لوحة التحكم')</h1>
                    <p>@yield('page-description', 'إدارة متجرك من مكان واحد')</p>
                </div>
            </div>

            <div class="topbar-left">
                <a
                    class="icon-button"
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    title="زيارة المتجر"
                    aria-label="زيارة المتجر"
                >↗</a>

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

                        <div class="admin-role">صاحب المتجر</div>
                    </div>
                </div>
            </div>

        </header>

        <div class="content">
            <div class="content-container">
                @yield('content')
            </div>
        </div>
    </main>
</div>

<script src="{{ asset('js/admin/layout.js') }}" defer></script>

@yield('scripts')

</body>
</html>
