@extends('frontend.layouts.app')

@section('title', 'Embera | Dịch vụ')

@section('content')
    <section style="background: linear-gradient(90deg, #e9e22e 0%, #fcc14c 100%); overflow: hidden;">
        <div style="background: url('{{ $hero['background'] }}') center top / cover no-repeat; position: relative;">
            <div class="uk-container" style="padding: 100px 0 150px;">
                <div class="uk-width-1-2@m">
                    <h1 style="margin: 0; font-size: clamp(2.1rem, 5vw, 3.5rem); line-height: 1.35; color: white; font-weight: 700;">{{ $hero['title'] }}</h1>
                </div>
                <img src="{{ $hero['pinImage'] }}" alt="Pin Embera" style="position: absolute; bottom: -160px; right: 50px; width: 620px; max-width: 46vw;">
            </div>
        </div>

        <div class="uk-container section-shell" style="padding-top: 60px;">
            <div class="uk-child-width-1-2@m uk-grid-large" uk-grid>
                @foreach ($cards as $card)
                    <div>
                        <img src="{{ $card }}" alt="Dịch vụ Embera" style="width: 100%; border-radius: 26px;">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
