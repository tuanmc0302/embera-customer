<?php

namespace App\UseCases\Map;

use App\Domain\Map\Contracts\ShopMapRepositoryInterface;

class GetAvailableShops
{
    public function __construct(
        private readonly ShopMapRepositoryInterface $shopMapRepository,
    ) {
    }

    public function handle(): array
    {
        return $this->shopMapRepository->getAvailableShops();
    }
}
