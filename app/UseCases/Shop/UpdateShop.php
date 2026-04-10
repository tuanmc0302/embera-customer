<?php

namespace App\UseCases\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;
use App\Models\WpShop;

class UpdateShop
{
    public function __construct(
        private readonly ShopRepositoryInterface $shopRepository
    ) {
    }

    public function handle(int $id, array $data): WpShop
    {
        return $this->shopRepository->update($id, [
            'shop_id' => $data['shop_id'],
            'shop_name' => $data['shop_name'],
            'address' => $data['address'] ?? null,
            'province' => $data['province'] ?? null,
            'district' => $data['district'] ?? null,
            'city' => $data['city'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'shop_tel' => $data['shop_tel'] ?? null,
            'business_hours' => $data['business_hours'] ?? null,
            'currency' => $data['currency'] ?? null,
            'deposit' => $data['deposit'] ?? null,
            'country_code' => $data['country_code'] ?? '84',
            'slots_on' => $data['slots_on'] ?? 0,
            'slots_off' => $data['slots_off'] ?? 0,
            'available' => (bool) ($data['available'] ?? false),
            'open_all_day' => (bool) ($data['open_all_day'] ?? false),
            'close_all_day' => (bool) ($data['close_all_day'] ?? false),
        ]);
    }
}
