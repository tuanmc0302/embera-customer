<?php

namespace App\UseCases\Product;

use App\Domain\Product\Contracts\ProductImageStorageInterface;
use App\Domain\Product\Contracts\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;

class CreateProductItem
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ProductImageStorageInterface $productImageStorage,
    ) {
    }

    public function handle(array $data): void
    {
        $payload = [
            'locale' => $data['locale'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'size_spec' => $data['size_spec'] ?? null,
            'slots_spec' => $data['slots_spec'] ?? null,
            'power_spec' => $data['power_spec'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'image_path' => null,
        ];

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $payload['image_path'] = $this->productImageStorage->store($data['image'], $data['locale'], $data['title'])['url'];
        }

        $this->productRepository->create($payload);
    }
}
