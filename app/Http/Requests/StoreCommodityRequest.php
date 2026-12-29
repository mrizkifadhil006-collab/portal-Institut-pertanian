<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommodityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $role = $this->user()?->role;

        return in_array($role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $commodity = $this->route('commodity');
        $commodityId = is_object($commodity) ? $commodity->id : $commodity;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('commodities', 'slug')->ignore($commodityId),
            ],
            'variety' => ['nullable', 'string', 'max:120'],
            'plot_location' => ['required', 'string', 'max:150'],
            'planting_season' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}