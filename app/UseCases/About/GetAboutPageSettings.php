<?php

namespace App\UseCases\About;

use App\Domain\About\Contracts\AboutPageSettingRepositoryInterface;

class GetAboutPageSettings
{
    public function __construct(
        private readonly AboutPageSettingRepositoryInterface $aboutPageSettingRepository
    ) {
    }

    public function handle(): array
    {
        return $this->aboutPageSettingRepository->getAll();
    }
}
