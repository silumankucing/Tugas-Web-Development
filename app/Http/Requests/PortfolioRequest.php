<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? Str::slug((string) $this->input('slug')) : null,
            'technologies' => array_values(array_filter((array) $this->input('technologies', []))),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'published_at' => ['nullable', 'date'],
            'technologies' => ['required', 'array', 'min:1'],
            'technologies.*' => [
                'integer',
                'distinct',
                Rule::exists('technologies', 'id'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul portofolio',
            'slug' => 'slug',
            'description' => 'deskripsi proyek',
            'image' => 'gambar portofolio',
            'published_at' => 'tanggal publikasi',
            'technologies' => 'teknologi',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul portofolio wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.min' => 'Deskripsi proyek minimal :min karakter.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'technologies.required' => 'Pilih minimal satu teknologi yang digunakan.',
            'technologies.min' => 'Pilih minimal satu teknologi yang digunakan.',
            'technologies.*.exists' => 'Teknologi yang dipilih tidak valid.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
        ];
    }
}
