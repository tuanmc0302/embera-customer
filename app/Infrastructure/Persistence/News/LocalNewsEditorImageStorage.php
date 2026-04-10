<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsEditorImageStorageInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class LocalNewsEditorImageStorage implements NewsEditorImageStorageInterface
{
    public function store(object $file): array
    {
        /** @var UploadedFile $file */
        $directory = public_path('media/news/editor/'.date('Y').'/'.date('m'));

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString().'.'.$extension;

        $file->move($directory, $filename);

        return [
            'url' => asset('media/news/editor/'.date('Y').'/'.date('m').'/'.$filename),
        ];
    }
}
