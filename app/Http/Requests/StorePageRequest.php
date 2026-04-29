<?php

namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Sesuaikan dengan policy atau gate auth project Anda
        return true;
    }

    public function rules(): array
    {
        return [
            'title'          => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:pages,slug'],
            'layout'         => ['nullable', Rule::in(Page::LAYOUTS)],
            'status'         => ['nullable', Rule::in(Page::STATUSES)],
            'content'        => ['nullable', 'array'],
            'content.*.type' => ['required', 'string'],
            'content.*.data' => ['required', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul halaman wajib diisi.',
            'slug.unique'    => 'Slug sudah digunakan halaman lain.',
            'layout.in'      => 'Layout halaman tidak valid.',
            'status.in'      => 'Status harus draft atau published.',
            'content.*.type.required' => 'Setiap block harus memiliki type.',
            'content.*.data.required' => 'Setiap block harus memiliki data.',
        ];
    }
}
