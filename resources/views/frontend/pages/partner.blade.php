@extends('frontend.layouts.app')

@section('title', 'Embera | Đối tác')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-auto">
                    <div style="max-width: 842px; line-height: 1.8; color: #474747;">
                        {{ $intro }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="uk-section" style="background: linear-gradient(90deg, #E9E22E 0%, #FCC14C 100%);">
        <div class="uk-container">
            <h2 class="uk-text-center" style="font-size: 64px; font-weight: 700; color: #000;">
                {{ $benefitsTitle }}
            </h2>

            <div class="uk-child-width-1-3@l uk-margin-medium-top" uk-grid>
                @foreach ($benefits as $benefit)
                    <div class="partner__item">
                        <div class="uk-card uk-card-default rounded-20 uk-overflow-hidden">
                            <div class="uk-padding-small">
                                <img src="{{ asset('frontend/embera/assets/images/Isolation_Mode.png') }}" alt="{{ $benefit['title'] }}">
                            </div>
                            <div class="uk-padding-small uk-light" style="background: #172c55; min-height: 100%;">
                                <h3 style="font-size: 40px; font-weight: 800; line-height: 1.17; margin-bottom: 12px;">
                                    {{ $benefit['title'] }}
                                </h3>
                                <div style="font-size: 16px; font-weight: 600; line-height: 1.5;">
                                    {{ $benefit['description'] }}
                                </div>
                            </div>
                            <div class="uk-padding-small"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="uk-text-center uk-margin-large">
                <img src="{{ $openLetterImage }}" alt="Thư ngỏ" class="uk-border-rounded uk-box-shadow-medium" style="max-width: 100%; height: auto;">
            </div>
        </div>
    </section>
@endsection
