@extends('frontend.layouts.app')

@section('title', __('frontend.meta.news'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="news-container uk-section">
        <div class="uk-container">
            <div class="uk-grid uk-child-width-1-3@m" uk-grid>
                @forelse ($articles as $article)
                    @php
                        $articleUrl = $locale === 'en'
                            ? route('frontend.en.news.show', $article->slug)
                            : route('frontend.news.show', $article->slug);
                    @endphp
                    <div>
                        <div class="uk-cover-container uk-background-muted uk-background-norepeat uk-background-center-center uk-background-cover rounded-20">
                            <img src="{{ $article->thumbnail ?: asset('frontend/embera/assets/images/photo.jpg') }}" alt="{{ $article->title }}" loading="lazy" decoding="async" width="405" height="260" uk-cover>
                            <canvas width="405" height="260"></canvas>
                            <a class="uk-position-cover" href="{{ $articleUrl }}"></a>
                        </div>
                        <div class="uk-margin-small-top text-667085" style="font-size: 14px; line-height: 1.6;">
                            {{ $article->created_at?->format('d/m/Y H:i') }}
                            <span class="uk-margin-small-left uk-margin-small-right">•</span>
                            {{ app()->getLocale() === 'en' ? 'By' : 'Bởi' }} {{ $article->author_name ?: 'Embera' }}
                        </div>
                        <h3 style="margin-top: 12px; font-size: 18px; text-transform: uppercase; font-weight: 700; line-height: 1.55; color: #1d4588;">
                            <a href="{{ $articleUrl }}" style="color: inherit; text-decoration: none;">{{ $article->title }}</a>
                        </h3>
                        @if ($article->excerpt)
                            <p class="uk-margin-small-top text-414141 lh-160">{{ $article->excerpt }}</p>
                        @endif
                    </div>
                @empty
                    <div class="uk-width-1-1">
                        <p class="uk-text-center text-414141">{{ $locale === 'en' ? 'No published articles yet.' : 'Chưa có bài viết nào được xuất bản.' }}</p>
                    </div>
                @endforelse
            </div>

            @if ($articles->hasPages())
                <div class="uk-margin-large-top">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
