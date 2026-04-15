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

            $province = trim((string) ($profile['province'] ?? $profile['city'] ?? ''));
            $district = trim((string) ($profile['district'] ?? ''));

            $inferred = $this->inferAreaFromShopName($name);
            $inferredCodes = $this->inferAreaCodesFromShopName($name);
            if ($this->isUnknownArea($province) && !empty($inferred['province'])) {
                $province = $inferred['province'];
            }
            if ($this->isUnknownArea($district) && !empty($inferred['district'])) {
                $district = $inferred['district'];
            }

            if ($province === '') {
                $province = self::UNKNOWN_AREA;
            }
            if ($district === '') {
                $district = self::UNKNOWN_AREA;
            }

            $grouped[$province] ??= [];
            $grouped[$province][$district] ??= [];
            $grouped[$province][$district][] = [
                'name' => $name,
                'address' => $address,
                'lat' => $lat,
                'lng' => $lng,
                'deposit' => $deposit,
                'currency' => $currency !== '' ? $currency : 'VND',
                'is_active' => $isActive,
                'province_code' => $inferredCodes['province_code'] ?? '',
                'district_code' => $inferredCodes['district_code'] ?? '',
            ];
        }

        ksort($grouped, SORT_NATURAL | SORT_FLAG_CASE);

        $result = [];
        foreach ($grouped as $province => $districts) {
            ksort($districts, SORT_NATURAL | SORT_FLAG_CASE);

            $districtItems = [];
            $provinceTotal = 0;

            foreach ($districts as $district => $shops) {
                usort($shops, fn (array $a, array $b) => strnatcasecmp($a['name'], $b['name']));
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
        $province = $provinceCode ? (self::PROVINCE_CODE_MAP[$provinceCode] ?? null) : null;
        $district = null;

        if ($provinceCode && $districtCode) {
            $district = self::DISTRICT_CODE_MAP[$provinceCode][$districtCode] ?? null;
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
