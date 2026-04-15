@extends('frontend.layouts.app')

@section('title', __('frontend.meta.about'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="about-page uk-section">
        <div class="uk-container">
            <div class="about-page__intro">
                <div class="about-page__intro-media">
                    <img src="{{ $hero['image'] }}" alt="{{ $hero['title'] }}" width="640" height="360" loading="lazy" decoding="async">
                </div>
                <div class="about-page__intro-content">
                    <span class="about-page__eyebrow">{{ app()->getLocale() === 'en' ? 'About Embera' : 'Về Embera' }}</span>
                    <h2>{{ $hero['title'] }}</h2>
                    <p>{{ $hero['excerpt'] }}</p>
                </div>
            </div>

            <div class="about-page__sections">
                @foreach ($aboutSections as $index => $section)
                    <article class="about-page__section">
                        <div class="about-page__section-index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="about-page__section-body">
                            <h3>{{ $section['name'] }}</h3>

                            @if (!empty($section['values']))
                                <div class="about-page__values">
                                    @foreach ($section['values'] as $value)
                                        <div class="about-page__value-card">
                                            <h4>{{ $value['title'] }}</h4>
                                            <p>{{ $value['description'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                @php
                                    $sectionContent = (string) ($section['content'] ?? '');
                                @endphp

                                @if ($sectionContent !== strip_tags($sectionContent))
                                    <div class="about-page__rich-content">{!! $sectionContent !!}</div>
                                @else
                                    @foreach (preg_split("/\r\n|\r|\n/", $sectionContent) as $line)
                                        @if (trim($line) !== '')
                                            <p>{{ $line }}</p>
                                        @endif
                                    @endforeach
                                @endif
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .about-page {
            background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
        }

        .about-page__intro {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr);
            gap: 42px;
            align-items: center;
            margin-bottom: 56px;
        }

        .about-page__intro-media {
            overflow: hidden;
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(23, 44, 85, .12);
        }

        .about-page__intro-media img {
            display: block;
            width: 100%;
            height: auto;
        }

        .about-page__intro-content {
            padding: 34px;
            border: 1px solid #dce6f5;
            border-radius: 28px;
            background: rgba(255, 255, 255, .86);
            box-shadow: 0 18px 44px rgba(23, 44, 85, .08);
        }

        .about-page__eyebrow {
            display: inline-flex;
            margin-bottom: 14px;
            color: #1d4588;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .about-page__intro-content h2 {
            margin: 0 0 16px;
            color: #172c55;
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 800;
            line-height: 1.12;
        }

        .about-page__intro-content p {
            margin: 0;
            color: #475569;
            font-size: 18px;
            line-height: 1.75;
        }

        .about-page__sections {
            display: grid;
            gap: 22px;
        }

        .about-page__section {
            display: grid;
            grid-template-columns: 92px minmax(0, 1fr);
            gap: 22px;
            padding: 28px;
            border: 1px solid #dce6f5;
            border-radius: 26px;
            background: #fff;
            box-shadow: 0 14px 34px rgba(23, 44, 85, .07);
        }

        .about-page__section-index {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            border-radius: 24px;
            background: #f0d53a;
            color: #172c55;
            font-size: 22px;
            font-weight: 900;
        }

        .about-page__section-body h3 {
            margin: 0 0 14px;
            color: #172c55;
            font-size: clamp(24px, 3vw, 36px);
            font-weight: 800;
            line-height: 1.2;
        }

        .about-page__section-body p {
            margin: 0 0 12px;
            color: #475569;
            font-size: 17px;
            line-height: 1.75;
        }

        .about-page__section-body p:last-child {
            margin-bottom: 0;
        }

        .about-page__rich-content ul {
            margin: 12px 0 18px 22px;
            color: #475569;
            font-size: 17px;
            line-height: 1.75;
        }

        .about-page__rich-content li + li {
            margin-top: 6px;
        }

        .about-page__rich-content strong {
            color: #172c55;
            font-weight: 800;
        }

        .about-page__values {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .about-page__value-card {
            padding: 18px;
            border-radius: 18px;
            background: #f8fbff;
            border: 1px solid #e4ecf7;
        }

        .about-page__value-card h4 {
            margin: 0 0 8px;
            color: #1d4588;
            font-size: 18px;
            font-weight: 800;
        }

        .about-page__value-card p {
            font-size: 15px;
            line-height: 1.65;
        }

        @media (max-width: 959px) {
            .about-page__intro,
            .about-page__section {
                grid-template-columns: 1fr;
            }

            .about-page__intro {
                gap: 24px;
                margin-bottom: 34px;
            }

            .about-page__section {
                padding: 22px;
            }

            .about-page__values {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
