<?php

namespace App\Domain\Product\Contracts;

interface ProductImageStorageInterface
{
    /**
     * @param \Illuminate\Http\UploadedFile $file
     * @return array{url:string}
     */
    public function store(object $file, string $locale, string $title): array;
}
