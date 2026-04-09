@extends('frontend.layouts.app')

@section('title', 'Embera | Tin tức')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="uk-child-width-1-3@m uk-grid-large" uk-grid>
                @foreach ($articles as $article)
                    <div>
                        <article class="station-card">
                            <div class="uk-cover-container">
                                <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" uk-cover>
                                <canvas width="405" height="260"></canvas>
                            </div>
                            <div class="station-body">
                                <h3 style="font-size: 1.2rem; margin-bottom: 0;">{{ $article['title'] }}</h3>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
