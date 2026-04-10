<?php

namespace App\UseCases\HomeWidget;

use App\Domain\HomeWidget\Contracts\HomeWidgetRepositoryInterface;

class UpdateHomeWidgets
{
    public function __construct(
        private readonly HomeWidgetRepositoryInterface $homeWidgetRepository
    ) {
    }

    public function handle(array $settings): void
    {
        $this->homeWidgetRepository->updateMany($settings);
    }
}
