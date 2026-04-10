<?php

namespace App\Infrastructure\Persistence\Setting;

use App\Domain\Setting\Contracts\SettingAssetStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class LocalSettingAssetStorage implements SettingAssetStorageInterface
{
    public function store(object $file, string $key): array
    {
        /** @var UploadedFile $file */
        $directory = public_path('media/settings');

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $baseName = Str::slug($key) ?: 'setting';
        $filename = "{$baseName}.{$extension}";
        $suffix = 1;

        while (file_exists($directory.DIRECTORY_SEPARATOR.$filename)) {
            $filename = "{$baseName}-{$suffix}.{$extension}";
            $suffix++;
        }

        $file->move($directory, $filename);

        return [
            'url' => asset("media/settings/{$filename}"),
        ];
    }
}
