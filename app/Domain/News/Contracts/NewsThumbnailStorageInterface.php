<?php

namespace App\Domain\News\Contracts;

interface NewsThumbnailStorageInterface
{
    /**
     * @param \Illuminate\Http\UploadedFile $file
     * @return array{url:string}
     */
    public function store(object $file, string $name): array;
}
