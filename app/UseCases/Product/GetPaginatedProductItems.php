<?php

namespace App\UseCases\Product;

use App\Domain\Product\Contracts\ProductRepositoryInterface;

class GetPaginatedProductItems
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {
    }

    public function handle(array $filters = []): array
    {
        return [
            'items' => $this->productRepository->paginate($filters),
            'filters' => $filters,
        ];
    }
}
