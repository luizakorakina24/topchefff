@extends('layouts.app')
@use('App\Support\Locale', 'L')

@section('title', __('seo.privacy.title'))
@section('description', __('seo.privacy.description'))
@push('head')
@include('partials.jsonld-breadcrumbs', ['crumbs' => [['home', __('layout.nav_2')], ['privacy', __('layout.nav_7')]]])
@endpush

@section('content')
<div class="container" style="padding-top: 20px; padding-bottom: 10px; font-family: 'Montserrat', sans-serif; font-size: 14px; color: #888;">
    <a href="{{ L::r('home') }}" style="color: #14AFBF; text-decoration: none;">{{ __('layout.nav_2') }}</a> 
    <span style="margin: 0 5px;">&gt;</span> 
    <span>{{ __('layout.nav_7') }}</span>
</div>
<section class="section text-page">
    <div class="container">
        <h1 class="title">{{ __('layout.nav_7') }}</h1>
        @if (app()->getLocale() === 'en')
        <p class="legal-note">{{ __('legal.courtesy_note') }}</p>
        @endif
        <p>{{ __('privacy.section_1') }}</p>

        <h2>{{ __('privacy.section_2') }}</h2>
        <p>{{ __('privacy.section_3') }}</p>
        <p>{{ __('privacy.section_4') }}</p>

        <h2>{{ __('privacy.section_5') }}</h2>
        <p>{{ __('privacy.section_6') }}</p>
        <ul>
            <li>{{ __('privacy.section_7') }}</li>
            <li>{{ __('privacy.section_8') }}</li>
            <li>{{ __('privacy.section_9') }}</li>
            <li>{{ __('privacy.section_10') }}</li>
        </ul>
        <p>{{ __('privacy.section_11') }}</p>

        <h2>{{ __('privacy.section_12') }}</h2>
        <ol>
            <li>{{ __('privacy.section_13') }}</li>
            <li>{{ __('privacy.section_14') }}</li>
            <li>{{ __('privacy.section_15') }}</li>
            <li>{{ __('privacy.section_16') }}</li>
        </ol>

        <h2>{{ __('privacy.section_17') }}</h2>
        <p>{{ __('privacy.section_18') }}</p>
        <p>{{ __('privacy.section_19') }}</p>

        <h2>{{ __('privacy.section_20') }}</h2>
        <p>{{ __('privacy.section_21') }}</p>

        <h2>{{ __('privacy.section_22') }}</h2>
        <p>{{ __('privacy.section_23') }}</p>
        <ul>
            <li>{{ __('privacy.section_24') }}</li>
            <li>{{ __('privacy.section_25') }}</li>
            <li>{{ __('privacy.section_26') }}</li>
            <li>{{ __('privacy.section_27') }}</li>
        </ul>

        <h2>{{ __('privacy.section_28') }}</h2>
        <p>{{ __('privacy.section_29') }}</p>

        <h2>{{ __('privacy.section_30') }}</h2>
        <p>{{ __('privacy.section_31') }}</p>

        <h2>{{ __('privacy.section_32') }}</h2>
        <p>{{ __('privacy.section_33') }}</p>

        <h2>{{ __('privacy.section_34') }}</h2>
        <p>{{ __('privacy.section_35') }}</p>
        <p>{{ __('privacy.section_36') }} <a href="tel:+79388654665">+7 (938) 865-46-65</a>, <a href="tel:+78612927932">+7 (861) 292-79-32</a>.</p>
        <p>{{ __('privacy.section_37') }} <a href="{{ L::r('agreement') }}">{{ __('privacy.section_38') }}</a>.</p>
    </div>
</section>
@endsection
