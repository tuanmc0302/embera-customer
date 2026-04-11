<?php

namespace App\Infrastructure\Persistence\Guide;

use App\Domain\Guide\Contracts\GuideImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalGuideImageStorage implements GuideImageStorageInterface
{
    public function store(object $file, string $locale, string $title): array
    {
        /** @var UploadedFile $file */
        $locale = trim($locale);
        $directory = "guides/{$locale}";

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $baseName = Str::slug($title) ?: 'guide-item';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (Storage::disk('public')->exists("{$directory}/{$filename}")) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return [
            'url' => Storage::url("{$directory}/{$filename}"),
        ];
    }
}
