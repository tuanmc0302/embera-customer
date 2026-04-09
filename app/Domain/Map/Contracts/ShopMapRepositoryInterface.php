<?php

namespace App\Domain\Map\Contracts;

interface ShopMapRepositoryInterface
{
    public function getAvailableShops(): array;
}
