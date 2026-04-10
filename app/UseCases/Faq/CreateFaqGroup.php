<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use App\Models\FaqGroup;

class CreateFaqGroup
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(array $data): FaqGroup
    {
        return $this->faqRepository->createGroupWithItems($data);
    }
}
