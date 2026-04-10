@extends('frontend.layouts.app')

@section('title', $article->meta_title ?: $article->title)
@section('meta_title', $article->meta_title ?: $article->title)
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('meta_keywords', $article->meta_keywords ?: '')
@section('og_title', $article->og_title ?: ($article->meta_title ?: $article->title))
@section('og_description', $article->og_description ?: ($article->meta_description ?: $article->excerpt))
@section('og_image', $article->og_image ?: ($article->thumbnail ?: ''))
@section('canonical_url', $article->canonical_url ?: $canonicalUrl)
@section('robots', $article->robots ?: 'index,follow')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <article class="uk-width-3-4@l">
                    <div class="uk-margin-bottom text-1d4588 raleway-600">
                        {{ optional($article->published_at)->format('d/m/Y H:i') }}
                    </div>

                    @if ($article->thumbnail)
                        <div class="uk-margin-medium-bottom uk-cover-container uk-background-muted rounded-20">
                            <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" loading="lazy" decoding="async" uk-cover>
                            <canvas width="1000" height="520"></canvas>
                        </div>
                    @endif

                    <h1 class="raleway-700 text-1d4588" style="font-size: clamp(32px, 5vw, 48px); line-height: 1.2;">
                        {{ $article->title }}
                    </h1>

                    @if ($article->excerpt)
                        <p class="uk-margin-medium-top fz-20 lh-160 text-414141">{{ $article->excerpt }}</p>
                    @endif

                    <div class="uk-margin-large-top news-detail__content">
                        {!! $article->content !!}
                    </div>

                    <div class="uk-margin-large-top">
                        @php
                            $backRoute = app()->getLocale() === 'en' ? route('frontend.en.news') : route('frontend.news');
                        @endphp
                        <a href="{{ $backRoute }}" class="uk-button uk-button-default rounded-10">{{ app()->getLocale() === 'en' ? 'Back to article list' : 'Quay lại danh sách bài viết' }}</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .news-detail__content {
                color: #414141;
                line-height: 1.75;
                font-size: 18px;
            }

            .news-detail__content img {
                max-width: 100%;
                height: auto;
                border-radius: 16px;
            }

            .news-detail__content h2,
            .news-detail__content h3,
            .news-detail__content h4 {
                margin: 1.5em 0 .75em;
                color: #1d4588;
                font-weight: 700;
            }

            .news-detail__content p {
                margin: 0 0 1em;
            }
        </style>
    @endpush
@endsection
