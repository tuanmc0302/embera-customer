<?php

namespace App\Domain\News\Contracts;

interface NewsEditorImageStorageInterface
{
    /**
     * @param \Illuminate\Http\UploadedFile $file
     * @return array{url:string}
     */
    public function store(object $file): array;
}
