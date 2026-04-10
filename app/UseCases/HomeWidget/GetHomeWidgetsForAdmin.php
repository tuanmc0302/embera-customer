<?php

namespace App\UseCases\HomeWidget;

use App\Domain\HomeWidget\Contracts\HomeWidgetRepositoryInterface;

class GetHomeWidgetsForAdmin
{
    public function __construct(
        private readonly HomeWidgetRepositoryInterface $homeWidgetRepository
    ) {
    }

    public function handle(): array
    {
        return $this->homeWidgetRepository->getForAdmin();
    }
}
