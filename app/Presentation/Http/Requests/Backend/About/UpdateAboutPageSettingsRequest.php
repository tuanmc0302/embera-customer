<?php

namespace App\Presentation\Http\Requests\Backend\About;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutPageSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.vi' => ['required', 'array'],
            'settings.en' => ['required', 'array'],
            'settings.vi.hero_title' => ['nullable', 'string', 'max:255'],
            'settings.en.hero_title' => ['nullable', 'string', 'max:255'],
            'settings.vi.hero_excerpt' => ['nullable', 'string'],
            'settings.en.hero_excerpt' => ['nullable', 'string'],
            'settings.vi.sections' => ['nullable', 'array'],
            'settings.en.sections' => ['nullable', 'array'],
            'settings.vi.sections.*.name' => ['nullable', 'string', 'max:255'],
            'settings.en.sections.*.name' => ['nullable', 'string', 'max:255'],
            'settings.vi.sections.*.content' => ['nullable', 'string'],
            'settings.en.sections.*.content' => ['nullable', 'string'],
            'settings.vi.sections.*.values' => ['nullable', 'array'],
            'settings.en.sections.*.values' => ['nullable', 'array'],
            'settings.vi.sections.*.values.*.title' => ['nullable', 'string', 'max:255'],
            'settings.en.sections.*.values.*.title' => ['nullable', 'string', 'max:255'],
            'settings.vi.sections.*.values.*.description' => ['nullable', 'string'],
            'settings.en.sections.*.values.*.description' => ['nullable', 'string'],
        ];
    }
}
