<?php

namespace App\Domain\Setting\Contracts;

interface SettingAssetStorageInterface
{
    /**
     * @param \Illuminate\Http\UploadedFile $file
     * @return array{url:string}
     */
    public function store(object $file, string $key): array;
}
