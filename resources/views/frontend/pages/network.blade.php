@extends('frontend.layouts.app')

@section('title', 'Embera | Mạng lưới')

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="section-shell">
        <div class="uk-container">
            <div class="network-panel">
                <div class="uk-grid-collapse uk-child-width-1-2@l" uk-grid>
                    <div class="network-map"></div>
                    <div class="network-copy">
                        <h3>Mạng lưới trạm sạc Embera</h3>
                        <p>
                            Theme WordPress cũ dùng bản đồ, GeoJSON và API riêng để lọc trạm sạc. Trong Laravel tôi đã chuyển phần frontend và chừa sẵn khối này để nối tiếp API sau.
                        </p>

                        <div class="network-metrics">
                            @foreach ($networkStats as $stat)
                                <div>
                                    <strong>{{ $stat['value'] }}</strong>
                                    <span>{{ $stat['label'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="uk-margin-large-top">
                            <h4 style="margin-bottom: 14px; font-size: 1.1rem; font-weight: 800; color: #172c55;">Khu vực ưu tiên mở rộng</h4>
                            <div class="uk-grid-small uk-child-width-1-2@s" uk-grid>
                                @foreach ($cities as $city)
                                    <div>
                                        <div style="padding: 14px 16px; border-radius: 16px; background: rgba(255,255,255,0.82); border: 1px solid rgba(23,44,85,0.08);">
                                            {{ $city }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
