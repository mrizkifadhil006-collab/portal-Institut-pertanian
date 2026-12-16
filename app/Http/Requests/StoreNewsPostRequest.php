<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreNewsPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('news_posts', 'slug')],
            'category' => ['required', 'string', 'max:100'],
            'author_name' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'array', 'min:1'],
            'body.*' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title', ''))),
            'body' => $this->paragraphs(),
        ]);
    }

    /** @return array<int, string> */
    private function paragraphs(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R+/', (string) $this->input('body', '')) ?: []),
            static fn (string $paragraph): bool => $paragraph !== '',
        ));
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'slug.unique' => 'Slug berita sudah digunakan.',
            'body.required' => 'Isi berita wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
