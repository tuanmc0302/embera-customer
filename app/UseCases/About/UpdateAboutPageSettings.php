<?php

namespace App\UseCases\About;

use App\Domain\About\Contracts\AboutPageSettingRepositoryInterface;

class UpdateAboutPageSettings
{
    public function __construct(
        private readonly AboutPageSettingRepositoryInterface $aboutPageSettingRepository
    ) {
    }

    public function handle(array $settings): void
    {
        $this->aboutPageSettingRepository->updateMany($settings);
    }
}
