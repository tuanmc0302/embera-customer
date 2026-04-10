<?php

namespace App\UseCases\Product;

use App\Domain\Product\Contracts\ProductRepositoryInterface;

class DeleteProductItem
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {
    }

    public function handle(int $id): void
    {
        $this->productRepository->delete($id);
    }
}
