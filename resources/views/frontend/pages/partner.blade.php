@extends('frontend.layouts.app')

@section('title', __('frontend.meta.partner'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <div class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-auto">
                    <div class="partner__form width-842">
                        <form class="uk-form-stacked">
                            <div class="wpforms-head-container">
                                <div class="wpforms-title text-000 fz-32 raleway-700">{{ $formTitle }}</div>
                            </div>

                            <div class="uk-grid-small" uk-grid>
                                <div class="uk-width-1-2@m">
                                    <div class="wpforms-field">
                                        <label class="wpforms-field-label" for="partner-name">{{ __('frontend.home.contact.name') }}</label>
                                        <input id="partner-name" class="uk-input" type="text" autocomplete="name">
                                    </div>
                                </div>
                                <div class="uk-width-1-2@m">
                                    <div class="wpforms-field">
                                        <label class="wpforms-field-label" for="partner-phone">{{ __('frontend.home.contact.phone') }}</label>
                                        <input id="partner-phone" class="uk-input" type="tel" autocomplete="tel">
                                    </div>
                                </div>
                                <div class="uk-width-1-2@m">
                                    <div class="wpforms-field">
                                        <label class="wpforms-field-label" for="partner-email">{{ __('frontend.home.contact.email') }}</label>
                                        <input id="partner-email" class="uk-input" type="email" autocomplete="email">
                                    </div>
                                </div>
                                <div class="uk-width-1-2@m">
                                    <div class="wpforms-field">
                                        <label class="wpforms-field-label" for="partner-need">{{ __('frontend.home.contact.need') }}</label>
                                        <input id="partner-need" class="uk-input" type="text">
                                    </div>
                                </div>
                            </div>

                            <div class="wpforms-submit-container uk-margin-top">
                                <button type="button" class="wpforms-submit">
                                    {{ __('frontend.home.contact.submit') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="uk-section bg-lg-E9E22E-FCC14C">
        <div class="uk-container">
            <h2 class="uk-text-center fz-64 raleway-700 text-000">{{ $benefitsTitle }}</h2>

            <div class="uk-child-width-1-3@l uk-margin-medium-top" uk-grid uk-height-match=".partner__item__box">
                @foreach ($benefits as $benefit)
                    <div class="partner__item">
                        <div class="uk-card uk-card-default rounded-20 uk-overflow-hidden">
                            <div class="uk-padding-small">
                                <img src="{{ asset('frontend/embera/assets/images/Isolation_Mode.png') }}" alt="{{ $benefit['title'] }}" width="32" height="32" loading="lazy" decoding="async">
                            </div>
                            <div class="uk-padding-small uk-light partner__item__box">
                                <h3 class="fz-40 raleway-800 lh-117 partner__item__title">{{ $benefit['title'] }}</h3>
                                <div class="fz-16 raleway-600 lh-150 partner__item__desc">{{ $benefit['description'] }}</div>
                            </div>
                            <div class="uk-padding-small"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="uk-text-center uk-margin-large">
                <img
                    src="{{ $openLetterImage }}"
                    alt="{{ __('frontend.pages.partner.open_letter') }}"
                    class="uk-border-rounded uk-box-shadow-medium"
                    width="1200"
                    height="675"
                    style="max-width: 100%; height: auto;"
                    loading="lazy"
                    decoding="async"
                >
            </div>

            <div class="uk-text-center uk-margin-medium-top">
                <a href="{{ $proposalUrl }}" target="_blank" rel="noopener" class="uk-border-rounded uk-button uk-button-large uk-button-secondary partner-page__proposal">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 3v5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 13h6M9 17h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ $proposalText }}</span>
                </a>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .partner__form {
                margin: 0 !important;
            }

            .partner__form .wpforms-head-container {
                padding-bottom: 19px !important;
            }

            .partner__form .wpforms-title {
                line-height: 1.2 !important;
                text-align: center;
                margin: 0 !important;
            }

            .partner__form .wpforms-field-label {
                margin-bottom: 13px !important;
                font-size: 14px !important;
                color: #434343 !important;
            }

            .partner__form .wpforms-field input {
                height: 55px !important;
                border-radius: 6px !important;
            }

            .partner__form .wpforms-submit-container {
                text-align: center !important;
            }

            .partner__form .wpforms-submit {
                border-radius: 8px !important;
                background-color: #f0d53a !important;
                color: #000 !important;
                height: 55px !important;
                width: 304px !important;
                border: 0;
                font-weight: 700;
            }

            .partner-page__proposal {
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }
        </style>
    @endpush
@endsection
