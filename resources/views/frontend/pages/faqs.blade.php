@extends('frontend.layouts.app')

@section('title', 'Embera | FAQs')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-3-5@l">
                    @foreach ($faqGroups as $group)
                        <div class="uk-margin-large-bottom">
                            <h2 style="margin-bottom: 22px; text-align: center; color: #0056b3; font-size: 2rem; font-weight: 800;">{{ $group['title'] }}</h2>
                            <ul uk-accordion="multiple: true">
                                @foreach ($group['items'] as $item)
                                    <li>
                                        <a class="uk-accordion-title" href="#" style="font-size: 18px; font-weight: 700; color: #222; background: #f7f7f7; padding: 15px 20px; border-radius: 10px;">
                                            {{ $item['question'] }}
                                        </a>
                                        <div class="uk-accordion-content" style="padding: 18px 20px; background: #fff; border-radius: 0 0 10px 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                            <p>{{ $item['answer'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
