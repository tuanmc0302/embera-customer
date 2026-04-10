<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;

class DeleteFaqGroup
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(int $id): void
    {
        $this->faqRepository->deleteGroup($id);
    }
}
