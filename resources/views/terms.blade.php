
@extends('layouts.app')

@section('title', 'الشروط والأحكام')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/legal-terms.css') }}">
@endpush

@section('content')

<div class="legal-page-wrapper">

    <div class="legal-container">

        {{-- HEADER --}}
        <header class="legal-header">

            <h1 class="legal-title">
                الشروط والأحكام
            </h1>

            <p class="legal-subtitle">
                يرجى قراءة الشروط والأحكام الخاصة باستخدام المتجر والاطلاع
                على السياسات المنظمة للطلبات والخدمات.
            </p>

        </header>

        {{-- CONTENT --}}
        <div class="legal-card">

            <div class="legal-card-header">
                الشروط والأحكام الخاصة بالمتجر
            </div>

            @if ($store->terms)

                <div class="legal-content">
                    {!! nl2br(e($store->terms)) !!}
                </div>

            @else

                <div class="legal-empty">
                    لم تتم إضافة الشروط والأحكام بعد.
                </div>

            @endif

        </div>

        <div class="legal-footer">
            {{ $store->name }}
        </div>

    </div>

</div>

@endsection
