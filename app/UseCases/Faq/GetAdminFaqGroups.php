<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use Illuminate\Support\Collection;

class GetAdminFaqGroups
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(): Collection
    {
        return $this->faqRepository->getAdminGroups();
    }
}
