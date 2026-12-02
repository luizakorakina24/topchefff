@extends('layouts.app')
@use('App\Support\Locale', 'L')

@section('title', __('seo.jobs.title'))
@section('description', __('seo.jobs.description'))
@section('modal_variant', 'jobs')
@push('head')
@include('partials.jsonld-breadcrumbs', ['crumbs' => [['home', __('layout.nav_2')], ['jobs', __('layout.nav_6')]]])
@endpush

@section('content')
<div class="container" style="padding-top: 20px; padding-bottom: 10px; font-family: 'Montserrat', sans-serif; font-size: 14px; color: #888;">
    <a href="{{ L::r('home') }}" style="color: #14AFBF; text-decoration: none;">{{ __('layout.nav_2') }}</a> 
    <span style="margin: 0 5px;">&gt;</span> 
    <span>{{ __('layout.nav_6') }}</span>
</div>

<section class="section">
    <div class="container">
        <h1 class="title">{{ __('jobs.section_1') }}</h1>
        <div class="jobs-grid">
            <div class="jobs-card"><div class="jobs-card__image-wrapper"><img src="/picture/group-of-chefs-working-in-the-kitchen-1.webp" alt="{{ __('jobs.section_2') }}" class="jobs-card__img"><div class="jobs-card__content"><h3>{{ __('jobs.section_3') }}</h3><p>{{ __('jobs.section_4') }}</p><button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button></div></div></div>
            <div class="jobs-card"><div class="jobs-card__image-wrapper"><img src="/picture/joshua-lawrence-o-knmj-6acm-unsplash-1-7.webp" alt="{{ __('jobs.section_6') }}" class="jobs-card__img"><div class="jobs-card__content"><h3>{{ __('jobs.section_7') }}</h3><p>{{ __('jobs.section_8') }} </p><button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button></div></div></div>
            <div class="jobs-card"><div class="jobs-card__image-wrapper"><img src="/picture/young-businesswoman-posing-with-copy-space-1-1.webp" alt="{{ __('jobs.section_9') }}" class="jobs-card__img"><div class="jobs-card__content"><h3>{{ __('jobs.section_10') }}</h3><p>{{ __('jobs.section_11') }}</p><button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button></div></div></div>
            <div class="jobs-card"><div class="jobs-card__image-wrapper"><img src="/picture/ca80f75f6ffbca8e678aa57aeb8961359ee1200b.webp" alt="{{ __('jobs.section_12') }}" class="jobs-card__img"><div class="jobs-card__content"><h3>{{ __('jobs.section_12') }}</h3><p>{{ __('jobs.section_13') }} </p><button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button></div></div></div>
        </div>

        <div class="jobs-details">
            <article class="jobs-detail">
                <div class="jobs-detail__image">
                    <img src="/picture/group-of-chefs-working-in-the-kitchen-1.webp" alt="{{ __('jobs.section_14') }}">
                </div>
                <div class="jobs-detail__content">
                    <h3>{{ __('jobs.section_15') }}</h3>
                    <p class="jobs-detail__desc">{{ __('jobs.section_16') }}</p>
                    <h4>{{ __('jobs.section_17') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_18') }}</li>
                        <li>{{ __('jobs.section_19') }}</li>
                        <li>{{ __('jobs.section_20') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_21') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_22') }}</li>
                        <li>{{ __('jobs.section_23') }}</li>
                        <li>{{ __('jobs.section_24') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_25') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_26') }}</li>
                        <li>{{ __('jobs.section_27') }}</li>
                        <li>{{ __('jobs.section_28') }}</li>
                    </ul>
                    <button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button>
                </div>
            </article>

            <article class="jobs-detail">
                <div class="jobs-detail__image">
                    <img src="/picture/joshua-lawrence-o-knmj-6acm-unsplash-1-7.webp" alt="{{ __('jobs.section_29') }}">
                </div>
                <div class="jobs-detail__content">
                    <h3>{{ __('jobs.section_30') }}</h3>
                    <p class="jobs-detail__desc">{{ __('jobs.section_31') }}</p>
                    <h4>{{ __('jobs.section_17') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_32') }}</li>
                        <li>{{ __('jobs.section_33') }}</li>
                        <li>{{ __('jobs.section_34') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_21') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_35') }}</li>
                        <li>{{ __('jobs.section_36') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_25') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_37') }}</li>
                        <li>{{ __('jobs.section_38') }}</li>
                        <li>{{ __('jobs.section_39') }}</li>
                    </ul>
                    <button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button>
                </div>
            </article>

            <article class="jobs-detail">
                <div class="jobs-detail__image">
                    <img src="/picture/young-businesswoman-posing-with-copy-space-1-1.webp" alt="{{ __('jobs.section_40') }}">
                </div>
                <div class="jobs-detail__content">
                    <h3>{{ __('jobs.section_41') }}</h3>
                    <p class="jobs-detail__desc">{{ __('jobs.section_42') }}</p>
                    <h4>{{ __('jobs.section_17') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_43') }}</li>
                        <li>{{ __('jobs.section_44') }}</li>
                        <li>{{ __('jobs.section_45') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_21') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_46') }}</li>
                        <li>{{ __('jobs.section_47') }}</li>
                        <li>{{ __('jobs.section_48') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_25') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_49') }}</li>
                        <li>{{ __('jobs.section_50') }}</li>
                        <li>{{ __('jobs.section_51') }}</li>
                    </ul>
                    <button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button>
                </div>
            </article>

            <article class="jobs-detail">
                <div class="jobs-detail__image">
                    <img src="/picture/ca80f75f6ffbca8e678aa57aeb8961359ee1200b.webp" alt="{{ __('jobs.section_52') }}">
                </div>
                <div class="jobs-detail__content">
                    <h3>{{ __('jobs.section_12') }}</h3>
                    <p class="jobs-detail__desc">{{ __('jobs.section_53') }}</p>
                    <h4>{{ __('jobs.section_17') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_54') }}</li>
                        <li>{{ __('jobs.section_55') }}</li>
                        <li>{{ __('jobs.section_56') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_21') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_57') }}</li>
                        <li>{{ __('jobs.section_58') }}</li>
                        <li>{{ __('jobs.section_59') }}</li>
                    </ul>
                    <h4>{{ __('jobs.section_25') }}</h4>
                    <ul>
                        <li>{{ __('jobs.section_37') }}</li>
                        <li>{{ __('jobs.section_27') }}</li>
                        <li>{{ __('jobs.section_60') }}</li>
                    </ul>
                    <button class="btn btn--yellow open-modal-btn">{{ __('jobs.section_5') }}</button>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
