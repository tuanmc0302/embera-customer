<?php

namespace App\Domain\Guide\Contracts;

interface GuideImageStorageInterface
{
    /**
     * @param \Illuminate\Http\UploadedFile $file
     * @return array{url:string}
     */
    public function store(object $file, string $locale, string $title): array;
}
