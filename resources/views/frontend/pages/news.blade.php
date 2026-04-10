@extends('frontend.layouts.app')

@section('title', __('frontend.meta.news'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="news-container uk-section">
        <div class="uk-container">
            <div class="uk-grid uk-child-width-1-3@m" uk-grid>
                @foreach ($articles as $article)
                    <div>
                        <div class="uk-cover-container uk-background-muted uk-background-norepeat uk-background-center-center uk-background-cover">
                            <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" uk-cover>
                            <canvas width="405" height="260"></canvas>
                            <a class="uk-position-cover" href="{{ $article['href'] }}"></a>
                        </div>
                        <h3 style="margin-top: 12px; font-size: 18px; text-transform: uppercase; font-weight: 700; line-height: 1.55; color: #1d4588;">
                            <a href="{{ $article['href'] }}" style="color: inherit; text-decoration: none;">{{ $article['title'] }}</a>
                        </h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
