@props([
    'areas' => [],
    'title' => null,
])

@php
    $isEnglish = app()->getLocale() === 'en';
    $labels = $isEnglish
        ? [
            'title' => 'Machine location list',
            'counter' => ':count locations',
            'empty' => 'No active machine locations yet.',
            'empty_filter' => 'No machine location matches the selected district.',
            'district' => 'District',
            'address' => 'Address',
            'deposit' => 'Deposit',
            'rental_fee' => 'Rental fee',
            'status' => 'Status',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'map_title' => 'Machine location map',
            'map_hint' => 'Select a machine location to view its position.',
            'directions' => 'Directions',
            'iframe_title' => 'Embera machine location map',
            'currency' => 'VND',
        ]
        : [
            'title' => 'Danh sách điểm máy',
            'counter' => ':count điểm máy',
            'empty' => 'Chưa có điểm máy đang hoạt động.',
            'empty_filter' => 'Không có điểm máy phù hợp với quận/huyện đã chọn.',
            'district' => 'Quận/huyện',
            'address' => 'Địa chỉ',
            'deposit' => 'Đặt cọc',
            'rental_fee' => 'Phí thuê',
            'status' => 'Trạng thái',
            'active' => 'Đang hoạt động',
            'inactive' => 'Tạm ngưng',
            'map_title' => 'Bản đồ điểm máy',
            'map_hint' => 'Chọn một điểm máy để xem vị trí.',
            'directions' => 'Chỉ đường',
            'iframe_title' => 'Bản đồ điểm máy Embera',
            'currency' => 'VNĐ',
        ];

    $shops = collect($areas)
        ->flatMap(fn ($province) => collect($province['districts'] ?? [])
            ->flatMap(fn ($district) => collect($district['shops'] ?? [])
                ->map(fn ($shop) => array_merge($shop, [
                    'province' => (string) ($province['province'] ?? ''),
                    'district' => (string) ($district['district'] ?? ''),
                ]))))
        ->values();
    $totalStations = $shops->count();
    $firstShop = $shops->first();
    $defaultQuery = $firstShop['name'] ?? 'Vietnam';
    $defaultMapUrl = isset($firstShop['lat'], $firstShop['lng'])
        ? 'https://maps.google.com/maps?q='.$firstShop['lat'].','.$firstShop['lng'].'&z=17&output=embed'
        : 'https://maps.google.com/maps?q='.rawurlencode($defaultQuery).'&z=6&output=embed';
    $defaultDirectionUrl = isset($firstShop['lat'], $firstShop['lng'])
        ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($firstShop['lat'].','.$firstShop['lng'])
        : 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($defaultQuery);
@endphp

<section class="home-machine-list uk-section">
    <div class="uk-container">
        <div class="home-machine-list__heading-wrap">
            <h2 class="home-machine-list__heading">{{ $title ?: $labels['title'] }}</h2>
            <span
                id="homeStationListCounter"
                class="home-machine-list__counter"
                data-template="{{ $labels['counter'] }}"
            >
                {{ str_replace(':count', number_format($totalStations), $labels['counter']) }}
            </span>
        </div>

        @if ($totalStations === 0)
            <div class="home-machine-list__empty">{{ $labels['empty'] }}</div>
        @else
            <div class="home-machine-list__layout">
                <div class="home-machine-list__list-column">
                    <div class="home-machine-list__filters">
                        <select id="homeStationDistrictFilter" class="home-machine-list__select">
                            <option value="">{{ $labels['district'] }}</option>
                        </select>
                    </div>

                    <div id="homeStationListEmptyFilter" class="home-machine-list__empty home-machine-list__empty--filter" hidden>
                        {{ $labels['empty_filter'] }}
                    </div>

                    <div class="home-machine-list__scroll">
                        <div class="home-machine-list__cards">
                            @foreach ($areas as $province)
                                <section class="home-machine-list__province-group" data-home-province-group>
                                    <div class="home-machine-list__province-head">
                                        <h3>{{ $province['province'] }}</h3>
                                        <span>{{ str_replace(':count', number_format((int) ($province['total'] ?? 0)), $labels['counter']) }}</span>
                                    </div>

                                    @foreach ($province['districts'] ?? [] as $district)
                                        <div class="home-machine-list__district-group" data-home-district-group>
                                            <h4 class="home-machine-list__district-title">{{ $district['district'] }}</h4>

                                            <div class="home-machine-list__district-cards">
                                                @foreach ($district['shops'] ?? [] as $shop)
                                                    @php
                                                        $shop = array_merge($shop, [
                                                            'province' => (string) ($province['province'] ?? ''),
                                                            'district' => (string) ($district['district'] ?? ''),
                                                        ]);
                                                        $query = $shop['name'] ?? '';
                                                        $mapUrl = isset($shop['lat'], $shop['lng'])
                                                            ? 'https://maps.google.com/maps?q='.$shop['lat'].','.$shop['lng'].'&z=17&output=embed'
                                                            : 'https://maps.google.com/maps?q='.rawurlencode($query).'&z=16&output=embed';
                                                        $directionUrl = isset($shop['lat'], $shop['lng'])
                                                            ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($shop['lat'].','.$shop['lng'])
                                                            : 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($query);
                                                        $deposit = is_numeric($shop['deposit'] ?? null) ? number_format((float) $shop['deposit'], 0, '.', ',') : '0';
                                                        $isActive = (bool) ($shop['is_active'] ?? true);
                                                    @endphp
                                                    <button
                                                        type="button"
                                                        class="home-machine-list__card-trigger"
                                                        data-map-url="{{ $mapUrl }}"
                                                        data-direction-url="{{ $directionUrl }}"
                                                        data-shop-name="{{ $shop['name'] }}"
                                                        data-shop-address="{{ $shop['address'] }}"
                                                        data-province="{{ $shop['province'] }}"
                                                        data-district="{{ $shop['district'] }}"
                                                        data-location-key="{{ $shop['district'] }}|||{{ $shop['province'] }}"
                                                    >
                                                        <article class="home-machine-list__card">
                                                            <h3 class="home-machine-list__card-title">{{ $shop['name'] }}</h3>
                                                            <p class="home-machine-list__card-line"><strong>{{ $labels['address'] }}:</strong> {{ $shop['address'] }}</p>
                                                            <p class="home-machine-list__card-line"><strong>{{ $labels['deposit'] }}:</strong> {{ $deposit }} {{ $labels['currency'] }}</p>
                                                            <p class="home-machine-list__card-line"><strong>{{ $labels['rental_fee'] }}:</strong> 10,000 {{ $labels['currency'] }}</p>
                                                            <p class="home-machine-list__card-line">
                                                                <strong>{{ $labels['status'] }}:</strong>
                                                                <span class="{{ $isActive ? 'home-machine-list__status-active' : 'home-machine-list__status-inactive' }}">
                                                                    {{ $isActive ? $labels['active'] : $labels['inactive'] }}
                                                                </span>
                                                            </p>
                                                        </article>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </section>
                            @endforeach
                        </div>
                    </div>
                </div>

                <aside class="home-machine-list__map">
                    <div class="home-machine-list__map-head">
                        <div class="home-machine-list__map-head-top">
                            <h3 id="homeStationMapTitle" class="home-machine-list__map-title">
                                {{ $firstShop['name'] ?? $labels['map_title'] }}
                            </h3>
                            <a
                                id="homeStationMapDirections"
                                class="home-machine-list__directions-btn"
                                href="{{ $defaultDirectionUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ $labels['directions'] }}
                            </a>
                        </div>
                        <p id="homeStationMapAddress" class="home-machine-list__map-address">
                            {{ $firstShop['address'] ?? $labels['map_hint'] }}
                        </p>
                    </div>
                    <div class="home-machine-list__map-frame-wrap">
                        <iframe
                            id="homeStationMapFrame"
                            class="home-machine-list__map-frame"
                            src="{{ $defaultMapUrl }}"
                            title="{{ $labels['iframe_title'] }}"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <style>
        .home-machine-list { background: #fff; }
        .home-machine-list__heading-wrap { display: flex; align-items: center; justify-content: center; gap: 18px; flex-wrap: wrap; margin-bottom: 34px; text-align: center; }
        .home-machine-list__heading { margin: 0; color: #172c55; font-size: clamp(32px, 4vw, 56px); font-weight: 800; line-height: 1.15; }
        .home-machine-list__counter { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 8px 18px; border-radius: 999px; background: #f0d53a; color: #172c55; font-size: 14px; font-weight: 800; line-height: 1; white-space: nowrap; }
        .home-machine-list__empty { padding: 20px; border: 1px solid #d7dce5; border-radius: 16px; color: #475569; font-size: 16px; }
        .home-machine-list__layout { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
        .home-machine-list__list-column { min-width: 0; margin-top: 8px; }
        .home-machine-list__filters { display: grid; grid-template-columns: 1fr; gap: 12px; margin-bottom: 14px; }
        .home-machine-list__select { width: 100%; height: 48px; border: 1px solid #d7dce5; border-radius: 12px; background: #fff; color: #172c55; font-size: 15px; font-weight: 600; padding: 0 12px; }
        .home-machine-list__filters .select2-container { width: 100% !important; }
        .home-machine-list__filters .select2-container--default .select2-selection--single { height: 48px; border: 1px solid #d7dce5; border-radius: 12px; padding: 0 12px; }
        .home-machine-list__filters .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 46px; color: #172c55; padding-left: 0; padding-right: 28px; }
        .home-machine-list__filters .select2-container--default .select2-selection--single .select2-selection__arrow { height: 46px; right: 10px; }
        .home-machine-list__filters .select2-container--default .select2-selection--single .select2-selection__clear { position: absolute; right: 30px; top: 50%; transform: translateY(-50%); margin: 0; width: 18px; height: 18px; border-radius: 999px; background: #eef4ff; color: #1d4588; font-size: 14px; font-weight: 700; line-height: 18px; text-align: center; }
        .home-machine-list__empty--filter { margin-bottom: 12px; }
        .home-machine-list__scroll { max-height: 660px; overflow: auto; padding-right: 8px; }
        .home-machine-list__cards { display: grid; gap: 18px; padding-top: 10px; }
        .home-machine-list__province-group { display: grid; gap: 12px; }
        .home-machine-list__province-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 14px; border-radius: 16px; background: #172c55; color: #fff; }
        .home-machine-list__province-head h3 { margin: 0; color: inherit; font-size: 20px; font-weight: 800; line-height: 1.3; }
        .home-machine-list__province-head span { color: rgba(255, 255, 255, .78); font-size: 13px; font-weight: 700; white-space: nowrap; }
        .home-machine-list__district-group { display: grid; gap: 10px; }
        .home-machine-list__district-title { margin: 0; padding: 0 4px; color: #1d4588; font-size: 16px; font-weight: 800; line-height: 1.4; }
        .home-machine-list__district-cards { display: grid; gap: 12px; }
        .home-machine-list__card-trigger { display: block; width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer; }
        .home-machine-list__card { padding: 16px; border: 1px solid #d7dce5; border-radius: 16px; background: #fff; box-shadow: 0 6px 18px rgba(23, 44, 85, 0.05); transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
        .home-machine-list__card-trigger:hover .home-machine-list__card,
        .home-machine-list__card-trigger.is-active .home-machine-list__card { border-color: #b8c7e6; box-shadow: 0 10px 20px rgba(23, 44, 85, 0.10); transform: translateY(-1px); }
        .home-machine-list__card-title { margin: 0 0 8px; color: #172c55; font-size: 18px; font-weight: 800; line-height: 1.4; }
        .home-machine-list__card-line { margin: 3px 0; color: #475569; font-size: 14px; line-height: 1.5; }
        .home-machine-list__status-active { color: #0f766e; font-weight: 800; }
        .home-machine-list__status-inactive { color: #b91c1c; font-weight: 800; }
        .home-machine-list__map { position: sticky; top: 110px; border: 1px solid #d7dce5; border-radius: 18px; background: #fff; box-shadow: 0 12px 30px rgba(23, 44, 85, 0.08); overflow: hidden; }
        .home-machine-list__map-head { padding: 16px 16px 12px; border-bottom: 1px solid #e2e8f0; }
        .home-machine-list__map-head-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .home-machine-list__map-title { margin: 0; color: #172c55; font-size: 20px; font-weight: 800; line-height: 1.35; }
        .home-machine-list__directions-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 8px 16px; border-radius: 999px; background: #f0d53a; color: #172c55; font-size: 13px; font-weight: 800; line-height: 1; text-decoration: none; box-shadow: 0 8px 18px rgba(240, 213, 58, 0.35); }
        .home-machine-list__map-address { margin: 6px 0 0; color: #64748b; font-size: 14px; line-height: 1.5; }
        .home-machine-list__map-frame-wrap { height: 600px; }
        .home-machine-list__map-frame { width: 100%; height: 100%; border: 0; }
        .home-machine-list__is-hidden { display: none !important; }

        @media (max-width: 959px) {
            .home-machine-list__layout { grid-template-columns: 1fr; }
            .home-machine-list__map { position: static; order: -1; }
            .home-machine-list__scroll { max-height: 560px; padding-right: 0; }
            .home-machine-list__map-frame-wrap { height: 380px; }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            const mapFrame = document.getElementById('homeStationMapFrame');
            const mapTitle = document.getElementById('homeStationMapTitle');
            const mapAddress = document.getElementById('homeStationMapAddress');
            const mapDirections = document.getElementById('homeStationMapDirections');
            const districtFilter = document.getElementById('homeStationDistrictFilter');
            const filterEmpty = document.getElementById('homeStationListEmptyFilter');
            const counterEl = document.getElementById('homeStationListCounter');
            const triggers = document.querySelectorAll('.home-machine-list__card-trigger');
            const provinceGroups = document.querySelectorAll('[data-home-province-group]');
            const districtGroups = document.querySelectorAll('[data-home-district-group]');

            if (!mapFrame || triggers.length === 0 || !districtFilter) {
                return;
            }

            const normalizeAreaText = (value) => String(value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\s+/g, '')
                .toLowerCase();

            const setDistrictOptions = () => {
                const districts = new Map();

                Array.from(triggers).forEach((trigger) => {
                    const district = trigger.getAttribute('data-district') || '';
                    const province = trigger.getAttribute('data-province') || '';
                    const key = trigger.getAttribute('data-location-key') || '';

                    if (district && province && key && !districts.has(key)) {
                        districts.set(key, `${district} - ${province}`);
                    }
                });

                districtFilter.innerHTML = `<option value="">${@json($labels['district'])}</option>`;

                districts.forEach((label, key) => {
                    const option = document.createElement('option');
                    option.value = key;
                    option.textContent = label;
                    districtFilter.appendChild(option);
                });
            };

            const initSelect2 = () => {
                if (!window.jQuery) {
                    return;
                }

                const $ = window.jQuery;

                if ($(districtFilter).hasClass('select2-hidden-accessible')) {
                    $(districtFilter).select2('destroy');
                }

                $(districtFilter).select2({
                    width: '100%',
                    placeholder: @json($labels['district']),
                    allowClear: true,
                });

                $(districtFilter).off('change.homeStation').on('change.homeStation', applyFilter);
            };

            const applyFilter = () => {
                const locationKey = normalizeAreaText(districtFilter.value || '');
                let visibleCount = 0;

                triggers.forEach((trigger) => {
                    const triggerLocationKey = normalizeAreaText(trigger.getAttribute('data-location-key') || '');
                    const visible = !locationKey || triggerLocationKey === locationKey;

                    trigger.classList.toggle('home-machine-list__is-hidden', !visible);

                    if (visible) {
                        visibleCount += 1;
                    }
                });

                districtGroups.forEach((group) => {
                    const hasVisibleCard = group.querySelector('.home-machine-list__card-trigger:not(.home-machine-list__is-hidden)');
                    group.classList.toggle('home-machine-list__is-hidden', !hasVisibleCard);
                });

                provinceGroups.forEach((group) => {
                    const hasVisibleDistrict = group.querySelector('[data-home-district-group]:not(.home-machine-list__is-hidden)');
                    group.classList.toggle('home-machine-list__is-hidden', !hasVisibleDistrict);
                });

                if (filterEmpty) {
                    filterEmpty.hidden = visibleCount > 0;
                }

                if (counterEl) {
                    const template = counterEl.getAttribute('data-template') || @json($labels['counter']);
                    const formattedCount = new Intl.NumberFormat(document.documentElement.lang || 'vi-VN').format(visibleCount);
                    counterEl.textContent = template.replace(':count', formattedCount);
                }
            };

            const selectCard = (trigger) => {
                const nextSrc = trigger.getAttribute('data-map-url');
                const nextDirectionUrl = trigger.getAttribute('data-direction-url');
                const nextTitle = trigger.getAttribute('data-shop-name') || '';
                const nextAddress = trigger.getAttribute('data-shop-address') || '';

                if (nextSrc) {
                    mapFrame.setAttribute('src', nextSrc);
                }
                if (nextDirectionUrl && mapDirections) {
                    mapDirections.setAttribute('href', nextDirectionUrl);
                }
                if (mapTitle) {
                    mapTitle.textContent = nextTitle || @json($labels['map_title']);
                }
                if (mapAddress) {
                    mapAddress.textContent = nextAddress || @json($labels['map_hint']);
                }

                triggers.forEach((item) => item.classList.remove('is-active'));
                trigger.classList.add('is-active');
            };

            triggers.forEach((trigger, index) => {
                trigger.addEventListener('click', () => selectCard(trigger));
                if (index === 0) {
                    trigger.classList.add('is-active');
                }
            });

            setDistrictOptions();
            initSelect2();
            applyFilter();
        });
    </script>
@endpush
