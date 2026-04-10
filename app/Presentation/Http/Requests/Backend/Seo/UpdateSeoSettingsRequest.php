<?php

namespace App\Presentation\Http\Requests\Backend\Seo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeoSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.*' => ['required', 'array'],
            'settings.*.vi' => ['required', 'array'],
            'settings.*.en' => ['required', 'array'],
            'settings.*.vi.page_title' => ['nullable', 'string', 'max:255'],
            'settings.*.en.page_title' => ['nullable', 'string', 'max:255'],
            'settings.*.vi.meta_title' => ['nullable', 'string', 'max:255'],
            'settings.*.en.meta_title' => ['nullable', 'string', 'max:255'],
            'settings.*.vi.meta_description' => ['nullable', 'string', 'max:320'],
            'settings.*.en.meta_description' => ['nullable', 'string', 'max:320'],
            'settings.*.vi.meta_keywords' => ['nullable', 'string', 'max:255'],
            'settings.*.en.meta_keywords' => ['nullable', 'string', 'max:255'],
            'settings.*.vi.og_title' => ['nullable', 'string', 'max:255'],
            'settings.*.en.og_title' => ['nullable', 'string', 'max:255'],
            'settings.*.vi.og_description' => ['nullable', 'string', 'max:320'],
            'settings.*.en.og_description' => ['nullable', 'string', 'max:320'],
            'settings.*.vi.canonical_url' => ['nullable', 'url', 'max:255'],
            'settings.*.en.canonical_url' => ['nullable', 'url', 'max:255'],
            'settings.*.vi.robots' => ['nullable', Rule::in(['index,follow', 'noindex,follow', 'noindex,nofollow'])],
            'settings.*.en.robots' => ['nullable', Rule::in(['index,follow', 'noindex,follow', 'noindex,nofollow'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $allowedPageKeys = array_keys(config('frontend_seo_pages', []));

        $settings = collect($this->input('settings', []))
            ->filter(fn ($value, $key) => in_array($key, $allowedPageKeys, true))
            ->all();

        $this->merge([
            'settings' => $settings,
        ]);
    }
}
