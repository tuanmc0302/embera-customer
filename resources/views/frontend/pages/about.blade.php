@extends('frontend.layouts.app')

@section('title', __('frontend.meta.about'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center uk-flex-middle" uk-grid>
                <div>
                    <img src="{{ $hero['image'] }}" alt="{{ $hero['title'] }}" width="640" height="360" loading="lazy" decoding="async">
                </div>
                <div>
                    <div class="about__quote" style="max-width: 461px; font-size: 36px; font-weight: 700; line-height: 1.35; color: #474747; text-align: center;">
                        {{ $hero['excerpt'] }}
                    </div>
                </div>
            </div>

            <ul class="uk-flex-center about__tab item-52-r" uk-tab="connect: #about-switcher;">
                @foreach ($aboutSections as $section)
                    <li><a href="#">{{ $section['name'] }}</a></li>
                @endforeach
            </ul>

            <div id="about-switcher" class="uk-switcher raleway-500 item-52-r uk-margin-top">
                @foreach ($aboutSections as $section)
                    <div>
                        @if (!empty($section['values']))
                            <div class="uk-grid-match uk-child-width-1-3@m uk-grid-small" uk-grid>
                                @foreach ($section['values'] as $value)
                                    <div class="core-value-item uk-flex uk-flex-column uk-flex-top uk-height-1-1">
                                        <h4 class="uk-text-bold uk-margin-small-bottom">{{ $value['title'] }}</h4>
                                        <div class="uk-margin-remove-top">{{ $value['description'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div>{!! nl2br(e($section['content'])) !!}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .core-value-item h4 {
            margin-bottom: 6px;
            font-size: 18px;
            font-weight: 600;
        }

        .core-value-item div {
            margin-top: 0;
            color: #555;
            line-height: 1.6;
        }

        .about__tab + .uk-switcher p {
            margin: 0 -13px 20px 0;
        }
    </style>
@endpush
