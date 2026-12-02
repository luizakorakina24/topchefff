@extends('layouts.app')
@use('App\Support\Locale', 'L')

@section('title', __('seo.promo.title'))
@section('description', __('seo.promo.description'))
@push('head')
@include('partials.jsonld-breadcrumbs', ['crumbs' => [['home', __('layout.nav_2')], ['promo', __('layout.nav_3')]]])
@endpush

@section('content')
    <div class="container" style="padding-top: 20px; padding-bottom: 10px; font-family: 'Montserrat', sans-serif; font-size: 14px; color: #888;">
        <a href="{{ L::r('home') }}" style="color: #14AFBF; text-decoration: none;">{{ __('layout.nav_2') }}</a> 
        <span style="margin: 0 5px;">&gt;</span> 
        <span>{{ __('layout.nav_3') }}</span>
    </div>

<section class="page-section">
        <div class="container">
            <h1 class="title">{{ __('promo.page_section_1') }}</h1>
            <div class="promo-grid">
                <div class="promo-card"><div class="promo-card__image-wrapper"><img src="/picture/skidka.png" alt="{{ __('promo.page_section_2') }}" class="promo-card__img"><h3 class="promo-card__title">{{ __('promo.page_section_3') }}<br>{{ __('promo.page_section_4') }}</h3></div><div class="promo-card__body"><p>{{ __('promo.page_section_5') }}</p></div></div>
                <div class="promo-card"><div class="promo-card__image-wrapper"><img src="/picture/skidka2.png" alt="{{ __('promo.page_section_6') }}" class="promo-card__img"><h3 class="promo-card__title">{{ __('promo.page_section_3') }}<br>{{ __('promo.page_section_7') }}</h3></div><div class="promo-card__body"><p>{{ __('promo.page_section_8') }}</p></div></div>
                <div class="promo-card"><div class="promo-card__image-wrapper"><img src="/picture/nakop-skidka.png" alt="{{ __('promo.page_section_9') }}" class="promo-card__img"><h3 class="promo-card__title">{{ __('promo.page_section_9') }}<br>{{ __('promo.page_section_10') }}</h3></div><div class="promo-card__body"><p>{{ __('promo.page_section_11') }}</p></div></div>
                <div class="promo-card"><div class="promo-card__image-wrapper"><img src="/picture/banner.webp" alt="{{ __('promo.page_section_12') }}" class="promo-card__img"><h3 class="promo-card__title">{{ __('promo.page_section_12') }}<br>{{ __('promo.page_section_13') }}</h3></div><div class="promo-card__body"><p>{{ __('promo.page_section_14') }}</p></div></div>
            </div>

            <div class="promo-details">
                <article class="promo-detail">
                    <div class="promo-detail__image">
                        <img src="/picture/skidka.png" alt="{{ __('promo.page_section_15') }}">
                    </div>
                    <div class="promo-detail__content">
                        <h3>{{ __('promo.page_section_2') }}</h3>
                        <p class="promo-detail__desc">{{ __('promo.page_section_16') }}</p>
                        <h4>{{ __('promo.page_section_17') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_18') }}</li>
                            <li>{{ __('promo.page_section_19') }}</li>
                            <li>{{ __('promo.page_section_20') }}</li>
                        </ul>
                        <h4>{{ __('promo.page_section_21') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_22') }}</li>
                            <li>{{ __('promo.page_section_23') }}</li>
                            <li>{{ __('promo.page_section_24') }}</li>
                        </ul>
                        <a href="{{ L::r('home') }}#contact" class="btn btn--yellow">{{ __('promo.page_section_25') }}</a>
                    </div>
                </article>

                <article class="promo-detail">
                    <div class="promo-detail__image">
                        <img src="/picture/skidka2.png" alt="{{ __('promo.page_section_26') }}">
                    </div>
                    <div class="promo-detail__content">
                        <h3>{{ __('promo.page_section_27') }}</h3>
                        <p class="promo-detail__desc">{{ __('promo.page_section_28') }}</p>
                        <h4>{{ __('promo.page_section_17') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_29') }}</li>
                            <li>{{ __('promo.page_section_30') }}</li>
                            <li>{{ __('promo.page_section_31') }}</li>
                        </ul>
                        <h4>{{ __('promo.page_section_21') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_32') }}</li>
                            <li>{{ __('promo.page_section_33') }}</li>
                            <li>{{ __('promo.page_section_34') }}</li>
                        </ul>
                        <a href="{{ L::r('home') }}#contact" class="btn btn--yellow">{{ __('promo.page_section_35') }}</a>
                    </div>
                </article>

                <article class="promo-detail">
                    <div class="promo-detail__image">
                        <img src="/picture/nakop-skidka.png" alt="{{ __('promo.page_section_36') }}">
                    </div>
                    <div class="promo-detail__content">
                        <h3>{{ __('promo.page_section_37') }}</h3>
                        <p class="promo-detail__desc">{{ __('promo.page_section_38') }}</p>
                        <h4>{{ __('promo.page_section_17') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_39') }}</li>
                            <li>{{ __('promo.page_section_40') }}</li>
                            <li>{{ __('promo.page_section_41') }}</li>
                        </ul>
                        <h4>{{ __('promo.page_section_21') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_42') }}</li>
                            <li>{{ __('promo.page_section_43') }}</li>
                            <li>{{ __('promo.page_section_44') }}</li>
                        </ul>
                        <a href="{{ L::r('home') }}#contact" class="btn btn--yellow">{{ __('promo.page_section_45') }}</a>
                    </div>
                </article>

                <article class="promo-detail">
                    <div class="promo-detail__image">
                        <img src="/picture/banner.webp" alt="{{ __('promo.page_section_46') }}">
                    </div>
                    <div class="promo-detail__content">
                        <h3>{{ __('promo.page_section_47') }}</h3>
                        <p class="promo-detail__desc">{{ __('promo.page_section_48') }}</p>
                        <h4>{{ __('promo.page_section_17') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_49') }}</li>
                            <li>{{ __('promo.page_section_50') }}</li>
                            <li>{{ __('promo.page_section_51') }}</li>
                        </ul>
                        <h4>{{ __('promo.page_section_21') }}</h4>
                        <ul>
                            <li>{{ __('promo.page_section_52') }}</li>
                            <li>{{ __('promo.page_section_53') }}</li>
                            <li>{{ __('promo.page_section_54') }}</li>
                        </ul>
                        <a href="{{ L::r('home') }}#contact" class="btn btn--yellow">{{ __('promo.page_section_55') }}</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    
@endsection
