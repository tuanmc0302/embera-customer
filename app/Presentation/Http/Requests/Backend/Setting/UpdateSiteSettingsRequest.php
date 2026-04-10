<?php

namespace App\Presentation\Http\Requests\Backend\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];

        foreach (config('site_settings.sections', []) as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                $rules['settings.'.$field['key']] = $this->rulesForType($field['type'] ?? 'text');
            }
        }

        return $rules;
    }

    private function rulesForType(string $type): array
    {
        return match ($type) {
            'image' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml,image/x-icon,image/vnd.microsoft.icon'],
            'email' => ['nullable', 'email', 'max:255'],
            'url' => ['nullable', 'url', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:50'],
            'textarea' => ['nullable', 'string'],
            default => ['nullable', 'string', 'max:2048'],
        };
    }
}
