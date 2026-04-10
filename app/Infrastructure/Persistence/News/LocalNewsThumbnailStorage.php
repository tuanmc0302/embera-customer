<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsThumbnailStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class LocalNewsThumbnailStorage implements NewsThumbnailStorageInterface
{
    public function store(object $file, string $name): array
    {
        /** @var UploadedFile $file */
        $year = date('Y');
        $month = date('m');
        $directory = public_path("media/news/thumbnails/{$year}/{$month}");

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $this->generateFilename($directory, $name, $extension);

        $file->move($directory, $filename);

        return [
            'url' => asset("media/news/thumbnails/{$year}/{$month}/{$filename}"),
        ];
    }

    private function generateFilename(string $directory, string $name, string $extension): string
    {
        $baseName = Str::slug($name) ?: 'bai-viet';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (file_exists($directory.DIRECTORY_SEPARATOR.$filename)) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        return $filename;
    }
}
