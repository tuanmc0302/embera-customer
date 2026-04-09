<div class="uk-section uk-padding-remove-bottom" style="margin-bottom: 72px;">
    <div class="uk-container">
        <h2 class="uk-text-center fz-64 text-000 uk-margin-remove lh-117">Danh sách trạm sạc Embera</h2>

        <form id="filter-form"
              class="network-filter uk-grid-small item-60-r uk-child-width-1-2@s uk-child-width-expand@m uk-grid-19-m"
              uk-grid>
            <div>
                <select id="province-filter" class="network-filter__native" aria-label="Tỉnh/thành phố">
                    <option value="">Tỉnh/thành phố</option>
                </select>
            </div>

            <div>
                <select id="district-filter" class="network-filter__native" aria-label="Quận/Huyện">
                    <option value="">Quận/Huyện</option>
                </select>
            </div>

            <div>
                <button type="submit"
                        class="uk-button network-filter__submit uk-width fz-18 raleway-700 text-000 bg-F0D53A">
                    Tìm kiếm trạm sạc
                </button>
            </div>
        </form>
    </div>

    <div class="uk-container item-60-r uk-padding-remove">
        <div id="map" style="width:100%; height:600px; min-height:400px;"></div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

<style>
    .network-filter__native {
        width: 100%;
    }

    .network-filter .select2-container {
        width: 100% !important;
    }

    .network-filter .select2-container--default .select2-selection--single {
        height: 68px;
        padding: 0 22px;
        border: 1px solid #d7dce5;
        border-radius: 14px;
        background: #fff;
        color: #172c55;
        font-size: 18px;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(23, 44, 85, 0.06);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .network-filter .select2-container--default .select2-selection--single:hover {
        border-color: #bcc7db;
        transform: translateY(-1px);
    }

    .network-filter .select2-container--default.select2-container--focus .select2-selection--single,
    .network-filter .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #2657f8;
        box-shadow: 0 0 0 4px rgba(38, 87, 248, 0.12);
    }

    .network-filter .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 66px;
        padding-left: 0;
        padding-right: 28px;
        color: #172c55;
        text-align: left;
    }

    .network-filter .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #7f8aa3;
    }

    .network-filter .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 66px;
        right: 16px;
    }

    .network-filter .select2-dropdown {
        border: 1px solid #d7dce5;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 18px 36px rgba(23, 44, 85, 0.12);
    }

    .network-filter .select2-search--dropdown {
        padding: 10px;
        background: #fff;
    }

    .network-filter .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #d7dce5;
        border-radius: 10px;
        height: 42px;
        padding: 0 12px;
    }

    .network-filter .select2-results__option {
        padding: 10px 14px;
        font-size: 15px;
    }

    .network-filter .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background: #f0d53a;
        color: #172c55;
    }

    .network-filter .select2-container--default .select2-results__option--selected {
        background: #eef4ff;
        color: #172c55;
    }

    .network-filter__submit {
        height: 70px;
        border-radius: 14px;
        box-shadow: 0 14px 28px rgba(240, 213, 58, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .network-filter__submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 18px 32px rgba(240, 213, 58, 0.34);
    }

    #map {
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(23, 44, 85, 0.12);
    }

    @media (max-width: 959px) {
        .network-filter .select2-container--default .select2-selection--single,
        .network-filter__submit {
            height: 62px;
            font-size: 16px;
            border-radius: 12px;
        }

        .network-filter .select2-container--default .select2-selection--single .select2-selection__rendered,
        .network-filter .select2-container--default .select2-selection--single .select2-selection__arrow {
            line-height: 60px;
            height: 60px;
        }

        #map {
            border-radius: 16px;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const mapEl = document.getElementById('map');

        if (!mapEl || typeof L === 'undefined' || typeof turf === 'undefined' || typeof window.jQuery === 'undefined') {
            return;
        }

        const $ = window.jQuery;
        const provinceFilter = document.getElementById('province-filter');
        const districtFilter = document.getElementById('district-filter');
        const filterForm = document.getElementById('filter-form');

        let map;
        let provinceGeo;
        let districtGeo;
        let allShops = [];
        let markers = [];
        let provinceLayers = [];
        let districtLayers = [];

        function initSelect2(element, placeholder) {
            $(element).select2({
                placeholder: placeholder,
                allowClear: false,
                width: '100%'
            });
        }

        function refreshSelect2(element, placeholder) {
            if ($(element).hasClass('select2-hidden-accessible')) {
                $(element).select2('destroy');
            }

            initSelect2(element, placeholder);
        }

        function getShopProfile(shop) {
            return shop.profile || shop || {};
        }

        function getShopLatLng(shop) {
            const profile = getShopProfile(shop);
            const lat = parseFloat(profile.lat ?? shop.lat);
            const lng = parseFloat(profile.lng ?? shop.lng);

            if (Number.isNaN(lat) || Number.isNaN(lng)) {
                return null;
            }

            return { lat, lng };
        }

        function clearMarkers() {
            markers.forEach(function (marker) {
                map.removeLayer(marker);
            });
            markers = [];
        }

        function clearPolygons() {
            provinceLayers.forEach(function (layer) {
                map.removeLayer(layer);
            });
            districtLayers.forEach(function (layer) {
                map.removeLayer(layer);
            });
            provinceLayers = [];
            districtLayers = [];
        }

        function displayShops(list, fitBounds = false) {
            clearMarkers();
            const bounds = [];

            list.forEach(function (shop) {
                const profile = getShopProfile(shop);
                const coords = getShopLatLng(shop);

                if (!coords) {
                    return;
                }

                const content = `
                    <div style="max-width: 320px; font-family: Inter, sans-serif; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); padding: 12px; color: #333; overflow: hidden;">
                        <h4 style="margin: 0 0 8px; font-size: 18px; font-weight: 600; color: #172C55; border-bottom: 1px solid #FCC04C; padding-bottom: 4px;">${profile.shop_name || 'Không có tên'}</h4>
                        <ul style="padding: 0; margin: 0; list-style: none; font-size: 13px; line-height: 1.5;">
                            <li><strong style="color: #172C55;">Địa chỉ:</strong> ${profile.address || 'Không có địa chỉ'}</li>
                            <li><strong style="color: #172C55;">Giờ hoạt động:</strong> ${profile.business_hours || ''}</li>
                            <li><strong style="color: #172C55;">Điện thoại:</strong> ${profile.shop_tel || ''}</li>
                        </ul>
                    </div>
                `;

                const icon = L.icon({
                    iconUrl: "{{ asset('frontend/embera/assets/images/emberamarker.png') }}",
                    iconSize: [60, 60],
                    iconAnchor: [30, 60],
                    popupAnchor: [0, -50]
                });

                const marker = L.marker([coords.lat, coords.lng], {
                    title: profile.shop_name || '',
                    icon: icon
                }).addTo(map);

                marker.bindPopup(content);
                markers.push(marker);
                bounds.push([coords.lat, coords.lng]);
            });

            if (fitBounds && bounds.length) {
                map.fitBounds(bounds, { padding: [20, 20], maxZoom: 15 });
            }
        }

        function populateProvinceDropdown() {
            provinceFilter.innerHTML = '<option value="">Tỉnh/thành phố</option>';
            const seen = new Set();

            provinceGeo.features.forEach(function (feature) {
                const name = feature?.properties?.NAME_1 || '';
                if (name && !seen.has(name)) {
                    seen.add(name);
                    provinceFilter.appendChild(new Option(name, name));
                }
            });

            refreshSelect2(provinceFilter, 'Tỉnh/thành phố');
        }

        function resetDistrictDropdown() {
            districtFilter.innerHTML = '<option value="">Quận/Huyện</option>';
            refreshSelect2(districtFilter, 'Quận/Huyện');
        }

        function filterByFeature(feature, list) {
            return list.filter(function (shop) {
                const coords = getShopLatLng(shop);
                if (!coords) {
                    return false;
                }

                const point = turf.point([coords.lng, coords.lat]);
                return turf.booleanPointInPolygon(point, feature);
            });
        }

        function onProvinceChange() {
            const province = provinceFilter.value;
            clearPolygons();
            resetDistrictDropdown();

            if (!province) {
                displayShops(allShops, false);
                map.setView([14.0583, 108.2772], 6);
                return;
            }

            const feature = provinceGeo.features.find(function (item) {
                return item.properties.NAME_1 === province;
            });

            if (!feature) {
                return;
            }

            const layer = L.geoJSON(feature, {
                style: {
                    color: '#2657f8',
                    weight: 2,
                    fillOpacity: 0
                }
            }).addTo(map);

            provinceLayers.push(layer);
            map.fitBounds(layer.getBounds());
            displayShops(filterByFeature(feature, allShops), false);

            const seen = new Set();
            districtGeo.features.forEach(function (item) {
                if (item.properties.NAME_1 === province) {
                    const district = item.properties.NAME_2;
                    if (district && !seen.has(district)) {
                        seen.add(district);
                        districtFilter.appendChild(new Option(district, district));
                    }
                }
            });

            refreshSelect2(districtFilter, 'Quận/Huyện');
        }

        function onDistrictChange() {
            const province = provinceFilter.value;
            const district = districtFilter.value;
            clearPolygons();

            if (!district) {
                onProvinceChange();
                return;
            }

            const feature = districtGeo.features.find(function (item) {
                return item.properties.NAME_1 === province && item.properties.NAME_2 === district;
            });

            if (!feature) {
                return;
            }

            const layer = L.geoJSON(feature, {
                style: {
                    color: '#d32f2f',
                    weight: 2,
                    fillOpacity: 0
                }
            }).addTo(map);

            districtLayers.push(layer);
            map.fitBounds(layer.getBounds());
            displayShops(filterByFeature(feature, allShops), false);
        }

        map = L.map('map').setView([14.0583, 108.2772], 6);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const [provinceResponse, districtResponse, shopsResponse] = await Promise.all([
            fetch("{{ asset('frontend/embera/assets/geojson/vnm_adm1.json') }}"),
            fetch("{{ asset('frontend/embera/assets/geojson/vnm_adm2.json') }}"),
            fetch("{{ url('/api/map/shops') }}")
        ]);

        provinceGeo = await provinceResponse.json();
        districtGeo = await districtResponse.json();

        const shops = await shopsResponse.json();
        allShops = shops.filter(function (shop) {
            const profile = getShopProfile(shop);
            const countryCode = String(profile.country_code || '').trim();
            return countryCode === '' || countryCode === '84';
        });

        populateProvinceDropdown();
        resetDistrictDropdown();
        displayShops(allShops, false);
        map.setView([14.0583, 108.2772], 6);

        $(provinceFilter).on('change select2:select', onProvinceChange);
        $(districtFilter).on('change select2:select', onDistrictChange);

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();

            if (districtFilter.value) {
                onDistrictChange();
            } else if (provinceFilter.value) {
                onProvinceChange();
            } else {
                clearPolygons();
                displayShops(allShops, false);
                map.setView([14.0583, 108.2772], 6);
            }
        });
    });
</script>
