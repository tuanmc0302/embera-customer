<?php

namespace App\Infrastructure\Persistence\Product;

use App\Domain\Product\Contracts\ProductImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalProductImageStorage implements ProductImageStorageInterface
{
    public function store(object $file, string $locale, string $title): array
    {
        /** @var UploadedFile $file */
        $locale = trim($locale);
        $directory = "products/{$locale}";

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $baseName = Str::slug($title) ?: 'product-item';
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
