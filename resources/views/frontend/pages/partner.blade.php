@extends('frontend.layouts.app')

@section('title', __('frontend.meta.partner'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <div class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-auto">
                    <div class="partner-page__content width-842">
                        {!! nl2br(e($intro)) !!}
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
                                <img src="{{ asset('frontend/embera/assets/images/Isolation_Mode.png') }}" alt="{{ $benefit['title'] }}">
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
            .partner-page__content {
                max-width: 842px;
                color: #474747;
                font-size: 16px;
                line-height: 1.8;
            }

            .partner-page__content p {
                margin: 0;
            }

            .partner-page__content p + p {
                margin-top: 1rem;
            }

            .partner__item__box {
                padding: 22px;
            }

            .partner__item:nth-child(3n + 1) .partner__item__box {
                background-color: #f3c149 !important;
            }

            .partner__item:nth-child(3n + 2) .partner__item__box {
                background: linear-gradient(180deg, #2a5eab 17.86%, #172c55 96.71%);
            }

            .partner__item:nth-child(3n) .partner__item__box {
                background: linear-gradient(90deg, #2a5eab -1.54%, #68ccea 98.46%);
            }

            .partner__item:nth-child(3n + 1) .partner__item__title,
            .partner__item:nth-child(3n + 1) .partner__item__desc {
                color: #172c55 !important;
            }

            .partner__item__title {
                margin: 0 0 12px;
            }

            .partner-page__proposal {
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }

            @media (max-width: 959px) {
                .partner__item__title {
                    font-size: 30px !important;
                }
            }
        </style>
    @endpush
@endsection
