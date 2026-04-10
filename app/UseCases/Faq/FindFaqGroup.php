<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use App\Models\FaqGroup;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FindFaqGroup
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(int $id): FaqGroup
    {
        $group = $this->faqRepository->findGroupById($id);

        if (! $group) {
            throw new ModelNotFoundException();
        }

        return $group;
    }
}
