@extends('frontend.layouts.app')

@section('title', __('frontend.meta.faqs'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="uk-section faq-section">
        <div class="uk-container">
            <div class="uk-flex-center" uk-grid>
                <div class="uk-width-3-5@l">
                    @foreach ($faqGroups as $group)
                        <h3 class="uk-text-center" style="margin-bottom: 20px; font-weight: 700; color: #0056b3;">{{ $group['title'] }}</h3>
                        <ul uk-accordion="multiple: true">
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a class="uk-accordion-title" href="#">{{ $item['question'] }}</a>
                                    <div class="uk-accordion-content">
                                        @foreach (preg_split("/\r\n|\r|\n/", (string) $item['answer']) as $line)
                                            @if (trim($line) !== '')
                                                <p style="margin: 0 0 10px;">{{ $line }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .faq-section h3 {
            margin-bottom: 20px;
            font-weight: 700;
            color: #0056b3;
        }

        .faq-section .uk-accordion-title {
            font-size: 18px;
            font-weight: 600;
            color: #222;
            background: #f7f7f7;
            padding: 15px 20px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .faq-section .uk-accordion-title:hover {
            background: #e0f3ff;
        }

        .faq-section .uk-accordion-content {
            padding: 15px 20px;
            background: #fff;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-bottom: 10px;
        }

        .faq-section .uk-accordion-content p:last-child {
            margin-bottom: 0 !important;
        }
    </style>
@endpush
