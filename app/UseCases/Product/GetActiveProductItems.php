<?php

namespace App\UseCases\Product;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Collection;

class GetActiveProductItems
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {
    }

    public function handle(string $locale): Collection
    {
        return $this->productRepository->getActiveByLocale($locale);
    }
}
