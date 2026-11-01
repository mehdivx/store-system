
@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')

@php
    $store = \App\Models\Store::query()->first();
    $storeAcceptingOrders = $store && $store->is_active && $store->accept_orders;

    $hasFilters = request()->filled('search')
        || request()->filled('category')
        || request()->filled('sort')
        || request()->filled('min_price')
        || request()->filled('max_price');

    /*
    |--------------------------------------------------------------------------
    | Encrypted next-page URL
    |--------------------------------------------------------------------------
    | Generate the next pagination URL using the encrypted URL service.
    | Preserve all active filters and pagination query parameters.
    */

    $nextProductsUrl = null;

    if ($products->hasMorePages()) {
        $nextPage = $products->currentPage() + 1;

        $nextQuery = array_merge(
            request()->query(),
            ['page' => $nextPage]
        );

        $nextToken = app(\App\Support\EncryptedUrl::class)
            ->encrypt('/products', $nextQuery);

        $nextProductsUrl = url('/' . $nextToken);
    }
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

<div
    id="productsPageConfig"
    data-authenticated="{{ auth()->check() ? '1' : '0' }}"
    data-email-verified="{{ auth()->check() && auth()->user()->hasVerifiedEmail() ? '1' : '0' }}"
    data-login-url="{{ route('login') }}"
    data-verification-url="{{ route('verification.notice') }}"
    data-csrf-token="{{ csrf_token() }}"
    hidden
></div>

<section class="products-page" dir="rtl">
    <div class="store-container products-container">

        {{-- Page header --}}
        <header class="products-header">
            <div class="products-header-content">
                <span class="products-eyebrow">تسوّق بسهولة</span>
                <h1>اكتشف منتجاتنا</h1>
                <p>ابحث عن المنتج المناسب، قارن الأسعار، واختر ما تحتاجه.</p>
            </div>

            <div class="products-count" aria-label="عدد المنتجات">
                <span class="products-count-number">
                    {{ number_format($products->total()) }}
                </span>
                <span class="products-count-label">منتج متاح</span>
            </div>
        </header>

        {{-- Main layout --}}
        <div class="products-layout">

            {{-- Right sidebar --}}
            <aside class="products-sidebar" aria-label="تصفية المنتجات">
                <section class="filter-panel">

                    <div class="filter-panel-heading">
                        <div class="filter-heading-title">
                            <span class="filter-heading-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 7h16M7 12h10m-7 5h4"
                                          stroke="currentColor"
                                          stroke-width="1.8"
                                          stroke-linecap="round"/>
                                </svg>
                            </span>

                            <div>
                                <h2>تصفية المنتجات</h2>
                                <p>حدّد الخيارات المناسبة لك</p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="mobile-filter-toggle"
                            id="mobileFilterBtn"
                            aria-expanded="true"
                            aria-controls="productsFilterBody"
                            aria-label="إظهار أو إخفاء الفلاتر"
                        >
                            <span id="mobileFilterLabel">إخفاء</span>
                            <span class="filter-toggle-arrow" aria-hidden="true">⌄</span>
                        </button>
                    </div>

                    <form
                        method="GET"
                        action="{{ route('products.index') }}"
                        id="productsFilterForm"
                        class="products-toolbar"
                    >
                        <div class="filter-main" id="productsFilterBody">

                            {{-- Search --}}
                            <div class="filter-field">
                                <label for="productSearch">البحث عن منتج</label>

                                <div class="filter-input-wrap search-input-wrap">
                                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="10.8" cy="10.8" r="6.8"
                                                stroke="currentColor" stroke-width="1.7"/>
                                        <path d="m16 16 4.5 4.5"
                                              stroke="currentColor" stroke-width="1.7"
                                              stroke-linecap="round"/>
                                    </svg>

                                    <input
                                        type="search"
                                        name="search"
                                        id="productSearch"
                                        value="{{ request('search') }}"
                                        placeholder="اكتب اسم المنتج..."
                                        autocomplete="off"
                                        aria-label="البحث عن منتج"
                                    >

                                    @if(request()->filled('search'))
                                        <button
                                            type="button"
                                            class="input-clear"
                                            id="searchClear"
                                            aria-label="مسح البحث"
                                        >×</button>
                                    @endif
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="filter-field">
                                <label for="categoryFilter">القسم</label>

                                <div class="filter-input-wrap">
                                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <rect x="4" y="4" width="6" height="6" rx="1.5"
                                              stroke="currentColor" stroke-width="1.7"/>
                                        <rect x="14" y="4" width="6" height="6" rx="1.5"
                                              stroke="currentColor" stroke-width="1.7"/>
                                        <rect x="4" y="14" width="6" height="6" rx="1.5"
                                              stroke="currentColor" stroke-width="1.7"/>
                                        <rect x="14" y="14" width="6" height="6" rx="1.5"
                                              stroke="currentColor" stroke-width="1.7"/>
                                    </svg>

                                    <select name="category" id="categoryFilter">
                                        <option value="">جميع الأقسام</option>

                                        @foreach($categories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                                {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}
                                            >
                                                {{ $category->name }} ({{ $category->products_count }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <span class="select-arrow" aria-hidden="true">⌄</span>
                                </div>
                            </div>

                            {{-- Sorting --}}
                            <div class="filter-field">
                                <label for="sortProducts">ترتيب المنتجات</label>

                                <div class="filter-input-wrap">
                                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M8 5v14m0 0-4-4m4 4 4-4M16 19V5m0 0-4 4m4-4 4 4"
                                              stroke="currentColor" stroke-width="1.6"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>

                                    <select name="sort" id="sortProducts">
                                        <option value="" {{ !request('sort') ? 'selected' : '' }}>
                                            الترتيب الافتراضي
                                        </option>
                                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>
                                            الأحدث أولاً
                                        </option>
                                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>
                                            الأقدم أولاً
                                        </option>
                                        <option value="price-low" {{ request('sort') === 'price-low' ? 'selected' : '' }}>
                                            السعر: من الأقل
                                        </option>
                                        <option value="price-high" {{ request('sort') === 'price-high' ? 'selected' : '' }}>
                                            السعر: من الأعلى
                                        </option>
                                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>
                                            الاسم
                                        </option>
                                    </select>

                                    <span class="select-arrow" aria-hidden="true">⌄</span>
                                </div>
                            </div>

                            {{-- Price range --}}
                            <div class="price-filter-section">
                                <div class="price-filter-heading">
                                    <h3>نطاق السعر</h3>
                                    <p>حدّد ميزانيتك بالدينار العراقي</p>
                                </div>

                                <div class="price-fields">
                                    <div class="filter-field">
                                        <label for="min_price">أقل سعر</label>

                                        <div class="filter-input-wrap price-input-wrap">
                                            <input
                                                id="min_price"
                                                type="number"
                                                name="min_price"
                                                min="0"
                                                step="1"
                                                inputmode="numeric"
                                                value="{{ request('min_price') }}"
                                                placeholder="من"
                                            >
                                            <span class="currency-label">د.ع</span>
                                        </div>
                                    </div>

                                    <div class="filter-field">
                                        <label for="max_price">أعلى سعر</label>

                                        <div class="filter-input-wrap price-input-wrap">
                                            <input
                                                id="max_price"
                                                type="number"
                                                name="max_price"
                                                min="0"
                                                step="1"
                                                inputmode="numeric"
                                                value="{{ request('max_price') }}"
                                                placeholder="إلى"
                                            >
                                            <span class="currency-label">د.ع</span>
                                        </div>
                                    </div>
                                </div>

                                @if(request()->filled('min_price') || request()->filled('max_price'))
                                    <span class="active-filter-badge">
                                        <span aria-hidden="true">✓</span>
                                        فلتر السعر نشط
                                    </span>
                                @endif
                            </div>

                            {{-- Actions --}}
                            <div class="filter-actions">
                                <button type="submit" class="apply-filters-btn">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="10.8" cy="10.8" r="6.8"
                                                stroke="currentColor" stroke-width="1.8"/>
                                        <path d="m16 16 4.5 4.5"
                                              stroke="currentColor" stroke-width="1.8"
                                              stroke-linecap="round"/>
                                    </svg>
                                    تطبيق الفلاتر
                                </button>

                                @if($hasFilters)
                                    <a href="{{ route('products.index') }}" class="reset-filters-btn">
                                        إعادة ضبط الفلاتر
                                        <span aria-hidden="true">↺</span>
                                    </a>
                                @endif
                            </div>

                            <div class="filter-footer">
                                <span class="filter-footer-dot"></span>
                                <span>يمكنك الجمع بين عدة فلاتر</span>
                            </div>
                        </div>
                    </form>
                </section>
            </aside>

            {{-- Products --}}
            <main class="products-main">

                {{-- Results bar --}}
                <div class="products-result-bar">
                    <div class="results-description">
                        <h2>المنتجات</h2>

                        <p id="productsResultText">
                            @if($products->total() > 0)
                                عرض <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong>
                                من أصل <strong>{{ number_format($products->total()) }}</strong> منتج
                            @else
                                لا توجد نتائج مطابقة
                            @endif
                        </p>
                    </div>

                    <div class="results-status">
                        <span class="results-status-dot"></span>
                        <span>{{ number_format($products->total()) }} نتيجة</span>
                    </div>
                </div>

                {{-- Product grid --}}
                <div class="products-grid" id="productsGrid">
                    @forelse($products as $product)
                        @php
                            $discount = $product->activeDiscount;
                            $finalPrice = $discount ? $discount->discountedPrice() : $product->price;
                            $oldPrice = $discount ? $product->price : $product->old_price;

                            $isFavorite = isset($favoriteProductIds[$product->id]);

                            $totalStock = max(0, (int) $product->stock);
                            $reservedStock = max(0, (int) $product->reserved_stock);
                            $availableStock = max(0, $totalStock - $reservedStock);

                            $productAvailable = (bool) $product->is_visible && $availableStock > 0;
                        @endphp

                        <article
                            class="product-card"
                            data-product-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                        >
                            <div
                                class="product-image"
                                role="link"
                                tabindex="0"
                                aria-label="عرض تفاصيل {{ $product->name }}"
                                data-details-url="{{ route('products.show', ['id' => $product->id]) }}"
                            >
                                <span class="product-category-badge">
                                    {{ $product->category?->name ?? 'بدون قسم' }}
                                </span>

                                <button
                                    type="button"
                                    class="product-favorite {{ $isFavorite ? 'active' : '' }}"
                                    data-product-id="{{ $product->id }}"
                                    data-store-url="{{ route('favorites.store', $product) }}"
                                    data-destroy-url="{{ route('favorites.destroy', $product) }}"
                                    aria-label="{{ $isFavorite ? 'إزالة المنتج من المفضلة' : 'إضافة المنتج إلى المفضلة' }}"
                                >{{ $isFavorite ? '♥' : '♡' }}</button>

                                @if($product->image_path)
                                    <img
                                        src="{{ asset('storage/' . $product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image-real"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="product-image-placeholder">
                                        {{ $product->icon ?? '🛍️' }}
                                    </div>
                                @endif

                                <div class="product-image-overlay">
                                    <span>عرض التفاصيل ←</span>
                                </div>
                            </div>

                            <div class="product-content">
                                <span class="product-category">
                                    {{ $product->category?->name ?? 'بدون قسم' }}
                                </span>

                                <h3 title="{{ $product->name }}">{{ $product->name }}</h3>

                                <div
                                    class="product-stock-status {{ $productAvailable ? 'in-stock' : 'out-of-stock' }}"
                                    role="status"
                                >
                                    <span class="stock-status-dot"></span>

                                    @if(!$product->is_visible)
                                        <span>المنتج غير متاح حالياً</span>
                                    @elseif($availableStock > 0)
                                        <span>متوفر بالمخزون</span>
                                        <span class="stock-quantity">({{ $availableStock }} متبقي)</span>
                                    @else
                                        <span>نفدت الكمية</span>
                                    @endif
                                </div>

                                <div class="product-bottom">
                                    <div class="product-price">
                                        <div class="product-price-current">
                                            <strong>{{ number_format($finalPrice) }}</strong>
                                            <span>د.ع</span>
                                        </div>

                                        @if($oldPrice && $oldPrice > $finalPrice)
                                            <del>{{ number_format($oldPrice) }} د.ع</del>
                                        @endif
                                    </div>

                                    <button
                                        type="button"
                                        class="add-cart-btn"
                                        data-add-to-cart
                                        data-product-id="{{ $product->id }}"
                                        data-quantity="{{ $productAvailable && $storeAcceptingOrders ? 1 : 0 }}"
                                        aria-label="{{ !$storeAcceptingOrders
                                            ? 'المتجر متوقف حالياً'
                                            : (!$productAvailable ? 'المنتج غير متوفر' : 'إضافة المنتج إلى السلة') }}"
                                        @disabled(!$productAvailable || !$storeAcceptingOrders)
                                    >
                                        @if(!$storeAcceptingOrders)
                                            المتجر متوقف
                                        @elseif(!$productAvailable)
                                            غير متوفر
                                        @else
                                            <span aria-hidden="true">＋</span>
                                            أضف للسلة
                                        @endif
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="products-empty" id="productsEmpty">
                            <div class="products-empty-icon">
                                {{ $hasFilters ? '⌕' : '🛍️' }}
                            </div>

                            <h3>
                                {{ $hasFilters ? 'ما لقينا منتجات مطابقة' : 'ماكو منتجات حالياً' }}
                            </h3>

                            <p>
                                {{ $hasFilters
                                    ? 'جرّب تغيير كلمات البحث أو تعديل القسم أو نطاق السعر.'
                                    : 'ما تمت إضافة أي منتجات للمتجر لحد الآن.' }}
                            </p>

                            @if($hasFilters)
                                <a href="{{ route('products.index') }}" class="empty-reset-btn">
                                    عرض جميع المنتجات
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Infinite scroll --}}
                <div
                    id="productsLoadMore"
                    class="products-load-more"
                    data-next-url="{{ $nextProductsUrl }}"
                    data-loaded="{{ $products->count() }}"
                    data-total="{{ $products->total() }}"
                    @if(!$products->hasMorePages()) hidden @endif
                >
                    <span id="productsLoadStatus" role="status" aria-live="polite">
                        انزل للأسفل لعرض المزيد من المنتجات
                    </span>

                    <div id="productsLoadSpinner" class="products-load-spinner" hidden>
                        <span class="products-spinner"></span>
                        <span>جارٍ تحميل المنتجات...</span>
                    </div>

                    <button type="button" id="productsLoadButton" class="products-load-button">
                        تحميل المزيد
                    </button>
                </div>

                {{-- Pagination fallback --}}
                @if($products->hasPages())
                    <nav class="products-pagination" id="productsPagination" aria-label="تنقل صفحات المنتجات">
                        @if($products->onFirstPage())
                            <span class="pagination-arrow disabled" aria-disabled="true">→</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="pagination-arrow" aria-label="الصفحة السابقة">→</a>
                        @endif

                        @if($products->currentPage() > 3)
                            <a href="{{ $products->url(1) }}">1</a>

                            @if($products->currentPage() > 4)
                                <span class="pagination-dots">…</span>
                            @endif
                        @endif

                        @foreach($products->getUrlRange(
                            max(1, $products->currentPage() - 1),
                            min($products->lastPage(), $products->currentPage() + 1)
                        ) as $page => $url)
                            @if($page == $products->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($products->currentPage() < $products->lastPage() - 2)
                            @if($products->currentPage() < $products->lastPage() - 3)
                                <span class="pagination-dots">…</span>
                            @endif

                            <a href="{{ $products->url($products->lastPage()) }}">
                                {{ $products->lastPage() }}
                            </a>
                        @endif

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="pagination-arrow" aria-label="الصفحة التالية">←</a>
                        @else
                            <span class="pagination-arrow disabled" aria-disabled="true">←</span>
                        @endif
                    </nav>
                @endif
            </main>
        </div>
    </div>
</section>

{{-- Toast notifications --}}
<div class="products-toast" id="productsToast" role="status" aria-live="polite">
    <div class="products-toast-icon" id="productsToastIcon">✓</div>

    <div class="products-toast-content">
        <strong id="productsToastTitle">تمت العملية</strong>
        <span id="productsToastMessage">تمت العملية بنجاح</span>
    </div>

    <button type="button" class="products-toast-close" id="productsToastClose" aria-label="إغلاق">×</button>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/products.js') }}" defer></script>
@endpush
