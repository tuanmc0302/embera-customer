@extends('frontend.layouts.app')

@section('title', 'Embera | Hỗ trợ')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="uk-child-width-1-3@m uk-grid-large uk-flex-center" uk-grid>
                @foreach ($supports as $support)
                    <div>
                        <a href="{{ $support['href'] }}" target="_blank" rel="noopener" class="station-card" style="display: block; text-decoration: none;">
                            <div class="station-media" style="min-height: 220px;">
                                <img src="{{ $support['image'] }}" alt="{{ $support['title'] }}" style="width: 92px;">
                            </div>
                            <div class="station-body">
                                <h3 style="margin-bottom: 0; text-align: center;">{{ $support['title'] }}</h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
