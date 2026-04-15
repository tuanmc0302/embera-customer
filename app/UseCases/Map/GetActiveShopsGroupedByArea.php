<?php

namespace App\UseCases\Map;

class GetActiveShopsGroupedByArea
{
    private const UNKNOWN_AREA = 'Khác';

    /**
     * @var array<string, string>
     */
    private const PROVINCE_CODE_MAP = [
        'HN' => 'Hà Nội',
        'HCM' => 'Hồ Chí Minh',
        'SG' => 'Hồ Chí Minh',
        'DN' => 'Đà Nẵng',
        'HP' => 'Hải Phòng',
    ];

    /**
     * @var array<string, array<string, string>>
     */
    private const DISTRICT_CODE_MAP = [
        'HN' => [
            'TX' => 'Thanh Xuân',
            'CG' => 'Cầu Giấy',
            'DD' => 'Đống Đa',
            'HK' => 'Hoàn Kiếm',
            'HBT' => 'Hai Bà Trưng',
            'HM' => 'Hoàng Mai',
            'TL' => 'Từ Liêm',
        ],
        'HCM' => [
            'Q1' => 'Quận 1',
            'Q2' => 'Quận 2',
            'Q3' => 'Quận 3',
            'Q7' => 'Quận 7',
            'BT' => 'Bình Thạnh',
            'TPD' => 'Thành phố Thủ Đức',
        ],
    ];

    public function __construct(
        private readonly GetAvailableShops $getAvailableShops,
    ) {
    }

    /**
     * @return array<int, array{
     *     province: string,
     *     total: int,
     *     districts: array<int, array{
     *         district: string,
     *         total: int,
     *         shops: array<int, array{
     *             name: string,
     *             address: string,
     *             lat: ?float,
     *             lng: ?float,
     *             deposit: ?float,
     *             currency: string,
     *             is_active: bool,
     *             province_code: string,
     *             district_code: string
     *         }>
     *     }>
     * }>
     */
    public function handle(): array
    {
        $grouped = [];

        foreach ($this->getAvailableShops->handle() as $shop) {
            $profile = is_array($shop['profile'] ?? null) ? $shop['profile'] : [];

            $name = trim((string) ($profile['shop_name'] ?? $shop['shop_name'] ?? 'Điểm máy chưa đặt tên'));
            $address = trim((string) ($profile['address'] ?? $shop['address'] ?? ''));
            $lat = $this->parseCoordinate($profile['lat'] ?? $shop['lat'] ?? null);
            $lng = $this->parseCoordinate($profile['lng'] ?? $shop['lng'] ?? null);
            $deposit = $this->parseCoordinate($profile['deposit'] ?? $shop['deposit'] ?? null);
            $currency = trim((string) ($profile['currency'] ?? $shop['currency'] ?? 'VND'));
            $isActive = (bool) ($shop['available'] ?? true);

            $inferred = $this->inferAreaFromShopName($name);
            $inferredCodes = $this->inferAreaCodesFromShopName($name);

            $province = $this->resolveCity(
                $profile['city'] ?? $shop['city'] ?? $profile['province'] ?? $shop['province'] ?? '',
                $inferred['province'] ?? null,
            );
            $district = $this->resolveDistrict(
                $profile['district'] ?? $shop['district'] ?? '',
                $inferred['district'] ?? null,
            );

            if ($province === '') {
                $province = self::UNKNOWN_AREA;
            }
            if ($district === '') {
                $district = self::UNKNOWN_AREA;
            }

            $provinceCode = $inferredCodes['province_code'] ?? '';
            $districtCode = $inferredCodes['district_code'] ?? '';

            $grouped[$province] ??= [
                '_province_name' => $province,
                '_province_code' => $provinceCode,
                '_districts' => [],
            ];
            if (($grouped[$province]['_province_code'] ?? '') === '' && $provinceCode !== '') {
                $grouped[$province]['_province_code'] = $provinceCode;
            }
            $grouped[$province]['_districts'][$district] ??= [
                '_district_code' => $districtCode,
                '_shops' => [],
            ];
            if (($grouped[$province]['_districts'][$district]['_district_code'] ?? '') === '' && $districtCode !== '') {
                $grouped[$province]['_districts'][$district]['_district_code'] = $districtCode;
            }
            $grouped[$province]['_districts'][$district]['_shops'][] = [
                'name' => $name,
                'address' => $address,
                'lat' => $lat,
                'lng' => $lng,
                'deposit' => $deposit,
                'currency' => $currency !== '' ? $currency : 'VND',
                'is_active' => $isActive,
                'province_code' => $provinceCode,
                'district_code' => $districtCode,
                'area_code' => $this->inferFullAreaCodeFromShopName($name),
            ];
        }

        uasort($grouped, fn (array $a, array $b) => $this->compareProvinceGroups(
            $a['_province_code'] ?? '',
            $b['_province_code'] ?? '',
            $a['_province_name'] ?? '',
            $b['_province_name'] ?? '',
        ));

        $result = [];
        foreach ($grouped as $province => $provinceData) {
            $districts = $provinceData['_districts'] ?? [];
            uasort($districts, fn (array $a, array $b) => $this->compareAreaGroups(
                $a['_district_code'] ?? '',
                $b['_district_code'] ?? '',
            ));

            $districtItems = [];
            $provinceTotal = 0;

            foreach ($districts as $district => $districtData) {
                $shops = $districtData['_shops'] ?? [];
                usort($shops, fn (array $a, array $b) => $this->compareShopsByAreaCode($a, $b));
                $districtCount = count($shops);
                $provinceTotal += $districtCount;

                $districtItems[] = [
                    'district' => $district,
                    'total' => $districtCount,
                    'shops' => $shops,
                ];
            }

            $result[] = [
                'province' => $province,
                'total' => $provinceTotal,
                'districts' => $districtItems,
            ];
        }

        return $result;
    }

    private function parseCoordinate(mixed $value): ?float
    {
        if (!is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    /**
     * @return array{province: string|null, district: string|null}
     */
    private function inferAreaFromShopName(string $shopName): array
    {
        if (!preg_match('/\(([A-Za-z0-9-]+)\)\s*$/u', $shopName, $matches)) {
            return ['province' => null, 'district' => null];
        }

        $tokens = array_values(array_filter(array_map('trim', explode('-', strtoupper($matches[1])))));
        if (count($tokens) < 2) {
            return ['province' => null, 'district' => null];
        }

        $provinceCode = $tokens[1] ?? null;
        $districtCode = $tokens[2] ?? null;
        $province = $provinceCode ? ($this->provinceName($provinceCode) ?? (self::PROVINCE_CODE_MAP[$provinceCode] ?? null)) : null;
        $district = null;

        if ($provinceCode && $districtCode) {
            $district = $this->districtName($provinceCode, $districtCode) ?? (self::DISTRICT_CODE_MAP[$provinceCode][$districtCode] ?? null);
        }

        return [
            'province' => $province,
            'district' => $district,
        ];
    }

    /**
     * @return array{province_code: string, district_code: string}
     */
    private function inferAreaCodesFromShopName(string $shopName): array
    {
        if (!preg_match('/\(([A-Za-z0-9-]+)\)\s*$/u', $shopName, $matches)) {
            return ['province_code' => '', 'district_code' => ''];
        }

        $tokens = array_values(array_filter(array_map('trim', explode('-', strtoupper($matches[1])))));

        return [
            'province_code' => $tokens[1] ?? '',
            'district_code' => $tokens[2] ?? '',
        ];
    }

    private function inferFullAreaCodeFromShopName(string $shopName): string
    {
        if (!preg_match('/\(([A-Za-z0-9-]+)\)\s*$/u', $shopName, $matches)) {
            return '';
        }

        return strtoupper(trim($matches[1]));
    }

    private function compareAreaGroups(string $leftCode, string $rightCode): int
    {
        if ($leftCode === '' && $rightCode !== '') {
            return 1;
        }

        if ($leftCode !== '' && $rightCode === '') {
            return -1;
        }

        return strnatcasecmp($leftCode, $rightCode);
    }

    private function compareProvinceGroups(string $leftCode, string $rightCode, string $leftName = '', string $rightName = ''): int
    {
        $leftIsUnknown = $this->isUnknownArea($leftName);
        $rightIsUnknown = $this->isUnknownArea($rightName);

        if ($leftIsUnknown && ! $rightIsUnknown) {
            return 1;
        }

        if (! $leftIsUnknown && $rightIsUnknown) {
            return -1;
        }

        $leftPriority = $this->provincePriority($leftCode);
        $rightPriority = $this->provincePriority($rightCode);

        if ($leftPriority !== $rightPriority) {
            return $leftPriority <=> $rightPriority;
        }

        $codeCompare = $this->compareAreaGroups($leftCode, $rightCode);

        if ($codeCompare !== 0) {
            return $codeCompare;
        }

        return strnatcasecmp($leftName, $rightName);
    }

    private function compareShopsByAreaCode(array $left, array $right): int
    {
        $leftAreaCode = (string) ($left['area_code'] ?? '');
        $rightAreaCode = (string) ($right['area_code'] ?? '');

        $areaCompare = $this->compareAreaGroups($leftAreaCode, $rightAreaCode);
        if ($areaCompare !== 0) {
            return $areaCompare;
        }

        return strnatcasecmp((string) ($left['name'] ?? ''), (string) ($right['name'] ?? ''));
    }

    private function provinceName(string $provinceCode): ?string
    {
        $name = config("embera_locations.provinces.{$provinceCode}");

        return is_string($name) && $name !== '' ? $name : null;
    }

    private function districtName(string $provinceCode, string $districtCode): ?string
    {
        $name = config("embera_locations.districts.{$provinceCode}.{$districtCode}");

        return is_string($name) && $name !== '' ? $name : null;
    }

    private function provincePriority(string $provinceCode): int
    {
        $provinceOrder = config('embera_locations.province_order', []);

        if (! is_array($provinceOrder)) {
            return PHP_INT_MAX;
        }

        $index = array_search($provinceCode, $provinceOrder, true);

        return $index === false ? PHP_INT_MAX : (int) $index;
    }

    private function resolveCity(mixed $value, ?string $fallback): string
    {
        $city = trim((string) $value);
        $canonical = $this->canonicalCityName($city);

        if ($canonical !== null) {
            return $canonical;
        }

        return trim((string) $fallback) !== ''
            ? trim((string) $fallback)
            : ($city !== '' && ! $this->looksLikeStreetAddress($city) ? $this->normalizeLocationLabel($city) : '');
    }

    private function resolveDistrict(mixed $value, ?string $fallback): string
    {
        $district = trim((string) $value);

        return trim((string) $fallback) !== ''
            ? trim((string) $fallback)
            : ($district !== '' && ! $this->looksLikeStreetAddress($district) ? $this->normalizeDistrictLabel($district) : '');
    }

    private function canonicalCityName(string $value): ?string
    {
        $normalized = $this->normalizeAreaKey($value);

        return match (true) {
            $normalized === 'hn',
            str_contains($normalized, 'hanoi') => 'Hà Nội',
            str_contains($normalized, 'bacninh') => 'Bắc Ninh',
            str_contains($normalized, 'haiphong') => 'Hải Phòng',
            str_contains($normalized, 'haiduong') => 'Hải Dương',
            str_contains($normalized, 'hanam') => 'Hà Nam',
            str_contains($normalized, 'ninhbinh') => 'Ninh Bình',
            str_contains($normalized, 'hochiminh'),
            str_contains($normalized, 'saigon') => 'Hồ Chí Minh',
            str_contains($normalized, 'danang') => 'Đà Nẵng',
            default => null,
        };
    }

    private function normalizeDistrictLabel(string $value): string
    {
        $label = trim($value);
        $label = preg_replace('/^(q\.?|quận|huyện|p\.?|phường)\s+/iu', '', $label) ?: $label;
        $label = preg_replace('/^(q\.?|p\.?)\s*/iu', '', $label) ?: $label;

        return $this->normalizeLocationLabel($label);
    }

    private function normalizeLocationLabel(string $value): string
    {
        $label = trim(preg_replace('/\s+/u', ' ', $value) ?: $value);

        return mb_convert_case($label, MB_CASE_TITLE, 'UTF-8');
    }

    private function looksLikeStreetAddress(string $value): bool
    {
        return preg_match('/\d/u', $value) === 1;
    }

    private function normalizeAreaKey(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        $value = $transliterated !== false ? $transliterated : $value;

        return preg_replace('/[^a-z0-9]+/', '', $value) ?: '';
    }

    private function isUnknownArea(?string $value): bool
    {
        if ($value === null) {
            return true;
        }

        $normalized = mb_strtolower(trim($value));

        return $normalized === ''
            || str_contains($normalized, 'khác')
            || str_contains($normalized, 'khac')
            || str_contains($normalized, 'other');
    }
}
