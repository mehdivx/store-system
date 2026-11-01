
@extends('layouts.app')

@section('title', 'سياسة الخصوصية')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/privacy-policy.css') }}">
@endpush

@section('content')

<div class="legal-page-wrapper">

    <div class="legal-container">

        {{-- HEADER --}}

        <header class="legal-header">

            <div class="legal-eyebrow">
                سياسة الخصوصية الخاصة بمتجرنا
            </div>

            <h1 class="legal-title">
                سياسة الخصوصية
            </h1>

            <p class="legal-subtitle">
                تعرف على سياسة الخصوصية الخاصة بمتجرنا
            </p>

        </header>

        {{-- CONTENT --}}

        <div class="legal-card">

            <div class="legal-card-header">
                سياسة الخصوصية الخاصة بالمتجر
            </div>

            @if ($store->privacy_policy)

                <div class="legal-content">
                    {!! nl2br(e($store->privacy_policy)) !!}
                </div>

            @else

                <div class="legal-empty">
                    لم تتم إضافة سياسة الخصوصية بعد.
                </div>

            @endif

        </div>

        <div class="legal-footer">
            {{ $store->name }}
        </div>

    </div>

</div>

@endsection
