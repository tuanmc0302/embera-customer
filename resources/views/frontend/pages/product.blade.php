@extends('frontend.layouts.app')

@section('title', __('frontend.meta.product'))

@section('content')
    <section>
        <div class="product-hero" style="background: url('{{ $hero['background'] }}') no-repeat center top; background-size: cover; padding: 140px 0 100px; position: relative; overflow: visible;">
            <div class="uk-container">
                <div class="uk-grid-large uk-flex-middle" uk-grid>
                    <div class="uk-width-1-2@m">
                        <h1 style="color: #fff; font-size: 40px; font-weight: 700; line-height: 1.4; margin: 0;">
                            {{ $hero['title'] }}<br>
                            <span style="color: #FCC04C; font-size: 50px;">{{ $hero['highlight'] }}</span>
                        </h1>
                        <p style="color: #fff; font-size: 20px; font-weight: 700; line-height: 1.4; margin-top: 5px;">{{ $hero['subtitle'] }}</p>
                        <ul style="color: #fff; font-size: 12px; line-height: 1.6; margin-top: 10px; list-style: none; padding: 0;">
                            @foreach ($hero['features'] as $feature)
                                <li>&bull; {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <img src="{{ $hero['catImage'] }}" alt="Mascot" width="520" height="520" loading="lazy" decoding="async" style="position: absolute; bottom: -250px; left: 320px; width: 520px; z-index: 3; pointer-events: none;">
            <img src="{{ $hero['pinImage'] }}" alt="Pin Embera" width="680" height="680" loading="lazy" decoding="async" style="position: absolute; top: -5px; right: 138px; width: 680px; max-width: 100%; z-index: 2; pointer-events: none;">
        </div>
        <div style="background: linear-gradient(90deg, #E9E22E 0%, #FCC14C 100%); height: 180px; position: relative; z-index: 1;"></div>
    </section>

    <x-frontend.home.station-designs :stations="$stationDesigns" />
@endsection
