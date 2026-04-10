<?php

namespace App\UseCases\Guide;

use App\Domain\Guide\Contracts\GuideImageStorageInterface;
use App\Domain\Guide\Contracts\GuideRepositoryInterface;
use Illuminate\Http\UploadedFile;

class UpdateGuideItem
{
    public function __construct(
        private readonly GuideRepositoryInterface $guideRepository,
        private readonly GuideImageStorageInterface $guideImageStorage,
    ) {
    }

    public function handle(int $id, array $data): void
    {
        $payload = [
            'locale' => $data['locale'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $payload['image_path'] = $this->guideImageStorage->store($data['image'], $data['locale'], $data['title'])['url'];
        }

        $this->guideRepository->update($id, $payload);
    }
}
