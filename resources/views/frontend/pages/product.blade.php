@extends('frontend.layouts.app')

@section('title', 'Embera | Sản phẩm')

@section('content')
    <section style="position: relative; overflow: hidden; background: linear-gradient(90deg, #e9e22e 0%, #fcc14c 100%);">
        <div style="background: url('{{ $hero['background'] }}') center top / cover no-repeat;">
            <div class="uk-container" style="padding: 110px 0 240px; position: relative;">
                <div class="uk-grid-large uk-flex-middle" uk-grid>
                    <div class="uk-width-1-2@m">
                        <h1 style="margin: 0; color: white; font-size: clamp(2.4rem, 5vw, 4rem); line-height: 1.2; font-weight: 700;">
                            Tiên phong công nghệ sạc<br>
                            <span style="color: #fcc04c; font-size: clamp(2.8rem, 5vw, 4.5rem);">USB-Type C hai chiều</span>
                        </h1>
                        <p style="margin-top: 16px; color: white; font-size: 1.1rem; font-weight: 700;">{{ $hero['subtitle'] }}</p>
                        <ul style="margin: 20px 0 0; padding-left: 18px; color: white; line-height: 1.8;">
                            <li>Dung lượng 7500 mAh</li>
                            <li>Sạc đầy 70% chỉ trong 30 phút</li>
                        </ul>
                    </div>
                </div>

                <img src="{{ $hero['catImage'] }}" alt="Mascot" style="position: absolute; bottom: -180px; left: 280px; width: 460px; max-width: 40vw; z-index: 2;">
                <img src="{{ $hero['pinImage'] }}" alt="Pin Embera" style="position: absolute; top: 0; right: 100px; width: 620px; max-width: 48vw; z-index: 1;">
            </div>
        </div>
    </section>

    <section class="section-shell" style="background: linear-gradient(180deg, #fff8df 0%, #fffdf7 100%);">
        <div class="uk-container">
            <h2 class="section-title">Thiết kế trạm sạc đa dạng</h2>
            <div class="uk-child-width-1-3@l uk-child-width-1-2@s station-grid" uk-grid>
                @foreach ($stationDesigns as $station)
                    <div>
                        <article class="station-card">
                            <div class="station-media">
                                <img src="{{ $station['image'] }}" alt="{{ $station['title'] }}">
                            </div>
                            <div class="station-body">
                                <h3>{{ $station['title'] }}</h3>
                                <p style="margin-top: -6px; font-weight: 700; color: #d79e25;">{{ $station['subtitle'] }}</p>
                                <ul class="station-specs">
                                    @foreach ($station['specs'] as $label => $value)
                                        <li>
                                            <span>{{ $label }}</span>
                                            <strong>{{ $value }}</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
