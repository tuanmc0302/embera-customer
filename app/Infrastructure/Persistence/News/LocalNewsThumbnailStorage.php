<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsThumbnailStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalNewsThumbnailStorage implements NewsThumbnailStorageInterface
{
    public function store(object $file, string $name): array
    {
        /** @var UploadedFile $file */
        $year = date('Y');
        $month = date('m');
        $directory = "news/thumbnails/{$year}/{$month}";

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $this->generateFilename($directory, $name, $extension);
        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return [
            'url' => Storage::url("{$directory}/{$filename}"),
        ];
    }

    private function generateFilename(string $directory, string $name, string $extension): string
    {
        $baseName = Str::slug($name) ?: 'bai-viet';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (Storage::disk('public')->exists("{$directory}/{$filename}")) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        return $filename;
    }
}
