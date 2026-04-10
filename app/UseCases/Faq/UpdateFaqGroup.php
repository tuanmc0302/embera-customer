<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use App\Models\FaqGroup;

class UpdateFaqGroup
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(int $id, array $data): FaqGroup
    {
        return $this->faqRepository->updateGroupWithItems($id, $data);
    }
}
