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
    <section class="news-detail-banner-static" style="background-image: linear-gradient(180deg, rgba(7, 18, 52, 0.30), rgba(7, 18, 52, 0.78)), url('{{ asset('frontend/embera/assets/images/banner-bg.png') }}');"></section>

    <section class="uk-section news-detail-page">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <article class="uk-width-3-4@l">
                    @if ($article->thumbnail)
                        <figure class="news-detail__thumb uk-margin-medium-bottom">
                            <img src="{{ $article->thumbnail }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                        </figure>
                    @endif

                    <div class="uk-margin-top uk-margin-medium-bottom text-1d4588 raleway-600 news-detail__meta">
                        {{ $article->created_at?->format('d/m/Y H:i') }}
                        <span class="uk-margin-small-left uk-margin-small-right">•</span>
                        {{ app()->getLocale() === 'en' ? 'By' : 'Bởi' }} {{ $article->author_name ?: 'Embera' }}
                        @if ($article->category)
                            <span class="uk-margin-small-left uk-margin-small-right">•</span>
                            {{ $article->category->name }}
                        @endif
                    </div>

                    @if ($article->excerpt)
                        <p class="fz-20 lh-160 text-414141">{{ $article->excerpt }}</p>
                    @endif

                    <div id="news-toc" class="uk-margin-large-top news-detail__toc hidden">
                        <div class="news-detail__toc-card">
                            <p class="news-detail__toc-title">{{ app()->getLocale() === 'en' ? 'Table of contents' : 'Mục lục bài viết' }}</p>
                            <nav id="news-toc-nav" class="news-detail__toc-nav"></nav>
                        </div>
                    </div>

                    <div class="uk-margin-large-top news-detail__content">
                        {!! $article->content !!}
                    </div>

                    @if (($relatedArticles ?? collect())->isNotEmpty())
                        <div class="uk-margin-xlarge-top">
                            <h2 class="raleway-700 text-1d4588" style="font-size: clamp(28px, 4vw, 36px); line-height: 1.2;">
                                {{ app()->getLocale() === 'en' ? 'Related articles' : 'Bài viết liên quan' }}
                            </h2>
                            <div class="uk-grid uk-child-width-1-3@m uk-margin-medium-top" uk-grid>
                                @foreach ($relatedArticles as $relatedArticle)
                                    @php
                                        $relatedUrl = app()->getLocale() === 'en'
                                            ? route('frontend.news.show', $relatedArticle->slug)
                                            : route('frontend.vi.news.show', $relatedArticle->slug);
                                    @endphp
                                    <div>
                                        <div class="uk-cover-container uk-background-muted rounded-20">
                                            <img src="{{ $relatedArticle->thumbnail ?: asset('frontend/embera/assets/images/photo.jpg') }}" alt="{{ $relatedArticle->title }}" loading="lazy" decoding="async" width="405" height="240" uk-cover>
                                            <canvas width="405" height="240"></canvas>
                                            <a href="{{ $relatedUrl }}" class="uk-position-cover"></a>
                                        </div>
                                        <p class="uk-margin-small-top text-667085" style="font-size: 14px; line-height: 1.6;">
                                            {{ $relatedArticle->created_at?->format('d/m/Y H:i') }}
                                        </p>
                                        <h3 class="uk-margin-small-top raleway-700 text-1d4588" style="font-size: 20px; line-height: 1.45;">
                                            <a href="{{ $relatedUrl }}" style="color: inherit; text-decoration: none;">{{ $relatedArticle->title }}</a>
                                        </h3>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="uk-margin-large-top">
                        @php
                            $backRoute = app()->getLocale() === 'en' ? route('frontend.news') : route('frontend.vi.news');
                        @endphp
                        <a href="{{ $backRoute }}" class="uk-button uk-button-default rounded-10">{{ app()->getLocale() === 'en' ? 'Back to article list' : 'Quay lại danh sách bài viết' }}</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .news-detail-banner-static {
                min-height: 320px;
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
            }
            [role="img"] {
                width: 20px;
                height: 20px;
            }

            .news-detail-page {
                padding-top: 60px;
            }

            .news-detail__thumb {
                margin-left: 0;
                margin-right: 0;
                border-radius: 18px;
                overflow: hidden;
                border: 1px solid #e2e8f0;
                box-shadow: 0 12px 30px rgba(23, 44, 85, 0.1);
            }

            .news-detail__thumb img {
                display: block;
                width: 100%;
                height: auto;
                object-fit: cover;
            }

            .news-detail__meta {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
                color: #1d4588;
                font-size: 15px;
                line-height: 1.6;
            }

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

            .news-detail__toc-card {
                border: 1px solid #dbe4f0;
                border-radius: 20px;
                background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
                padding: 24px 28px;
            }

            .news-detail__toc-title {
                margin: 0 0 14px;
                color: #1d4588;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: 0.18em;
                text-transform: uppercase;
            }

            .news-detail__toc-nav {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .news-detail__toc-link {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                color: #1d4588;
                font-size: 16px;
                font-weight: 600;
                line-height: 1.5;
                text-decoration: none;
                transition: color .2s ease;
            }

            .news-detail__toc-link::before {
                content: '';
                width: 8px;
                height: 8px;
                border-radius: 999px;
                background: #ffc83d;
                flex: 0 0 auto;
            }

            .news-detail__toc-link:hover {
                color: #ffc83d;
            }

            .news-detail__toc-link--h3 {
                padding-left: 18px;
                font-size: 15px;
                font-weight: 500;
            }

            .news-detail__toc-link--h4 {
                padding-left: 36px;
                font-size: 14px;
                font-weight: 500;
                color: #4b668f;
            }

            .news-detail__anchor {
                scroll-margin-top: 120px;
            }

            @media (max-width: 959px) {
                .news-detail-banner-static {
                    min-height: 240px;
                }

                .news-detail-page {
                    padding-top: 42px;
                }

                .news-detail__toc-card {
                    padding: 20px;
                }

                .news-detail__toc-link {
                    font-size: 15px;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script nonce="{{ $cspNonce ?? '' }}">
            document.addEventListener('DOMContentLoaded', function () {
                var content = document.querySelector('.news-detail__content');
                var tocWrapper = document.getElementById('news-toc');
                var tocNav = document.getElementById('news-toc-nav');

                if (!content || !tocWrapper || !tocNav) {
                    return;
                }

                var headings = content.querySelectorAll('h2, h3, h4');

                if (!headings.length) {
                    return;
                }

                var slugify = function (value) {
                    return value
                        .toLowerCase()
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .replace(/đ/g, 'd')
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '')
                        .replace(/-{2,}/g, '-');
                };

                var usedIds = {};

                headings.forEach(function (heading, index) {
                    var text = (heading.textContent || '').trim();

                    if (!text) {
                        return;
                    }

                    var baseId = slugify(text) || 'section-' + (index + 1);
                    var finalId = baseId;
                    var suffix = 1;

                    while (document.getElementById(finalId) || usedIds[finalId]) {
                        finalId = baseId + '-' + suffix;
                        suffix++;
                    }

                    usedIds[finalId] = true;
                    heading.id = finalId;
                    heading.classList.add('news-detail__anchor');

                    var link = document.createElement('a');
                    link.href = '#' + finalId;
                    link.className = 'news-detail__toc-link news-detail__toc-link--' + heading.tagName.toLowerCase();
                    link.textContent = text;
                    tocNav.appendChild(link);
                });

                tocWrapper.classList.remove('hidden');
            });
        </script>
    @endpush
@endsection
