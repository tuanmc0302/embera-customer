<?php

namespace App\Infrastructure\Persistence\Map;

use App\Domain\Map\Contracts\ShopMapRepositoryInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WordPressShopMapRepository implements ShopMapRepositoryInterface
{
    public function getAvailableShops(): array
    {
        try {
            $connection = DB::connection('wordpress');
            $schema = Schema::connection('wordpress');

            if (!$schema->hasTable('shops')) {
                return [];
            }

            return $connection
                ->table('shops')
                ->where('available', 1)
                ->orderBy('shop_name')
                ->get([
                    'id',
                    'shop_id',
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
                ])
                ->map(function (object $shop): array {
                    return [
                        'id' => (int) $shop->id,
                        'shop_id' => $shop->shop_id,
                        'shop_name' => $shop->shop_name,
                        'image_l' => $shop->image_l,
                        'image_s' => $shop->image_s,
                        'address' => $shop->address,
                        'business_hours' => $shop->business_hours,
                        'lat' => $shop->lat !== null ? (float) $shop->lat : null,
                        'lng' => $shop->lng !== null ? (float) $shop->lng : null,
                        'currency' => $shop->currency,
                        'deposit' => $shop->deposit !== null ? (float) $shop->deposit : null,
                        'shop_tel' => $shop->shop_tel,
                        'country_code' => $shop->country_code,
                        'city' => $shop->city,
                        'district' => $shop->district,
                        'province' => $shop->province,
                        'available' => (bool) $shop->available,
                        'open_all_day' => (bool) $shop->open_all_day,
                        'close_all_day' => (bool) $shop->close_all_day,
                        'distance' => $shop->distance !== null ? (float) $shop->distance : null,
                        'slots' => [
                            'on' => (int) $shop->slots_on,
                            'off' => (int) $shop->slots_off,
                        ],
                        'pricing' => $this->decodeJsonColumn($shop->pricing_json),
                        'pricing_str' => $this->decodeJsonColumn($shop->pricing_str),
                        'profile' => [
                            'shop_id' => $shop->shop_id,
                            'shop_name' => $shop->shop_name,
                            'image_l' => $shop->image_l,
                            'image_s' => $shop->image_s,
                            'address' => $shop->address,
                            'business_hours' => $shop->business_hours,
                            'lat' => $shop->lat !== null ? (float) $shop->lat : null,
                            'lng' => $shop->lng !== null ? (float) $shop->lng : null,
                            'currency' => $shop->currency,
                            'deposit' => $shop->deposit !== null ? (float) $shop->deposit : null,
                            'shop_tel' => $shop->shop_tel,
                            'country_code' => $shop->country_code,
                            'city' => $shop->city,
                            'district' => $shop->district,
                            'province' => $shop->province,
                            'open_all_day' => (bool) $shop->open_all_day,
                            'close_all_day' => (bool) $shop->close_all_day,
                        ],
                    ];
                })
                ->all();
        } catch (QueryException) {
            return [];
        }
    }

    private function decodeJsonColumn(?string $json): array
    {
        if (!$json) {
            return [];
        }

        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : [];
    }
}
