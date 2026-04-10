<?php

namespace App\Infrastructure\Persistence\Guide;

use App\Domain\Guide\Contracts\GuideImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class LocalGuideImageStorage implements GuideImageStorageInterface
{
    public function store(object $file, string $locale, string $title): array
    {
        /** @var UploadedFile $file */
        $directory = public_path('media/guides/'.trim($locale));

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $baseName = Str::slug($title) ?: 'guide-item';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (file_exists($directory.DIRECTORY_SEPARATOR.$filename)) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        $file->move($directory, $filename);

        return [
            'url' => asset("media/guides/{$locale}/{$filename}"),
        ];
    }
}
