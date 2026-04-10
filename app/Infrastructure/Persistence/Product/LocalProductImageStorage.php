<?php

namespace App\Infrastructure\Persistence\Product;

use App\Domain\Product\Contracts\ProductImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class LocalProductImageStorage implements ProductImageStorageInterface
{
    public function store(object $file, string $locale, string $title): array
    {
        /** @var UploadedFile $file */
        $directory = public_path('media/products/'.trim($locale));

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $baseName = Str::slug($title) ?: 'product-item';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (file_exists($directory.DIRECTORY_SEPARATOR.$filename)) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        $file->move($directory, $filename);

        return [
            'url' => asset("media/products/{$locale}/{$filename}"),
        ];
    }
}
