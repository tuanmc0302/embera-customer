<?php

namespace App\Infrastructure\Persistence\Setting;

use App\Domain\Setting\Contracts\SettingAssetStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalSettingAssetStorage implements SettingAssetStorageInterface
{
    public function store(object $file, string $key): array
    {
        /** @var UploadedFile $file */
        $directory = 'settings';

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $baseName = Str::slug($key) ?: 'setting';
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
