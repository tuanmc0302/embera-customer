<?php

namespace App\UseCases\Guide;

use App\Domain\Guide\Contracts\GuideRepositoryInterface;
use Illuminate\Support\Collection;

class GetActiveGuideItems
{
    public function __construct(
        private readonly GuideRepositoryInterface $guideRepository,
    ) {
    }

    public function handle(string $locale): Collection
    {
        return $this->guideRepository->getActiveByLocale($locale);
    }
}
