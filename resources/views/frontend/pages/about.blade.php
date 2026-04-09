@extends('frontend.layouts.app')

@section('title', 'Embera | Giới thiệu')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center uk-flex-middle" uk-grid>
                <div class="uk-width-auto@m">
                    <img src="{{ $hero['image'] }}" alt="{{ $hero['title'] }}">
                </div>
                <div class="uk-width-auto@m">
                    <div style="max-width: 461px; font-size: 36px; font-weight: 700; line-height: 1.35; color: #474747; text-align: center;">
                        {{ $hero['excerpt'] }}
                    </div>
                </div>
            </div>

            <ul class="uk-flex-center about__tab" uk-tab="connect: #about-switcher;">
                @foreach ($aboutSections as $section)
                    <li><a href="#">{{ $section['name'] }}</a></li>
                @endforeach
            </ul>

            <div id="about-switcher" class="uk-switcher uk-margin-top" style="max-width: 1040px; margin-inline: auto;">
                @foreach ($aboutSections as $section)
                    <div>
                        @if (!empty($section['values']))
                            <div class="uk-grid-small uk-grid-match uk-child-width-1-3@m" uk-grid>
                                @foreach ($section['values'] as $value)
                                    <div class="uk-flex uk-flex-column uk-flex-top uk-height-1-1">
                                        <h4 style="margin-bottom: 6px; font-size: 18px; font-weight: 600;">
                                            {{ $value['title'] }}
                                        </h4>
                                        <div style="margin-top: 0; color: #555; line-height: 1.6;">
                                            {{ $value['description'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="line-height: 1.7; color: #474747;">
                                {{ $section['content'] }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
