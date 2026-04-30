<?php

namespace App\Http\Requests;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($pageId)],
            'page_type' => ['nullable', Rule::in(Page::PAGE_TYPES)],
            'layout' => ['nullable', Rule::in(Page::LAYOUTS)],
            'status' => ['nullable', Rule::in(Page::STATUSES)],
            'visibility' => ['nullable', Rule::in(Page::VISIBILITIES)],
            'visibility_roles' => ['nullable', 'array'],
            'visibility_roles.*' => ['string', Rule::in(Page::VISIBILITY_ROLES)],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'open_graph' => ['nullable', 'array'],
            'background_color' => ['nullable', 'string', 'max:20'],
            'published_at' => ['nullable', 'date'],
            'builder_sections' => ['nullable', 'array'],
            'data_schema' => ['nullable', 'array'],
            'data_entries' => ['nullable', 'array'],
            'data_query' => ['nullable', 'array'],
            'content' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'          => 'Judul halaman wajib diisi.',
            'slug.unique'             => 'Slug sudah digunakan halaman lain.',
            'layout.in'               => 'Layout halaman tidak valid.',
            'status.in'               => 'Status harus draft atau published.',
        ];
    }
}
