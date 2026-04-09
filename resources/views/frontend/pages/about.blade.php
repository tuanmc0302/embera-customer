@extends('frontend.layouts.app')

@section('title', 'Embera | Giới thiệu')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="uk-grid-large uk-flex-middle" uk-grid>
                <div class="uk-width-1-2@m">
                    <img src="{{ $hero['image'] }}" alt="{{ $hero['title'] }}" style="width: 100%; border-radius: 28px; box-shadow: 0 24px 60px rgba(23, 44, 85, 0.12);">
                </div>
                <div class="uk-width-1-2@m">
                    <div style="font-size: 1.65rem; line-height: 1.7; font-weight: 700; color: #474747; text-align: center;">
                        {{ $hero['excerpt'] }}
                    </div>
                </div>
            </div>

            <div class="uk-margin-xlarge-top">
                <ul class="uk-tab uk-flex-center" uk-tab="connect: #about-switcher;">
                    @foreach ($aboutSections as $section)
                        <li><a href="#">{{ $section['name'] }}</a></li>
                    @endforeach
                </ul>

                <ul id="about-switcher" class="uk-switcher uk-margin-large-top">
                    @foreach ($aboutSections as $section)
                        <li>
                            @if (!empty($section['values']))
                                <div class="uk-child-width-1-3@m uk-grid-medium" uk-grid>
                                    @foreach ($section['values'] as $value)
                                        <div>
                                            <article class="step-card">
                                                <h3 style="font-size: 1.3rem;">{{ $value['title'] }}</h3>
                                                <p>{{ $value['description'] }}</p>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="step-card">
                                    <p style="font-size: 1.05rem;">{{ $section['content'] }}</p>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
