<?php

namespace App\UseCases\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;
use App\Models\WpShop;

class CreateShop
{
    public function __construct(
        private readonly ShopRepositoryInterface $shopRepository
    ) {
    }

    public function handle(array $data): WpShop
    {
        return $this->shopRepository->create($this->payload($data));
    }

    private function payload(array $validated): array
    {
        return [
            'shop_id' => $validated['shop_id'],
            'shop_name' => $validated['shop_name'],
            'address' => $validated['address'] ?? null,
            'province' => $validated['province'] ?? null,
            'district' => $validated['district'] ?? null,
            'city' => $validated['city'] ?? null,
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'shop_tel' => $validated['shop_tel'] ?? null,
            'business_hours' => $validated['business_hours'] ?? null,
            'currency' => $validated['currency'] ?? null,
            'deposit' => $validated['deposit'] ?? null,
            'country_code' => $validated['country_code'] ?? '84',
            'slots_on' => $validated['slots_on'] ?? 0,
            'slots_off' => $validated['slots_off'] ?? 0,
            'available' => (bool) ($validated['available'] ?? false),
            'open_all_day' => (bool) ($validated['open_all_day'] ?? false),
            'close_all_day' => (bool) ($validated['close_all_day'] ?? false),
        ];
    }
}
