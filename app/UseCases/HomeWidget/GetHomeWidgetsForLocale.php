<?php

namespace App\UseCases\HomeWidget;

use App\Domain\HomeWidget\Contracts\HomeWidgetRepositoryInterface;

class GetHomeWidgetsForLocale
{
    public function __construct(
        private readonly HomeWidgetRepositoryInterface $homeWidgetRepository
    ) {
    }

    public function handle(string $locale): array
    {
        return $this->homeWidgetRepository->getForLocale($locale);
    }
}
