<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required', 'string', 'max:255',
                Rule::unique('achievements', 'slug')->ignore($this->route('achievement')?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['Internasional', 'Nasional', 'Wilayah'])],
            'year' => ['required', 'digits:4', 'numeric', 'min:1900', 'max:2100'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title', ''))),
        ]);
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug prestasi sudah digunakan.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
