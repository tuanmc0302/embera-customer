<?php

namespace App\UseCases\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;

class DeleteShop
{
    public function __construct(
        private readonly ShopRepositoryInterface $shopRepository
    ) {
    }

    public function handle(int $id): void
    {
        $this->shopRepository->delete($id);
    }
}
