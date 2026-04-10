<?php

namespace App\Presentation\Http\Requests\Backend\Management;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shopId = $this->route('shop')?->id;

        return [
            'shop_id' => ['required', 'string', 'max:64', Rule::unique('wp_shops', 'shop_id')->ignore($shopId)],
            'shop_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'province' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'shop_tel' => ['nullable', 'string', 'max:64'],
            'business_hours' => ['nullable', 'string', 'max:255'],
            'currency' => ['nullable', 'string', 'max:16'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'country_code' => ['nullable', 'string', 'max:16'],
            'slots_on' => ['nullable', 'integer', 'min:0'],
            'slots_off' => ['nullable', 'integer', 'min:0'],
            'available' => ['nullable', 'boolean'],
            'open_all_day' => ['nullable', 'boolean'],
            'close_all_day' => ['nullable', 'boolean'],
        ];
    }
}
