@extends('layouts.app')
@use('App\Support\Locale', 'L')

@section('title', __('seo.agreement.title'))
@section('description', __('seo.agreement.description'))
@push('head')
@include('partials.jsonld-breadcrumbs', ['crumbs' => [['home', __('layout.nav_2')], ['agreement', __('layout.nav_8')]]])
@endpush

@section('content')
<div class="container" style="padding-top: 20px; padding-bottom: 10px; font-family: 'Montserrat', sans-serif; font-size: 14px; color: #888;">
    <a href="{{ L::r('home') }}" style="color: #14AFBF; text-decoration: none;">{{ __('layout.nav_2') }}</a> 
    <span style="margin: 0 5px;">&gt;</span> 
    <span>{{ __('layout.nav_8') }}</span>
</div>
<section class="section text-page">
    <div class="container">
        <h1 class="title">{{ __('layout.nav_8') }}</h1>
        @if (app()->getLocale() === 'en')
        <p class="legal-note">{{ __('legal.courtesy_note') }}</p>
        @endif
        <p>{{ __('agreement.section_1') }}</p>

        <h2>{{ __('agreement.section_2') }}</h2>
        <ul>
            <li>{{ __('agreement.section_3') }}</li>
            <li>{{ __('agreement.section_4') }}</li>
            <li>{{ __('agreement.section_5') }}</li>
            <li>{{ __('agreement.section_6') }}</li>
        </ul>

        <h2>{{ __('agreement.section_7') }}</h2>
        <ol>
            <li>{{ __('agreement.section_8') }}</li>
            <li>{{ __('agreement.section_9') }}</li>
            <li>{{ __('agreement.section_10') }}</li>
        </ol>

        <h2>{{ __('agreement.section_11') }}</h2>
        <p>{{ __('agreement.section_12') }}</p>

        <h2>{{ __('agreement.section_13') }}</h2>
        <p>{{ __('agreement.section_14') }}</p>

        <h2>{{ __('agreement.section_15') }}</h2>
        <p>{{ __('agreement.section_16') }} <a href="tel:+79388654665">+7 (938) 865-46-65</a> {{ __('agreement.section_17') }}</p>

        <h2>{{ __('agreement.section_18') }}</h2>
        <p>{{ __('agreement.section_19') }} <a href="{{ L::r('privacy') }}">{{ __('agreement.section_20') }}</a>.</p>
    </div>
</section>
@endsection
