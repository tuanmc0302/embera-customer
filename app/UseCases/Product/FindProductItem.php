<?php

namespace App\UseCases\Product;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Models\ProductItem;

class FindProductItem
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {
    }

    public function handle(int $id): ?ProductItem
    {
        return $this->productRepository->findById($id);
    }
}
