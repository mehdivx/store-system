@extends('layouts.app')

@section('title', 'الأقسام')

@section('content')

<div class="categories-page">

    <div class="page-header">

        <div>

            <div class="breadcrumb">

                <a href="{{ url('/') }}">
                    الرئيسية
                </a>

                <span>
                    /
                </span>

                <span>
                    الأقسام
                </span>

            </div>

            <h1>
                أقسام المتجر
            </h1>

            <p>
                تصفح منتجاتنا حسب القسم
            </p>

        </div>

    </div>

    {{-- =========================================================
         CATEGORIES
    ========================================================== --}}

    <div class="categories-grid">

        @forelse($categories as $category)

      <a
    href="{{ route('products.index', ['category' => $category->id]) }}"
    class="category-card"
>

                {{-- ICON --}}

                <div class="category-icon">
                    {{ $category->icon ?? '🛍️' }}
                </div>

                {{-- INFO --}}

                <div class="category-info">

                    <h2>
                        {{ $category->name }}
                    </h2>

                    <p>
                        {{ $category->products_count }}
                        {{ $category->products_count == 1 ? 'منتج' : 'منتجات' }}
                    </p>

                </div>

                {{-- ARROW --}}

                <span class="category-arrow">
                    ←
                </span>

            </a>

        @empty

            <div class="categories-empty">

                <div class="categories-empty-icon">
                    🛍️
                </div>

                <h2>
                    ماكو أقسام حالياً
                </h2>

                <p>
                    ما تمت إضافة أي أقسام للمتجر لحد الآن
                </p>

            </div>

        @endforelse

    </div>

</div>
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
@endpush

@endsection