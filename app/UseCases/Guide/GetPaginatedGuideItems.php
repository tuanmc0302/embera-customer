<?php

namespace App\UseCases\Guide;

use App\Domain\Guide\Contracts\GuideRepositoryInterface;

class GetPaginatedGuideItems
{
    public function __construct(
        private readonly GuideRepositoryInterface $guideRepository,
    ) {
    }

    public function handle(array $filters = []): array
    {
        return [
            'items' => $this->guideRepository->paginate($filters),
            'filters' => $filters,
        ];
    }
}
