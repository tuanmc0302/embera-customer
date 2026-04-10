<?php

namespace App\Presentation\Http\Requests\Backend\News;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsArticleOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
