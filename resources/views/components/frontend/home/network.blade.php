<div class="uk-section uk-padding-remove-bottom" style="margin-bottom: 72px;">
    <div class="uk-container">
        <h2 class="uk-text-center fz-64 text-000 uk-margin-remove lh-117">Danh sách trạm sạc Embera</h2>

        <form id="filter-form"
              class="uk-grid-small item-60-r uk-child-width-1-2@s uk-child-width-expand@m uk-grid-19-m"
              uk-grid>
            <div>
                <select id="province-filter" class="js-map-select" aria-label="Tỉnh/thành phố" data-placeholder="Tỉnh/thành phố">
                    <option value="">Tỉnh/thành phố</option>
                </select>
            </div>

            <div>
                <select id="district-filter" class="js-map-select" aria-label="Quận/Huyện" data-placeholder="Quận/Huyện">
                    <option value="">Quận/Huyện</option>
                </select>
            </div>

            <div>
                <button type="submit" class="uk-button uk-width fz-18 raleway-700 text-000 bg-F0D53A lh-70-button-r rounded-8">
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
    .js-map-select {
        width: 100%;
    }

    .select2-container--default .select2-selection--single {
        height: 64px;
        border: 1px solid #d3d3d3;
        border-radius: 8px;
        background: #fff;
        box-shadow: none;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 24px;
        padding-right: 52px;
        color: #000;
        font-size: 18px;
        line-height: 64px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 64px;
        right: 18px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #000 transparent transparent transparent;
        border-width: 6px 5px 0 5px;
        margin-left: -5px;
        margin-top: -3px;
    }

    .select2-dropdown {
        border: 1px solid #d3d3d3;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(23, 44, 85, 0.14);
    }

    .select2-search--dropdown {
        padding: 10px;
        background: #fff;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        height: 44px;
        border: 1px solid #d9dfeb;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 15px;
    }

    .select2-results__option {
        padding: 12px 16px;
        font-size: 15px;
        color: #172c55;
    }

    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background: #f0d53a;
        color: #172c55;
        font-weight: 600;
    }

    .select2-container--default .select2-results__option--selected {
        background: rgba(240, 213, 58, 0.22);
        color: #172c55;
        font-weight: 600;
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const baseUri = @json(asset('frontend/embera/assets'));
        const shopsApi = @json(route('api.map.shops'));

        let map;
        let provinceGeo;
        let districtGeo;
        let allShops = [];
        let markers = [];
        let provinceLayers = [];
        let districtLayers = [];

        function initSelect2() {
            if (!window.jQuery || !window.jQuery.fn.select2) {
                return;
            }

            window.jQuery('.js-map-select').each(function () {
                const $select = window.jQuery(this);
                const placeholder = this.dataset.placeholder || '';

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    width: '100%',
                    placeholder: placeholder,
                    minimumResultsForSearch: 8,
                });
            });
        }

        function refreshSelect2(selector) {
            if (!window.jQuery || !window.jQuery.fn.select2) {
                return;
            }

            const $select = window.jQuery(selector);

            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            $select.select2({
                width: '100%',
                placeholder: $select.data('placeholder') || '',
                minimumResultsForSearch: 8,
            });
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

        async function initMap() {
            const mapEl = document.getElementById('map');
            if (!mapEl || typeof L === 'undefined') {
                return;
            }

            initSelect2();

            map = L.map('map').setView([14.0583, 108.2772], 6);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            try {
                [provinceGeo, districtGeo] = await Promise.all([
                    fetch(baseUri + '/geojson/vnm_adm1.json').then(response => response.json()),
                    fetch(baseUri + '/geojson/vnm_adm2.json').then(response => response.json()),
                ]);
            } catch (error) {
                console.error('Load GeoJSON failed:', error);
                return;
            }

            try {
                const response = await fetch(shopsApi);
                if (!response.ok) {
                    throw new Error(response.status);
                }

                allShops = await response.json();
            } catch (error) {
                console.error('Load shops failed:', error);
                return;
            }

            populateProvinceDropdown();
            displayShops(allShops);

            const provinceFilter = document.getElementById('province-filter');
            const districtFilter = document.getElementById('district-filter');
            const filterForm = document.getElementById('filter-form');

            if (window.jQuery) {
                window.jQuery('#province-filter').on('change select2:select', function () {
                    onProvinceChange.call(this);
                });

                window.jQuery('#district-filter').on('change select2:select', function () {
                    onDistrictChange.call(this);
                });
            } else {
                if (provinceFilter) {
                    provinceFilter.addEventListener('change', onProvinceChange);
                }

                if (districtFilter) {
                    districtFilter.addEventListener('change', onDistrictChange);
                }
            }

            if (filterForm) {
                filterForm.addEventListener('submit', function (event) {
                    event.preventDefault();

                    const province = provinceFilter ? provinceFilter.value : '';
                    const district = districtFilter ? districtFilter.value : '';

                    if (district) {
                        onDistrictChange.call(districtFilter);
                    } else if (province) {
                        onProvinceChange.call(provinceFilter);
                    } else {
                        resetMap();
                    }
                });
            }
        }

        function populateProvinceDropdown() {
            const select = document.getElementById('province-filter');
            if (!select || !provinceGeo?.features) {
                return;
            }

            const seen = new Set();

            provinceGeo.features.forEach(function (feature) {
                const name = feature?.properties?.NAME_1;
                if (name && !seen.has(name)) {
                    seen.add(name);
                    select.appendChild(new Option(name, name));
                }
            });

            refreshSelect2('#province-filter');
        }

        function displayShops(list) {
            clearMarkers();

            const bounds = [];

            list.forEach(function (shop) {
                const profile = getShopProfile(shop);
                const coords = getShopLatLng(shop);
                if (!coords) {
                    return;
                }

                const image = profile.image_s || '';
                const name = profile.shop_name || 'Không có tên';
                const address = profile.address || 'Không có địa chỉ';
                const phone = profile.shop_tel || '';
                const hours = profile.business_hours || '';
                const deposit = profile.deposit ? `${profile.deposit} ${profile.currency || ''}` : '';
                const status = shop.available ? 'Đang hoạt động' : 'Tạm dừng';

                const content = `
                    <div style="max-width: 320px; font-family: Inter, sans-serif; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); padding: 12px; color: #333; overflow: hidden;">
                        <h4 style="margin: 0 0 8px; font-size: 18px; font-weight: 600; color: #172C55; border-bottom: 1px solid #FCC04C; padding-bottom: 4px;">${name}</h4>
                        ${image ? `
                            <div style="overflow: hidden; border-radius: 6px; margin-bottom: 8px;">
                                <img src="${image}" alt="${name}" style="width: 100%; height: auto; display: block; object-fit: cover; max-height: 120px;">
                            </div>
                        ` : ''}
                        <ul style="padding: 0; margin: 0; list-style: none; font-size: 13px; line-height: 1.5;">
                            <li><strong style="color: #172C55;">Địa chỉ:</strong> ${address}</li>
                            <li><strong style="color: #172C55;">Giờ hoạt động:</strong> ${hours}</li>
                            <li><strong style="color: #172C55;">Điện thoại:</strong> ${phone}</li>
                            ${deposit ? `<li><strong style="color: #172C55;">Đặt cọc:</strong> ${deposit}</li>` : ''}
                            <li><strong style="color: #172C55;">Trạng thái:</strong> <span style="color: ${shop.available ? '#28a745' : '#dc3545'}; font-weight: 500;">${status}</span></li>
                        </ul>
                        <div style="margin-top: 10px; text-align: center;">
                            <a href="https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(coords.lat)},${encodeURIComponent(coords.lng)}"
                               target="_blank"
                               rel="noopener noreferrer"
                               style="display: inline-block; padding: 10px 24px; background: #FCC04C; color: #172C55; font-weight: bold; border-radius: 8px; text-decoration: none; font-size: 13px;">
                                Chỉ đường
                            </a>
                        </div>
                    </div>
                `;

                const icon = L.icon({
                    iconUrl: baseUri + '/images/emberamarker.png',
                    iconSize: [60, 60],
                    iconAnchor: [30, 60],
                    popupAnchor: [0, -50],
                });

                const marker = L.marker([coords.lat, coords.lng], {
                    title: name,
                    icon,
                }).addTo(map);

                marker.bindPopup(content);

                markers.push(marker);
                bounds.push([coords.lat, coords.lng]);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [20, 20] });
            }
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

        function onProvinceChange() {
            const province = this.value;
            const districtFilter = document.getElementById('district-filter');

            clearPolygons();

            if (districtFilter) {
                districtFilter.innerHTML = '<option value="">Quận/Huyện</option>';
                refreshSelect2('#district-filter');
            }

            if (!province) {
                displayShops(allShops);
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
                    fillOpacity: 0,
                },
            }).addTo(map);

            provinceLayers.push(layer);
            map.fitBounds(layer.getBounds());

            const filtered = allShops.filter(function (shop) {
                const coords = getShopLatLng(shop);
                if (!coords) {
                    return false;
                }

                const point = turf.point([coords.lng, coords.lat]);
                return turf.booleanPointInPolygon(point, feature);
            });

            displayShops(filtered);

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

            refreshSelect2('#district-filter');
        }

        function onDistrictChange() {
            const provinceFilter = document.getElementById('province-filter');
            const province = provinceFilter ? provinceFilter.value : '';
            const district = this.value;

            clearPolygons();

            if (!district) {
                if (provinceFilter) {
                    onProvinceChange.call(provinceFilter);
                }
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
                    fillOpacity: 0,
                },
            }).addTo(map);

            districtLayers.push(layer);
            map.fitBounds(layer.getBounds());

            const filtered = allShops.filter(function (shop) {
                const coords = getShopLatLng(shop);
                if (!coords) {
                    return false;
                }

                const point = turf.point([coords.lng, coords.lat]);
                return turf.booleanPointInPolygon(point, feature);
            });

            displayShops(filtered);
        }

        function resetMap() {
            const provinceFilter = document.getElementById('province-filter');
            const districtFilter = document.getElementById('district-filter');

            if (provinceFilter) {
                provinceFilter.value = '';
            }

            if (districtFilter) {
                districtFilter.innerHTML = '<option value="">Quận/Huyện</option>';
                districtFilter.value = '';
            }

            refreshSelect2('#province-filter');
            refreshSelect2('#district-filter');

            clearPolygons();
            displayShops(allShops);
            map.setView([14.0583, 108.2772], 6);
        }

        initMap();
    });
</script>
