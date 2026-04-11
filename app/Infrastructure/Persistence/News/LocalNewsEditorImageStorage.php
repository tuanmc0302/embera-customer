<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsEditorImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalNewsEditorImageStorage implements NewsEditorImageStorageInterface
{
    public function store(object $file): array
    {
        /** @var UploadedFile $file */
        $year = date('Y');
        $month = date('m');
        $directory = "news/editor/{$year}/{$month}";

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString().'.'.$extension;

        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return [
            'url' => Storage::url("{$directory}/{$filename}"),
        ];
    }
}
