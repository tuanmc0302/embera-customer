<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsThumbnailStorageInterface;
use Illuminate\Http\UploadedFile;

class StoreNewsThumbnail
{
    public function __construct(
        private readonly NewsThumbnailStorageInterface $newsThumbnailStorage,
    ) {
    }

    /**
     * @return array{url:string}
     */
    public function handle(UploadedFile $file, string $name): array
    {
        return $this->newsThumbnailStorage->store($file, $name);
    }
}
