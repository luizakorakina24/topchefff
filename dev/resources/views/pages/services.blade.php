@extends('layouts.app')
@use('App\Support\Locale', 'L')

@section('title', __('seo.services.title'))
@section('description', __('seo.services.description'))
@push('head')
@include('partials.jsonld-breadcrumbs', ['crumbs' => [['home', __('layout.nav_2')], ['services', __('layout.nav_5')]]])
@endpush

@section('content')
    <div class="container" style="padding-top: 20px; padding-bottom: 10px; font-family: 'Montserrat', sans-serif; font-size: 14px; color: #888;">
        <a href="{{ L::r('home') }}" style="color: #14AFBF; text-decoration: none;">{{ __('layout.nav_2') }}</a> 
        <span style="margin: 0 5px;">&gt;</span> 
        <span>{{ __('layout.nav_5') }}</span>
    </div>

<section class="services-hero">
        <div class="container">
            <p class="services-hero__subtitle">TopChef Services</p>
            <h1 class="services-hero__title">{{ __('services.services_hero_1') }}</h1>
            <p class="services-hero__desc">{{ __('services.services_hero_2') }}</p>
            <div class="services-hero__actions">
                <a href="#services-form" class="btn btn--yellow">{{ __('services.services_hero_3') }}</a>
                <a href="tel:+79388654665" class="btn btn--outline">{{ __('services.services_hero_4') }}</a>
            </div>
        </div>
    </section>

    <section class="section offer" id="offer">
        <div class="container">
            <h2 class="title">{{ __('services.offer_1') }}</h2>
            <div class="offer__grid">
              <ul class="offer__tabs">
                    <li data-img="/picture/pitanie-sad.webp" data-title="{{ __('services.offer_2') }}" data-checks="{{ __('services.offer_3') }}">{{ __('services.offer_2') }}</li>
                    <li class="is-active" data-img="/picture/dostavka-v-ofis.webp" data-title="{{ __('services.offer_4') }}" data-checks="{{ __('services.offer_5') }}">{{ __('services.offer_4') }}</li>
                    <li data-img="/picture/builders-eating-lunch-274689-14165-1.webp" data-title="{{ __('services.offer_6') }}" data-checks="{{ __('services.offer_7') }}">{{ __('services.offer_6') }}</li>
                    <li data-img="/picture/closed-metal-pots-1.webp" data-title="{{ __('services.offer_8') }}" data-checks="{{ __('services.offer_9') }}">{{ __('services.offer_10') }}</li>
                    <li data-img="/picture/ben-collins-utn3ls-q0bq-unsplash-1.webp" data-title="{{ __('services.offer_11') }}" data-checks="{{ __('services.offer_12') }}">{{ __('services.offer_11') }}</li>
                    <li data-img="/picture/scooping-the-food-41969-53-1.webp" data-title="{{ __('services.offer_13') }}" data-checks="{{ __('services.offer_14') }}">{{ __('services.offer_13') }}</li>
                </ul>
                <img src="/picture/dostavka-v-ofis.webp" alt="{{ __('services.offer_4') }}" class="offer__img" id="offerImage" loading="lazy" decoding="async">
                <div class="offer__who">
                    <h3>{{ __('services.offer_15') }}</h3>
                    <ul class="offer__checks" id="offerChecks">
                        <li>{{ __('services.offer_16') }}</li>
                        <li>{{ __('services.offer_17') }}</li>
                        <li>{{ __('services.offer_18') }}</li>
                        <li>{{ __('services.offer_19') }}</li>
                        <li>{{ __('services.offer_20') }}</li>
                    </ul>
                    <a href="#services-form" class="btn btn--yellow">{{ __('services.offer_21') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section catering" id="catering">
        <div class="container">
            <h2 class="title">{{ __('services.offer_13') }}</h2>
            <p class="catering__intro">
                {{ __('services.catering_1') }}
            </p>

            <div class="catering__grid">
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_2') }}</h3>
                    <p>{{ __('services.catering_3') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_4') }}</p>
                </article>
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_5') }}</h3>
                    <p>{{ __('services.catering_6') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_7') }}</p>
                </article>
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_8') }}</h3>
                    <p>{{ __('services.catering_9') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_10') }}</p>
                </article>
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_11') }}</h3>
                    <p>{{ __('services.catering_12') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_13') }}</p>
                </article>
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_14') }}</h3>
                    <p>{{ __('services.catering_15') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_16') }}</p>
                </article>
                <article class="catering-card">
                    <h3 class="catering-card__title">{{ __('services.catering_17') }}</h3>
                    <p>{{ __('services.catering_18') }}</p>
                    <p class="catering-card__price">{{ __('services.catering_13') }}</p>
                </article>
            </div>

            <h3 class="catering__subtitle">{{ __('services.catering_19') }}</h3>
            <div class="catering__formats">
                <div class="catering__format">
                    <p class="catering__format-name">{{ __('services.catering_20') }}</p>
                    <p class="catering__format-time">{{ __('services.catering_21') }}</p>
                    <p class="catering__format-desc">{{ __('services.catering_22') }}</p>
                    <p class="catering__format-price">{{ __('services.catering_23') }}</p>
                </div>
                <div class="catering__format">
                    <p class="catering__format-name">{{ __('services.catering_24') }}</p>
                    <p class="catering__format-time">{{ __('services.catering_25') }}</p>
                    <p class="catering__format-desc">{{ __('services.catering_26') }}</p>
                    <p class="catering__format-price">{{ __('services.catering_4') }}</p>
                </div>
                <div class="catering__format">
                    <p class="catering__format-name">{{ __('services.catering_27') }}</p>
                    <p class="catering__format-time">{{ __('services.catering_28') }}</p>
                    <p class="catering__format-desc">{{ __('services.catering_29') }}</p>
                    <p class="catering__format-price">{{ __('services.catering_30') }}</p>
                </div>
                <div class="catering__format">
                    <p class="catering__format-name">{{ __('services.catering_31') }}</p>
                    <p class="catering__format-time">{{ __('services.catering_21') }}</p>
                    <p class="catering__format-desc">{{ __('services.catering_32') }}</p>
                    <p class="catering__format-price">{{ __('services.catering_33') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section how" id="how">
        <div class="container">
            <h2 class="title">{{ __('services.how_1') }}</h2>
            <div class="how__grid">
                <div class="how-step">
                    <span class="how-step__num">1</span>
                    <h3>{{ __('services.how_2') }}</h3>
                    <p>{{ __('services.how_3') }}</p>
                </div>
                <div class="how-step">
                    <span class="how-step__num">2</span>
                    <h3>{{ __('services.how_4') }}</h3>
                    <p>{{ __('services.how_5') }}</p>
                </div>
                <div class="how-step">
                    <span class="how-step__num">3</span>
                    <h3>{{ __('services.how_6') }}</h3>
                    <p>{{ __('services.how_7') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section contact" id="services-form">
        <div class="container">
            <h2 class="title title--center">{{ __('services.services_hero_3') }}</h2>
            <p class="services-form__intro" id="servicesIntro">
                {{ __('services.services_form_1') }}
            </p>

            <form class="services-form js-form" id="form_services" novalidate>
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="services-form__types" role="radiogroup" aria-label="{{ __('services.services_form_2') }}">
                    <label class="services-form__type">
                        <input type="radio" name="service_type" value="delivery" checked>
                        <span>{{ __('layout.header_3') }}</span>
                    </label>
                    <label class="services-form__type">
                        <input type="radio" name="service_type" value="catering">
                        <span>{{ __('services.services_form_3') }}</span>
                    </label>
                    <label class="services-form__type">
                        <input type="radio" name="service_type" value="buffet">
                        <span>{{ __('services.services_form_4') }}</span>
                    </label>
                </div>

                <div class="services-form__grid row">
                    <label class="col-12 col-md-6 services-form__field">
                        <span>{{ __('services.services_form_5') }}</span>
                        <input type="text" name="name" placeholder="{{ __('services.services_form_6') }}" class="js-input-name" required>
                    </label>
                    <label class="col-12 col-md-6 services-form__field">
                        <span>{{ __('services.services_form_7') }}</span>
                        <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" class="js-input-phone" required>
                    </label>
                    <label class="col-12 col-md-6 services-form__field">
                        <span>Email</span>
                        <input type="email" name="email" placeholder="ivan@example.com">
                    </label>
                    <label class="col-12 col-md-6 services-form__field">
                        <span>{{ __('services.services_form_8') }}</span>
                        <input type="date" name="event_date" class="js-input-date" required>
                    </label>

                    <label class="col-12 col-md-6 services-form__field js-field-delivery">
                        <span>{{ __('services.services_form_9') }}</span>
                        <input type="number" name="portions" min="1" max="500" step="1" placeholder="10" class="js-input-number">
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-delivery">
                        <span>{{ __('services.services_form_10') }}</span>
                        <input type="text" name="address" placeholder="{{ __('services.services_form_11') }}">
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-delivery">
                        <span>{{ __('services.services_form_12') }}</span>
                        <input type="text" name="delivery_time" placeholder="{{ __('services.services_form_13') }}">
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-delivery">
                        <span>{{ __('services.services_form_14') }}</span>
                        <select name="menu_type">
                            <option value="standard">{{ __('services.services_form_15') }}</option>
                            <option value="business">{{ __('services.services_form_16') }}</option>
                            <option value="premium">{{ __('services.services_form_17') }}</option>
                        </select>
                    </label>

                    <label class="col-12 col-md-6 services-form__field js-field-catering" hidden>
                        <span>{{ __('services.services_form_18') }}</span>
                        <select name="event_type">
                            <option value="">{{ __('services.services_form_19') }}</option>
                            <option value="wedding">{{ __('services.services_form_20') }}</option>
                            <option value="corporate">{{ __('services.services_form_21') }}</option>
                            <option value="birthday">{{ __('services.services_form_22') }}</option>
                            <option value="opening">{{ __('services.services_form_23') }}</option>
                            <option value="city">{{ __('services.services_form_24') }}</option>
                            <option value="kids">{{ __('services.services_form_25') }}</option>
                            <option value="other">{{ __('services.services_form_26') }}</option>
                        </select>
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-catering" hidden>
                        <span>{{ __('services.services_form_27') }}</span>
                        <input type="number" name="guests" min="20" max="500" step="1" placeholder="50" class="js-input-number">
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-catering" hidden>
                        <span>{{ __('services.services_form_28') }}</span>
                        <select name="format">
                            <option value="coffee">{{ __('services.catering_20') }}</option>
                            <option value="buffet" selected>{{ __('services.catering_24') }}</option>
                            <option value="banquet">{{ __('services.catering_27') }}</option>
                            <option value="welcome">{{ __('services.catering_31') }}</option>
                            <option value="custom">{{ __('services.services_form_29') }}</option>
                        </select>
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-catering" hidden>
                        <span>{{ __('services.services_form_30') }}</span>
                        <input type="text" name="venue" placeholder="{{ __('services.services_form_31') }}">
                    </label>
                    <label class="col-12 col-md-6 services-form__field js-field-catering" hidden>
                        <span>{{ __('services.services_form_32') }}</span>
                        <select name="staff">
                            <option value="no">{{ __('services.services_form_33') }}</option>
                            <option value="waiters">{{ __('services.services_form_34') }}</option>
                            <option value="chefs">{{ __('services.services_form_35') }}</option>
                            <option value="full">{{ __('services.services_form_36') }}</option>
                        </select>
                    </label>

                    <label class="col-12 col-md-6 services-form__field">
                        <span>{{ __('services.services_form_37') }}</span>
                        <input type="text" name="budget" placeholder="{{ __('services.services_form_38') }}">
                    </label>
                </div>

                <label class="services-form__field services-form__field--full col-12">
                    <span>{{ __('services.services_form_39') }}</span>
                    <textarea name="comment" rows="3" placeholder="{{ __('services.services_form_40') }}"></textarea>
                </label>

                <label class="services-form__checkbox">
                    <input type="checkbox" name="agree" required>
                    <span>{{ __('services.services_form_41') }} <a href="{{ L::r('agreement') }}" target="_blank">{{ __('services.services_form_42') }}</a></span>
                </label>

                <button class="btn btn--yellow services-form__submit" type="submit" id="servicesSubmitBtn">{{ __('services.services_form_43') }}</button>
                <p class="services-form__note">{{ __('services.services_form_44') }}</p>
            </form>
        </div>
    </section>

    
@endsection
