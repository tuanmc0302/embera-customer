<?php

namespace App\UseCases\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;

class GetPaginatedShops
{
    public function __construct(
        private readonly ShopRepositoryInterface $shopRepository
    ) {
    }

    public function handle(array $filters): array
    {
        return [
            'shops' => $this->shopRepository->paginate($filters),
            'provinces' => $this->shopRepository->getProvinces(),
            'filters' => [
                'keyword' => trim((string) ($filters['keyword'] ?? '')),
                'province' => trim((string) ($filters['province'] ?? '')),
                'available' => (string) ($filters['available'] ?? ''),
            ],
        ];
    }
}
