<?php

namespace App\UseCases\Map;

use Illuminate\Support\Str;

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

            $province = $this->resolveCity(
                $profile['city'] ?? $shop['city'] ?? $profile['province'] ?? $shop['province'] ?? '',
            );
            $district = $this->resolveDistrict(
                $profile['district'] ?? $shop['district'] ?? '',
            );

            if ($province === '') {
                $province = self::UNKNOWN_AREA;
            }
            if ($district === '') {
                $district = self::UNKNOWN_AREA;
            }

            $grouped[$province] ??= [
                '_province_name' => $province,
                '_districts' => [],
            ];
            $grouped[$province]['_districts'][$district] ??= [
                '_district_name' => $district,
                '_shops' => [],
            ];
            $grouped[$province]['_districts'][$district]['_shops'][] = [
                'name' => $name,
                'address' => $address,
                'lat' => $lat,
                'lng' => $lng,
                'deposit' => $deposit,
                'currency' => $currency !== '' ? $currency : 'VND',
                'is_active' => $isActive,
                'province_code' => '',
                'district_code' => '',
                'area_code' => '',
            ];
        }

        uasort($grouped, fn (array $a, array $b) => $this->compareProvinceGroups(
            $a['_province_name'] ?? '',
            $b['_province_name'] ?? '',
        ));

        $result = [];
        foreach ($grouped as $province => $provinceData) {
            $districts = $provinceData['_districts'] ?? [];
            uasort($districts, fn (array $a, array $b) => $this->compareDistrictGroups(
                $a['_district_name'] ?? '',
                $b['_district_name'] ?? '',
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

    private function compareProvinceGroups(string $leftName, string $rightName): int
    {
        $leftIsUnknown = $this->isUnknownArea($leftName);
        $rightIsUnknown = $this->isUnknownArea($rightName);

        if ($leftIsUnknown && ! $rightIsUnknown) {
            return 1;
        }

        if (! $leftIsUnknown && $rightIsUnknown) {
            return -1;
        }

        $leftIsHanoi = $this->isHanoi($leftName);
        $rightIsHanoi = $this->isHanoi($rightName);

        if ($leftIsHanoi && ! $rightIsHanoi) {
            return -1;
        }

        if (! $leftIsHanoi && $rightIsHanoi) {
            return 1;
        }

        return strnatcasecmp($leftName, $rightName);
    }

    private function compareDistrictGroups(string $leftName, string $rightName): int
    {
        $leftIsUnknown = $this->isUnknownArea($leftName);
        $rightIsUnknown = $this->isUnknownArea($rightName);

        if ($leftIsUnknown && ! $rightIsUnknown) {
            return 1;
        }

        if (! $leftIsUnknown && $rightIsUnknown) {
            return -1;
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

    private function resolveCity(mixed $value): string
    {
        $city = trim((string) $value);
        $canonical = $this->canonicalCityName($city);

        if ($canonical !== null) {
            return $canonical;
        }

        return '';
    }

    private function resolveDistrict(mixed $value): string
    {
        $district = trim((string) $value);

        return $district !== '' && $this->looksLikeLocationName($district) ? $this->normalizeDistrictLabel($district) : '';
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

    private function looksLikeLocationName(string $value): bool
    {
        $value = trim($value);

        if ($value === '') {
            return false;
        }

        if (preg_match('/\d/u', $value) === 1) {
            return false;
        }

        $normalized = $this->normalizeAreaKey($value);

        if ($normalized === '') {
            return false;
        }

        $noiseWords = [
            'benhvien',
            'phongcho',
            'khudothi',
            'nga',
            'ngo',
            'pho',
            'duong',
            'so',
        ];

        foreach ($noiseWords as $noiseWord) {
            if (str_contains($normalized, $noiseWord)) {
                return false;
            }
        }

        return true;
    }

    private function normalizeAreaKey(string $value): string
    {
        $value = Str::ascii(mb_strtolower(trim($value), 'UTF-8'));

        return preg_replace('/[^a-z0-9]+/', '', $value) ?: '';
    }

    private function isHanoi(string $value): bool
    {
        $normalized = $this->normalizeAreaKey($value);

        return $normalized === 'hn' || $normalized === 'hanoi';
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
