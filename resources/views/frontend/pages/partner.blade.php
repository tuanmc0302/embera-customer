@extends('frontend.layouts.app')

@section('title', 'Embera | Đối tác')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-2-3@l">
                    <div class="step-card">
                        <p style="font-size: 1.1rem;">{{ $intro }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-shell" style="background: linear-gradient(90deg, #e9e22e 0%, #fcc14c 100%);">
        <div class="uk-container">
            <h2 class="section-title" style="color: #000;">Lợi ích hợp tác cùng Embera</h2>

            <div class="uk-child-width-1-3@l uk-grid-large uk-margin-large-top" uk-grid>
                @foreach ($benefits as $benefit)
                    <div>
                        <article class="station-card">
                            <div class="station-media" style="min-height: 160px;">
                                <img src="{{ asset('frontend/embera/assets/images/Isolation_Mode.png') }}" alt="{{ $benefit['title'] }}" style="width: 88px;">
                            </div>
                            <div class="station-body" style="background: #172c55; color: #fff;">
                                <h3 style="color: #fff;">{{ $benefit['title'] }}</h3>
                                <p style="color: rgba(255,255,255,0.86);">{{ $benefit['description'] }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="uk-text-center uk-margin-xlarge-top">
                <img src="{{ $openLetterImage }}" alt="Thư ngỏ hợp tác" style="max-width: 100%; border-radius: 24px; box-shadow: 0 24px 60px rgba(23,44,85,0.18);">
            </div>
        </div>
    </section>
@endsection
