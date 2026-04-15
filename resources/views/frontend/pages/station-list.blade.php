@extends('frontend.layouts.app')

@section('title', __('frontend.meta.station_list'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    @php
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
        $defaultQuery = $firstShop['name'] ?? 'Việt Nam';
        $defaultMapUrl = isset($firstShop['lat'], $firstShop['lng'])
            ? 'https://maps.google.com/maps?q='.$firstShop['lat'].','.$firstShop['lng'].'&z=17&output=embed'
            : 'https://maps.google.com/maps?q='.rawurlencode($defaultQuery).'&z=6&output=embed';
        $defaultDirectionUrl = isset($firstShop['lat'], $firstShop['lng'])
            ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($firstShop['lat'].','.$firstShop['lng'])
            : 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($defaultQuery);
    @endphp

    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom station-list__heading-wrap">
                <h2 class="station-list__heading uk-margin-remove">{{ __('frontend.pages.station_list.heading') }}</h2>
                <span
                    id="stationListCounter"
                    class="station-list__counter"
                    data-template="{{ __('frontend.pages.station_list.station_count') }}"
                >
                    {{ trans_choice('frontend.pages.station_list.station_count', $totalStations, ['count' => $totalStations]) }}
                </span>
            </div>

            @if ($totalStations === 0)
                <div class="station-list__empty">{{ __('frontend.pages.station_list.empty') }}</div>
            @else
                <div class="station-list__layout">
                    <div class="station-list__list-column">
                        <div class="station-list__filters">
                            <select id="stationProvinceFilter" class="station-list__select">
                                <option value="">{{ __('frontend.home.network.province') }}</option>
                            </select>
                            <select id="stationDistrictFilter" class="station-list__select">
                                <option value="">{{ __('frontend.home.network.district') }}</option>
                            </select>
                        </div>
                        <div id="stationListEmptyFilter" class="station-list__empty station-list__empty--filter" hidden>
                            {{ __('frontend.pages.station_list.empty') }}
                        </div>
                        <div class="station-list__list">
                            <div class="station-list__cards">
                                @foreach ($shops as $shop)
                                    @php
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
                                        class="station-list__card-trigger"
                                        data-map-url="{{ $mapUrl }}"
                                        data-direction-url="{{ $directionUrl }}"
                                        data-shop-name="{{ $shop['name'] }}"
                                        data-shop-address="{{ $shop['address'] }}"
                                        data-province="{{ $shop['province'] }}"
                                        data-district="{{ $shop['district'] }}"
                                    >
                                        <article class="station-list__card">
                                            <h3 class="station-list__card-title">{{ $shop['name'] }}</h3>
                                            <p class="station-list__card-line"><strong>Địa chỉ:</strong> {{ $shop['address'] }}</p>
                                            <p class="station-list__card-line"><strong>Đặt cọc:</strong> {{ $deposit }} VNĐ</p>
                                            <p class="station-list__card-line"><strong>Phí thuê:</strong> 10,000 VNĐ</p>
                                            <p class="station-list__card-line">
                                                <strong>Trạng thái:</strong>
                                                <span class="{{ $isActive ? 'station-list__status-active' : 'station-list__status-inactive' }}">
                                                    {{ $isActive ? 'Đang hoạt động' : 'Tạm ngưng' }}
                                                </span>
                                            </p>
                                        </article>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <aside class="station-list__map">
                        <div class="station-list__map-head">
                            <div class="station-list__map-head-top">
                                <h3 id="stationMapTitle" class="station-list__map-title">{{ $firstShop['name'] ?? __('frontend.pages.station_list.map_title') }}</h3>
                                <a
                                    id="stationMapDirections"
                                    class="station-list__directions-btn"
                                    href="{{ $defaultDirectionUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    {{ __('frontend.pages.station_list.directions') }}
                                </a>
                            </div>
                            <p id="stationMapAddress" class="station-list__map-address">{{ $firstShop['address'] ?? __('frontend.pages.station_list.map_hint') }}</p>
                        </div>
                        <div class="station-list__map-frame-wrap">
                            <iframe
                                id="stationMapFrame"
                                class="station-list__map-frame"
                                src="{{ $defaultMapUrl }}"
                                title="{{ __('frontend.pages.station_list.map_title') }}"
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
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <style>
        .frontend-page-banner__content { text-align: center; }
        .frontend-page-banner__title { margin-left: auto; margin-right: auto; }
        .frontend-page-banner__excerpt { margin-left: auto; margin-right: auto; }
        .station-list__heading-wrap { gap: 16px; flex-wrap: wrap; }
        .station-list__heading { color: #172c55; font-size: 42px; font-weight: 800; line-height: 1.2; }
        .station-list__counter { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 8px 16px; border-radius: 999px; background: #f0d53a; color: #172c55; font-size: 14px; font-weight: 700; line-height: 1; }
        .station-list__empty { padding: 20px; border: 1px solid #d7dce5; border-radius: 16px; color: #475569; font-size: 16px; }
        .station-list__layout { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; align-items: start; }
        .station-list__list-column { min-width: 0; margin-top: 8px; }
        .station-list__list { min-width: 0; max-height: 720px; overflow: auto; padding-right: 8px; padding-top:10px }
        .station-list__filters { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
        .station-list__select { width: 100%; height: 46px; border: 1px solid #d7dce5; border-radius: 10px; background: #fff; color: #172c55; font-size: 15px; font-weight: 600; padding: 0 12px; }
        .station-list__filters .select2-container { width: 100% !important; }
        .station-list__filters .select2-container--default .select2-selection--single {
            height: 46px;
            border: 1px solid #d7dce5;
            border-radius: 10px;
            padding: 0 12px;
        }
        .station-list__filters .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 44px;
            color: #172c55;
            padding-left: 0;
            padding-right: 24px;
        }
        .station-list__filters .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px;
            right: 10px;
        }
        .station-list__filters .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            margin: 0;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #eef4ff;
            color: #1d4588;
            font-size: 14px;
            font-weight: 700;
            line-height: 18px;
            text-align: center;
        }
        .station-list__filters .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            background: #dbe8ff;
            color: #173a78;
        }
        .station-list__empty--filter { margin-bottom: 12px; }
        .station-list__cards { display: grid; gap: 12px; }
        .station-list__card-trigger { display: block; width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer; }
        .station-list__card { padding: 14px; border: 1px solid #d7dce5; border-radius: 14px; background: #fff; box-shadow: 0 6px 18px rgba(23, 44, 85, 0.05); transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
        .station-list__card-trigger:hover .station-list__card,
        .station-list__card-trigger.is-active .station-list__card { border-color: #b8c7e6; box-shadow: 0 10px 20px rgba(23, 44, 85, 0.10); transform: translateY(-1px); }
        .station-list__card-title { margin: 0 0 8px; color: #172c55; font-size: 18px; font-weight: 700; line-height: 1.4; }
        .station-list__card-line { margin: 3px 0; color: #475569; font-size: 14px; line-height: 1.5; }
        .station-list__status-active { color: #0f766e; font-weight: 700; }
        .station-list__status-inactive { color: #b91c1c; font-weight: 700; }
        .station-list__map { position: sticky; top: 120px; border: 1px solid #d7dce5; border-radius: 16px; background: #fff; box-shadow: 0 12px 30px rgba(23, 44, 85, 0.08); overflow: hidden; }
        .station-list__map-head { padding: 16px 16px 12px; border-bottom: 1px solid #e2e8f0; }
        .station-list__map-head-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .station-list__map-title { margin: 0; color: #172c55; font-size: 20px; font-weight: 700; line-height: 1.35; }
        .station-list__directions-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 8px 14px; border-radius: 999px; background: #f0d53a; color: #172c55; font-size: 13px; font-weight: 700; line-height: 1; text-decoration: none; box-shadow: 0 8px 18px rgba(240, 213, 58, 0.35); }
        .station-list__map-address { margin: 6px 0 0; color: #64748b; font-size: 14px; line-height: 1.5; }
        .station-list__map-frame-wrap { height: 640px; }
        .station-list__map-frame { width: 100%; height: 100%; border: 0; }
        .station-list__is-hidden { display: none !important; }

        @media (max-width: 959px) {
            .station-list__heading { font-size: 30px; }
            .station-list__layout { grid-template-columns: 1fr; }
            .station-list__map { position: static; order: -1; }
            .station-list__list { max-height: none; overflow: visible; padding-right: 0; }
            .station-list__filters { grid-template-columns: 1fr; }
            .station-list__map-frame-wrap { height: 380px; }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', function () {
            const mapFrame = document.getElementById('stationMapFrame');
            const mapTitle = document.getElementById('stationMapTitle');
            const mapAddress = document.getElementById('stationMapAddress');
            const mapDirections = document.getElementById('stationMapDirections');
            const provinceFilter = document.getElementById('stationProvinceFilter');
            const districtFilter = document.getElementById('stationDistrictFilter');
            const filterEmpty = document.getElementById('stationListEmptyFilter');
            const counterEl = document.getElementById('stationListCounter');
            const triggers = document.querySelectorAll('.station-list__card-trigger');

            if (!mapFrame || triggers.length === 0) {
                return;
            }

            const normalizeAreaText = (value) => String(value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\s+/g, '')
                .toLowerCase();

            const geoProvinceUrl = @json(asset('frontend/embera/assets/geojson/vnm_adm1.json'));
            const geoDistrictUrl = @json(asset('frontend/embera/assets/geojson/vnm_adm2.json'));
            const provinceToDistricts = new Map();

            const initSelect2 = () => {
                if (!window.jQuery || !provinceFilter || !districtFilter) {
                    return;
                }

                const $ = window.jQuery;

                if ($(provinceFilter).hasClass('select2-hidden-accessible')) {
                    $(provinceFilter).select2('destroy');
                }
                if ($(districtFilter).hasClass('select2-hidden-accessible')) {
                    $(districtFilter).select2('destroy');
                }

                $(provinceFilter).select2({
                    width: '100%',
                    placeholder: '{{ __('frontend.home.network.province') }}',
                    allowClear: true,
                });

                $(districtFilter).select2({
                    width: '100%',
                    placeholder: '{{ __('frontend.home.network.district') }}',
                    allowClear: true,
                });

                $(provinceFilter).off('change.station').on('change.station', async () => {
                    await refillDistrictFilter(provinceFilter.value || '');
                    applyFilter();
                });
                $(districtFilter).off('change.station').on('change.station', applyFilter);
            };

            const setOptions = (selectEl, placeholder, items) => {
                if (!selectEl) {
                    return;
                }
                const currentValue = selectEl.value || '';
                selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                items.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item;
                    option.textContent = item;
                    selectEl.appendChild(option);
                });
                if (currentValue && items.includes(currentValue)) {
                    selectEl.value = currentValue;
                }
            };

            const refillDistrictFilter = async (provinceName) => {
                const districts = provinceName
                    ? Array.from(provinceToDistricts.get(provinceName) || [])
                    : Array.from(new Set(Array.from(provinceToDistricts.values()).flatMap((setValue) => Array.from(setValue))));

                districts.sort((a, b) => a.localeCompare(b));
                setOptions(districtFilter, '{{ __('frontend.home.network.district') }}', districts);
                initSelect2();
            };

            const loadGeoOptions = async () => {
                try {
                    const [provinceRes, districtRes] = await Promise.all([
                        fetch(geoProvinceUrl, { credentials: 'same-origin' }),
                        fetch(geoDistrictUrl, { credentials: 'same-origin' }),
                    ]);

                    if (!provinceRes.ok || !districtRes.ok) {
                        throw new Error('GeoJSON load failed');
                    }

                    const provinceGeo = await provinceRes.json();
                    const districtGeo = await districtRes.json();

                    const provinces = new Set();
                    (provinceGeo.features || []).forEach((feature) => {
                        const name = String(feature?.properties?.NAME_1 || '').trim();
                        if (name) {
                            provinces.add(name);
                            if (!provinceToDistricts.has(name)) {
                                provinceToDistricts.set(name, new Set());
                            }
                        }
                    });

                    (districtGeo.features || []).forEach((feature) => {
                        const province = String(feature?.properties?.NAME_1 || '').trim();
                        const district = String(feature?.properties?.NAME_2 || '').trim();
                        if (!province || !district) {
                            return;
                        }
                        if (!provinceToDistricts.has(province)) {
                            provinceToDistricts.set(province, new Set());
                        }
                        provinceToDistricts.get(province).add(district);
                    });

                    const provinceItems = Array.from(provinces).sort((a, b) => a.localeCompare(b));
                    setOptions(provinceFilter, '{{ __('frontend.home.network.province') }}', provinceItems);
                    await refillDistrictFilter('');
                } catch (error) {
                    const fallbackProvince = new Set();
                    const fallbackDistrict = new Set();
                    triggers.forEach((trigger) => {
                        const province = (trigger.getAttribute('data-province') || '').trim();
                        const district = (trigger.getAttribute('data-district') || '').trim();
                        if (province) {
                            fallbackProvince.add(province);
                            if (!provinceToDistricts.has(province)) {
                                provinceToDistricts.set(province, new Set());
                            }
                        }
                        if (province && district) {
                            provinceToDistricts.get(province).add(district);
                        }
                        if (district) {
                            fallbackDistrict.add(district);
                        }
                    });
                    setOptions(provinceFilter, '{{ __('frontend.home.network.province') }}', Array.from(fallbackProvince).sort((a, b) => a.localeCompare(b)));
                    setOptions(districtFilter, '{{ __('frontend.home.network.district') }}', Array.from(fallbackDistrict).sort((a, b) => a.localeCompare(b)));
                }

                initSelect2();
            };

            const applyFilter = () => {
                const province = normalizeAreaText(provinceFilter?.value || '');
                const district = normalizeAreaText(districtFilter?.value || '');
                let visibleCount = 0;

                triggers.forEach((trigger) => {
                    const triggerProvince = normalizeAreaText(trigger.getAttribute('data-province') || '');
                    const triggerDistrict = normalizeAreaText(trigger.getAttribute('data-district') || '');
                    const matchedProvince = !province || triggerProvince === province;
                    const matchedDistrict = !district || triggerDistrict === district;
                    const visible = matchedProvince && matchedDistrict;
                    trigger.classList.toggle('station-list__is-hidden', !visible);
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                if (filterEmpty) {
                    filterEmpty.hidden = visibleCount > 0;
                }

                if (counterEl) {
                    const template = counterEl.getAttribute('data-template') || ':count';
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
                    mapTitle.textContent = nextTitle || '{{ __('frontend.pages.station_list.map_title') }}';
                }
                if (mapAddress) {
                    mapAddress.textContent = nextAddress || '{{ __('frontend.pages.station_list.map_hint') }}';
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

            loadGeoOptions().then(applyFilter);
        });
    </script>
@endpush
