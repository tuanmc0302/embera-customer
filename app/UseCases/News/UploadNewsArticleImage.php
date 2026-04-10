<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsEditorImageStorageInterface;
use Illuminate\Http\UploadedFile;

class UploadNewsArticleImage
{
    public function __construct(
        private readonly NewsEditorImageStorageInterface $newsEditorImageStorage,
    ) {
    }

    /**
     * @return array{url:string}
     */
    public function handle(UploadedFile $file): array
    {
        return $this->newsEditorImageStorage->store($file);
    }
}
