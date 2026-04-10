<?php

namespace App\UseCases\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;
use App\Models\WpShop;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FindShop
{
    public function __construct(
        private readonly ShopRepositoryInterface $shopRepository
    ) {
    }

    public function handle(int $id): WpShop
    {
        $shop = $this->shopRepository->findById($id);

        if (! $shop) {
            throw new ModelNotFoundException();
        }

        return $shop;
    }
}
