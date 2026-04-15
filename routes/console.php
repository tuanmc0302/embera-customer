<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use App\UseCases\Map\GetActiveShopsGroupedByArea;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('shops:import-json {path}', function (string $path) {
    if (!is_file($path)) {
        $this->error("Không tìm thấy file: {$path}");

        return self::FAILURE;
    }

    $contents = file_get_contents($path);

    if ($contents === false) {
        $this->error("Không đọc được file: {$path}");

        return self::FAILURE;
    }

    $payload = json_decode($contents, true);

    if (!is_array($payload)) {
        $this->error('JSON không hợp lệ.');

        return self::FAILURE;
    }

    $shops = data_get($payload, 'data.shops', []);

    if (!is_array($shops) || $shops === []) {
        $this->warn('Không có dữ liệu shop trong JSON.');

        return self::SUCCESS;
    }

    $now = now();
    $rows = [];

    foreach ($shops as $shop) {
        $profile = is_array($shop['profile'] ?? null) ? $shop['profile'] : [];
        $address = trim((string) ($profile['address'] ?? ''));
        $segments = array_values(array_filter(array_map(
            static fn ($part) => trim((string) $part),
            explode(',', $address)
        )));

        $province = $segments !== [] ? end($segments) : null;
        $district = count($segments) >= 2 ? $segments[count($segments) - 2] : null;

        $rows[] = [
            'shop_id' => (string) ($profile['shop_id'] ?? $shop['id'] ?? ''),
            'shop_name' => (string) ($profile['shop_name'] ?? ''),
            'image_l' => (string) ($profile['image_l'] ?? ''),
            'image_s' => (string) ($profile['image_s'] ?? ''),
            'address' => $address !== '' ? $address : null,
            'business_hours' => (string) ($profile['business_hours'] ?? ''),
            'lat' => is_numeric($profile['lat'] ?? null) ? (float) $profile['lat'] : null,
            'lng' => is_numeric($profile['lng'] ?? null) ? (float) $profile['lng'] : null,
            'currency' => (string) ($profile['currency'] ?? ''),
            'deposit' => is_numeric($profile['deposit'] ?? null) ? (float) $profile['deposit'] : null,
            'shop_tel' => (string) ($profile['shop_tel'] ?? ''),
            'country_code' => (string) ($profile['country_code'] ?? ''),
            'city' => $province,
            'district' => $district,
            'province' => $province,
            'available' => (bool) ($shop['available'] ?? false),
            'open_all_day' => (bool) ($profile['open_all_day'] ?? false),
            'close_all_day' => (bool) ($profile['close_all_day'] ?? false),
            'distance' => is_numeric($shop['distance'] ?? null) ? (float) $shop['distance'] : null,
            'slots_on' => (int) ($shop['slots_on'] ?? 0),
            'slots_off' => (int) ($shop['slots_off'] ?? 0),
            'pricing_json' => isset($shop['pricing']) ? json_encode($shop['pricing'], JSON_UNESCAPED_UNICODE) : null,
            'pricing_str' => isset($shop['pricing_str']) ? json_encode($shop['pricing_str'], JSON_UNESCAPED_UNICODE) : null,
            'last_updated' => $now,
            'updated_at' => $now,
            'created_at' => $now,
        ];
    }

    DB::connection('wordpress')
        ->table('shops')
        ->upsert(
            $rows,
            ['shop_id'],
            [
                'shop_name',
                'image_l',
                'image_s',
                'address',
                'business_hours',
                'lat',
                'lng',
                'currency',
                'deposit',
                'shop_tel',
                'country_code',
                'city',
                'district',
                'province',
                'available',
                'open_all_day',
                'close_all_day',
                'distance',
                'slots_on',
                'slots_off',
                'pricing_json',
                'pricing_str',
                'last_updated',
                'updated_at',
            ]
        );

    $this->info('Đã import '.count($rows).' điểm bán vào wp_shops.');

    return self::SUCCESS;
})->purpose('Import danh sách điểm bán từ JSON vào bảng wp_shops');

Artisan::command('shops:write-location-config', function (GetActiveShopsGroupedByArea $getActiveShopsGroupedByArea) {
    $areas = $getActiveShopsGroupedByArea->handle();
    $cities = [];
    $districts = [];

    foreach ($areas as $area) {
        $city = trim((string) ($area['province'] ?? ''));

        if ($city === '') {
            continue;
        }

        $cities[] = $city;
        $districts[$city] = [];

        foreach ($area['districts'] ?? [] as $district) {
            $districtName = trim((string) ($district['district'] ?? ''));

            if ($districtName !== '') {
                $districts[$city][] = $districtName;
            }
        }

        $districts[$city] = array_values(array_unique($districts[$city]));
    }

    $payload = [
        'generated_at' => now()->toDateTimeString(),
        'cities' => array_values(array_unique($cities)),
        'districts' => $districts,
    ];

    $content = "<?php\n\nreturn ".var_export($payload, true).";\n";
    file_put_contents(config_path('embera_shop_locations.php'), $content);

    $this->info('Wrote '.count($payload['cities']).' cities to config/embera_shop_locations.php.');

    return self::SUCCESS;
})->purpose('Write unique active shop city and district config from wp_shops');
