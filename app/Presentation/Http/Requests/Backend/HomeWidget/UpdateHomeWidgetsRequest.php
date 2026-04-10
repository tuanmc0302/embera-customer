<?php

namespace App\Presentation\Http\Requests\Backend\HomeWidget;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeWidgetsRequest extends FormRequest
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
            'settings.vi.widgets' => ['required', 'array'],
            'settings.en.widgets' => ['required', 'array'],
            'settings.vi.widgets.*.component_key' => ['required', 'string'],
            'settings.en.widgets.*.component_key' => ['required', 'string'],
            'settings.vi.widgets.*.title_override' => ['nullable', 'string', 'max:255'],
            'settings.en.widgets.*.title_override' => ['nullable', 'string', 'max:255'],
            'settings.vi.widgets.*.is_enabled' => ['nullable', 'boolean'],
            'settings.en.widgets.*.is_enabled' => ['nullable', 'boolean'],
            'settings.vi.widgets.*.sort_order' => ['required', 'integer', 'min:1'],
            'settings.en.widgets.*.sort_order' => ['required', 'integer', 'min:1'],
        ];
    }
}
