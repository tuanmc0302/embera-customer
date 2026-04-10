<?php

namespace App\UseCases\Guide;

use App\Domain\Guide\Contracts\GuideRepositoryInterface;
use App\Models\GuideItem;

class FindGuideItem
{
    public function __construct(
        private readonly GuideRepositoryInterface $guideRepository,
    ) {
    }

    public function handle(int $id): ?GuideItem
    {
        return $this->guideRepository->findById($id);
    }
}
