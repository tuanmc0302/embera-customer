<?php

namespace App\UseCases\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;

class GetFrontendFaqGroups
{
    public function __construct(
        private readonly FaqRepositoryInterface $faqRepository
    ) {
    }

    public function handle(string $locale): array
    {
        $groups = $this->faqRepository->getFrontendGroups($locale);

        if ($groups->isEmpty()) {
            return collect(trans('frontend.pages.faqs.groups'))
                ->map(fn (array $group) => [
                    'title' => $group['title'],
                    'items' => collect($group['items'])
                        ->map(fn (array $item) => [
                            'question' => $item['question'],
                            'answer' => $item['answer'],
                        ])->all(),
                ])
                ->all();
        }

        return $groups
            ->map(fn ($group) => [
                'title' => $group->title,
                'items' => $group->items->map(fn ($item) => [
                    'question' => $item->question,
                    'answer' => $item->answer,
                ])->all(),
            ])
            ->all();
    }
}
