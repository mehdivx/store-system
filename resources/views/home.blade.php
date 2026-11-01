
@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

@php
    $store = \App\Models\Store::query()->first();

    $storeAcceptingOrders = (bool) (
        $store &&
        $store->is_active &&
        $store->accept_orders
    );

    $categoriesHasMore = method_exists($categories, 'hasMorePages')
        ? $categories->hasMorePages()
        : false;

    $productsHasMore = method_exists($products, 'hasMorePages')
        ? $products->hasMorePages()
        : false;

    $featuredHasMore = method_exists($featuredProducts, 'hasMorePages')
        ? $featuredProducts->hasMorePages()
        : false;
@endphp


<div class="store-home">

    {{-- إشعارات العمليات --}}
    <div class="store-toast" id="storeToast" role="status" aria-live="polite">
        <div class="store-toast-icon" id="storeToastIcon">✓</div>
        <div class="store-toast-text" id="storeToastText">تمت العملية بنجاح</div>
    </div>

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

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="store-hero">
        <div class="store-container store-hero-grid">

            <div class="store-hero-content">
                <div class="store-eyebrow">
                    <span class="store-eyebrow-mark"></span>
                    تجربة تسوق أبسط وأكثر راحة
                </div>

                <h1 class="store-hero-title">
                    كل ما تحتاجه،
                    <br>
                    <span>في مكان واحد.</span>
                </h1>

                <p class="store-hero-description">
                    اكتشف تشكيلة متنوعة من المنتجات، وتصفح الأقسام بسهولة،
                    وقارن الخيارات واختر ما يناسب احتياجاتك من خلال تجربة
                    تسوق واضحة وسلسة.
                </p>

                <div class="store-hero-actions">
                    <a href="{{ route('products.index') }}" class="store-btn store-btn-primary">
                        ابدأ التسوق
                        <span class="store-btn-arrow" aria-hidden="true">←</span>
                    </a>

                    <a href="{{ route('categories.index') }}" class="store-btn store-btn-secondary">
                        استكشف الأقسام
                        <span class="store-btn-arrow" aria-hidden="true">←</span>
                    </a>
                </div>

                <div class="store-hero-benefits">
                    <div class="store-hero-benefit">
                        <span class="store-benefit-check" aria-hidden="true">✓</span>
                        خيارات متنوعة
                    </div>

                    <div class="store-hero-benefit">
                        <span class="store-benefit-check" aria-hidden="true">✓</span>
                        أسعار واضحة
                    </div>

                    <div class="store-hero-benefit">
                        <span class="store-benefit-check" aria-hidden="true">✓</span>
                        تجربة سهلة
                    </div>
                </div>
            </div>

            <div class="store-hero-visual" aria-label="اكتشف تشكيلة المتجر">
                <div class="store-visual-orbit" aria-hidden="true"></div>

                <div class="store-visual-panel">
                    <div class="store-visual-art">
                        <div class="store-visual-symbol" aria-hidden="true">
                            <svg viewBox="0 0 64 64" fill="none">
                                <path d="M12 23.5 18 12h28l6 11.5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 23.5h48l-4 29H12l-4-29Z" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"/>
                                <path d="M24 29v4a8 8 0 0 0 16 0v-4" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                                <path d="M24 12 20 23.5M40 12l4 11.5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>

                    <div class="store-visual-caption">
                        <div class="store-visual-kicker">تجربة تسوق متكاملة</div>
                        <h2>اكتشف ما يناسبك</h2>

                        <div class="store-visual-footer">
                            <div class="store-visual-status">
                                <span class="store-visual-status-dot"></span>
                                تصفح بسهولة
                            </div>

                            <span class="store-visual-tag">تسوق بذكاء</span>
                        </div>
                    </div>
                </div>

                <div class="store-float-card store-float-card-one">
                    <span class="store-float-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 3 19 6v5c0 4.4-3 7.5-7 10-4-2.5-7-5.6-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    خيارات واضحة
                </div>

                <div class="store-float-card store-float-card-two">
                    <span class="store-float-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M3 10h18M7 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    تسوق بكل سهولة
                </div>
            </div>

        </div>
    </section>

    {{-- =====================================================
         CATEGORIES
    ====================================================== --}}
    <section class="store-section" id="categories">
        <div class="store-container">

            <div class="store-section-heading">
                <div class="store-section-heading-main">
                    <span class="store-section-eyebrow">تصفح حسب احتياجك</span>
                    <h2 class="store-section-title">استكشف الأقسام</h2>
                    <p class="store-section-subtitle">
                        اعثر على المنتجات التي تبحث عنها بسهولة.
                    </p>
                </div>

                <a href="{{ route('categories.index') }}" class="store-view-all">
                    جميع الأقسام
                    <span aria-hidden="true">←</span>
                </a>
            </div>

            <div class="store-slider-wrapper">
                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-prev"
                    data-target="categoriesSlider"
                    data-direction="prev"
                    aria-label="تحريك الأقسام إلى السابق"
                >❮</button>

                <div
                    class="store-slider"
                    id="categoriesSlider"
                    data-next-page="{{ $categories instanceof \Illuminate\Contracts\Pagination\Paginator ? ($categories->currentPage() + 1) : 2 }}"
                    data-has-more="{{ $categoriesHasMore ? '1' : '0' }}"
                >
                    @forelse ($categories as $category)
                        <a
                            href="{{ route('products.index', [
                                'category' => \Illuminate\Support\Facades\Crypt::encryptString((string) $category->id)
                            ]) }}"
                            class="store-category-card"
                        >
                            <div class="store-category-icon">
                                {{ $category->icon ?? '📦' }}
                            </div>

                            <div class="store-category-info">
                                <h3>{{ $category->name }}</h3>
                                <span>{{ $category->products_count }} منتج</span>
                            </div>

                            <span class="store-category-arrow" aria-hidden="true">←</span>
                        </a>
                    @empty
                        <div class="store-empty">لا توجد أقسام متاحة حالياً.</div>
                    @endforelse
                </div>

                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-next"
                    data-target="categoriesSlider"
                    data-direction="next"
                    aria-label="تحريك الأقسام إلى التالي"
                >❯</button>
            </div>

            <div class="store-load-more-wrap">
                <button
                    type="button"
                    class="store-load-more"
                    data-load-more="categories"
                    data-target="categoriesSlider"
                    {{ $categoriesHasMore ? '' : 'hidden' }}
                >
                    عرض المزيد من الأقسام
                    <span aria-hidden="true">↓</span>
                </button>
            </div>

            <div class="store-load-error" data-load-error="categories" hidden></div>
        </div>
    </section>

    {{-- =====================================================
         ALL PRODUCTS
    ====================================================== --}}
    <section class="store-section" id="products">
        <div class="store-container">

            <div class="store-section-heading">
                <div class="store-section-heading-main">
                    <span class="store-section-eyebrow">تصفح التشكيلة</span>
                    <h2 class="store-section-title">منتجاتنا</h2>
                    <p class="store-section-subtitle">
                        تصفح المنتجات المتاحة واختر ما يناسبك.
                    </p>
                </div>

                <a href="{{ route('products.index') }}" class="store-view-all">
                    جميع المنتجات
                    <span aria-hidden="true">←</span>
                </a>
            </div>

            <div class="store-slider-wrapper">
                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-prev"
                    data-target="productsSlider"
                    data-direction="prev"
                    aria-label="تحريك المنتجات إلى السابق"
                >❮</button>

                <div
                    class="store-slider"
                    id="productsSlider"
                    data-next-page="{{ $products instanceof \Illuminate\Contracts\Pagination\Paginator ? ($products->currentPage() + 1) : 2 }}"
                    data-has-more="{{ $productsHasMore ? '1' : '0' }}"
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

                            $availableStock = max(
                                0,
                                (int) $product->stock - (int) $product->reserved_stock
                            );

                            $isFavorite =
                                isset($favoriteProductIds[$product->id])
                                && $favoriteProductIds[$product->id];
                        @endphp

                        <article class="store-product-card">
                            <a
                                href="{{ route('products.show', $product->id) }}"
                                class="store-product-link"
                                aria-label="عرض تفاصيل {{ $product->name }}"
                            >
                                @if ($product->image_path)
                                    <img
                                        src="{{ asset('storage/' . $product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <span class="store-product-placeholder">
                                        {{ $product->icon ?? '📦' }}
                                    </span>
                                @endif

                                @if ($discount)
                                    <span class="store-product-discount">
                                        @if ($discount->type === 'percentage')
                                            -{{ number_format($discount->value) }}%
                                        @else
                                            -{{ number_format($discount->value) }} د.ع
                                        @endif
                                    </span>
                                @endif
                            </a>

                            <button
                                type="button"
                                class="store-favorite-btn {{ $isFavorite ? 'active' : '' }}"
                                style="position:absolute; margin-top:12px; margin-left:12px; top:0; left:0;"
                                data-product-id="{{ $product->id }}"
                                data-store-url="{{ route('favorites.store', $product) }}"
                                data-destroy-url="{{ route('favorites.destroy', $product) }}"
                                data-login-url="{{ route('login') }}"
                                aria-label="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                            >{{ $isFavorite ? '♥' : '♡' }}</button>

                            <div class="store-product-content">
                                <div class="store-product-category">
                                    {{ $product->category?->name ?? 'بدون قسم' }}
                                </div>

                                <h3 class="store-product-title">
                                    {{ $product->name }}
                                </h3>

                                <div class="store-product-prices">
                                    <span class="store-price-current">
                                        {{ number_format($finalPrice) }} د.ع
                                    </span>

                                    @if ($oldPrice)
                                        <span class="store-price-old">
                                            {{ number_format($oldPrice) }} د.ع
                                        </span>
                                    @endif
                                </div>

                                <button
                                    type="button"
                                    class="store-add-cart"
                                    data-add-to-cart
                                    data-product="{{ $product->name }}"
                                    data-product-id="{{ $product->id }}"
                                    data-quantity="{{ $availableStock > 0 && $storeAcceptingOrders ? 1 : 0 }}"
                                    @disabled($availableStock <= 0 || ! $storeAcceptingOrders)
                                >
                                    @if (! $storeAcceptingOrders)
                                        المتجر متوقف حالياً
                                    @elseif ($availableStock > 0)
                                        <span aria-hidden="true">＋</span>
                                        أضف إلى السلة
                                    @else
                                        نفدت الكمية
                                    @endif
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="store-empty">لا توجد منتجات متاحة حالياً.</div>
                    @endforelse
                </div>

                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-next"
                    data-target="productsSlider"
                    data-direction="next"
                    aria-label="تحريك المنتجات إلى التالي"
                >❯</button>
            </div>

            <div class="store-load-more-wrap">
                <button
                    type="button"
                    class="store-load-more"
                    data-load-more="products"
                    data-target="productsSlider"
                    {{ $productsHasMore ? '' : 'hidden' }}
                >
                    عرض المزيد من المنتجات
                    <span aria-hidden="true">↓</span>
                </button>
            </div>

            <div class="store-load-error" data-load-error="products" hidden></div>
        </div>
    </section>

    {{-- =====================================================
         FEATURED PRODUCTS
    ====================================================== --}}
    <section class="store-section" id="featured">
        <div class="store-container">

            <div class="store-section-heading">
                <div class="store-section-heading-main">
                    <span class="store-section-eyebrow">اختيارات تستحق الاكتشاف</span>
                    <h2 class="store-section-title">منتجات مميزة</h2>
                    <p class="store-section-subtitle">
                        اكتشف مجموعة المنتجات التي اختيرت لتكون ضمن المميز.
                    </p>
                </div>

                <a href="{{ route('products.index') }}" class="store-view-all">
                    اكتشف المزيد
                    <span aria-hidden="true">←</span>
                </a>
            </div>

            <div class="store-slider-wrapper">
                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-prev"
                    data-target="featuredSlider"
                    data-direction="prev"
                    aria-label="تحريك المنتجات المميزة إلى السابق"
                >❮</button>

                <div
                    class="store-slider"
                    id="featuredSlider"
                    data-next-page="{{ $featuredProducts instanceof \Illuminate\Contracts\Pagination\Paginator ? ($featuredProducts->currentPage() + 1) : 2 }}"
                    data-has-more="{{ $featuredHasMore ? '1' : '0' }}"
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

                            $availableStock = max(
                                0,
                                (int) $product->stock - (int) $product->reserved_stock
                            );

                            $isFavorite =
                                isset($favoriteProductIds[$product->id])
                                && $favoriteProductIds[$product->id];
                        @endphp

                        <article class="store-product-card">
                            <a
                                href="{{ route('products.show', $product->id) }}"
                                class="store-product-link"
                                aria-label="عرض تفاصيل {{ $product->name }}"
                            >
                                @if ($product->image_path)
                                    <img
                                        src="{{ asset('storage/' . $product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <span class="store-product-placeholder">
                                        {{ $product->icon ?? '📦' }}
                                    </span>
                                @endif

                                @if ($discount)
                                    <span class="store-product-discount">
                                        @if ($discount->type === 'percentage')
                                            -{{ number_format($discount->value) }}%
                                        @else
                                            -{{ number_format($discount->value) }} د.ع
                                        @endif
                                    </span>
                                @endif
                            </a>

                            <button
                                type="button"
                                class="store-favorite-btn {{ $isFavorite ? 'active' : '' }}"
                                style="position:absolute; margin-top:12px; margin-left:12px; top:0; left:0;"
                                data-product-id="{{ $product->id }}"
                                data-store-url="{{ route('favorites.store', $product) }}"
                                data-destroy-url="{{ route('favorites.destroy', $product) }}"
                                data-login-url="{{ route('login') }}"
                                aria-label="{{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}"
                            >{{ $isFavorite ? '♥' : '♡' }}</button>

                            <div class="store-product-content">
                                <div class="store-product-category">
                                    {{ $product->category?->name ?? 'بدون قسم' }}
                                </div>

                                <h3 class="store-product-title">
                                    {{ $product->name }}
                                </h3>

                                <div class="store-product-prices">
                                    <span class="store-price-current">
                                        {{ number_format($finalPrice) }} د.ع
                                    </span>

                                    @if ($oldPrice)
                                        <span class="store-price-old">
                                            {{ number_format($oldPrice) }} د.ع
                                        </span>
                                    @endif
                                </div>

                                <button
                                    type="button"
                                    class="store-add-cart"
                                    data-add-to-cart
                                    data-product="{{ $product->name }}"
                                    data-product-id="{{ $product->id }}"
                                    data-quantity="{{ $availableStock > 0 && $storeAcceptingOrders ? 1 : 0 }}"
                                    @disabled($availableStock <= 0 || ! $storeAcceptingOrders)
                                >
                                    @if (! $storeAcceptingOrders)
                                        المتجر متوقف حالياً
                                    @elseif ($availableStock > 0)
                                        <span aria-hidden="true">＋</span>
                                        أضف إلى السلة
                                    @else
                                        نفدت الكمية
                                    @endif
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="store-empty">لا توجد منتجات مميزة حالياً.</div>
                    @endforelse
                </div>

                <button
                    type="button"
                    class="store-slider-arrow store-slider-arrow-next"
                    data-target="featuredSlider"
                    data-direction="next"
                    aria-label="تحريك المنتجات المميزة إلى التالي"
                >❯</button>
            </div>

            <div class="store-load-more-wrap">
                <button
                    type="button"
                    class="store-load-more"
                    data-load-more="featured"
                    data-target="featuredSlider"
                    {{ $featuredHasMore ? '' : 'hidden' }}
                >
                    عرض المزيد من المنتجات المميزة
                    <span aria-hidden="true">↓</span>
                </button>
            </div>

            <div class="store-load-error" data-load-error="featured" hidden></div>
        </div>
    </section>

</div>
@endsection

<div
    id="home-config"
    hidden
    data-authenticated="{{ auth()->check() && auth()->user()->hasVerifiedEmail() ? '1' : '0' }}"
    data-login-url="{{ route('login') }}"
    data-categories-url="{{ route('home.load-categories') }}"
    data-products-url="{{ route('home.load-products') }}"
></div>
<div
    id="home-config"
    hidden
    data-login-url="{{ route('login') }}"
></div>
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/home.js') }}" defer></script>
@endpush