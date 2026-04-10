<?php

namespace App\Presentation\Http\Requests\Backend\News;

use Illuminate\Foundation\Http\FormRequest;

class UploadNewsArticleImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'upload' => ['required', 'image', 'max:5120'],
        ];
    }
}
