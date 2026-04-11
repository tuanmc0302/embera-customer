@extends('frontend.layouts.app')

@section('title', __('frontend.meta.service'))

@section('content')
    <section style="background: linear-gradient(90deg, #E9E22E 0%, #FCC14C 100%);">
        <div style="background: url('{{ $hero['background'] }}') no-repeat center top; background-size: cover; padding: 100px 0; position: relative;">
            <div class="uk-container">
                <div class="uk-grid-large uk-flex-middle" uk-grid>
                    <div class="uk-width-1-2@m">
                        <h2 style="font-size: 38px; font-weight: 700; line-height: 1.4; color: #fff; margin: 0;">{{ $hero['title'] }}</h2>
                    </div>
                </div>
            </div>

            <img src="{{ $hero['pinImage'] }}" alt="Pin Embera" width="700" height="700" loading="lazy" decoding="async" style="width: 700px; max-width: 100%; position: absolute; bottom: -205px; right: 60px;">
        </div>

        <div class="uk-container uk-section-small" style="margin-top: 100px;">
            <div class="uk-grid-medium uk-child-width-1-2@m" uk-grid>
                @foreach ($cards as $index => $card)
                    <div style="{{ $index === 1 ? 'margin-top: 140px;' : '' }}">
                        <img src="{{ $card }}" alt="{{ __('frontend.pages.service.image_alt') }}" width="640" height="420" loading="lazy" decoding="async" style="border-radius: 20px; width: 100%; height: auto; max-width: 100%;">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
