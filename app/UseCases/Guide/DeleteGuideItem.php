<?php

namespace App\UseCases\Guide;

use App\Domain\Guide\Contracts\GuideRepositoryInterface;

class DeleteGuideItem
{
    public function __construct(
        private readonly GuideRepositoryInterface $guideRepository,
    ) {
    }

    public function handle(int $id): void
    {
        $this->guideRepository->delete($id);
    }
}
