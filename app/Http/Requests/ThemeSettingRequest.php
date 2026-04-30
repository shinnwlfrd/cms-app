<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ThemeSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'gradient.direction' => ['required', Rule::in(['to right', 'to left', 'to top', 'to bottom'])],
            'gradient.colors' => ['required', 'array', 'size:2'],
            'gradient.colors.*' => ['required', Rule::in(['primary', 'secondary', 'text'])],
            'navbar.brand_text' => ['required', 'string', 'max:80'],
            'navbar.brand_url' => ['required', 'string', 'max:255'],
            'navbar.items' => ['nullable', 'array'],
            'navbar.items.*.label' => ['required', 'string', 'max:80'],
            'navbar.items.*.page_slug' => ['nullable', 'string', 'max:255'],
            'navbar.items.*.children' => ['nullable', 'array'],
            'navbar.items.*.children.*.label' => ['required', 'string', 'max:80'],
            'navbar.items.*.children.*.page_slug' => ['nullable', 'string', 'max:255'],
            'navbar.design.variant' => ['required', Rule::in(['solid', 'glass', 'outline'])],
            'navbar.design.accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.dropdown_background_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.dropdown_text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.container_width' => ['required', 'integer', 'between:720,1600'],
            'navbar.design.padding_x' => ['required', 'integer', 'between:0,80'],
            'navbar.design.padding_y' => ['required', 'integer', 'between:0,48'],
            'navbar.design.border_radius' => ['required', 'integer', 'between:0,48'],
            'navbar.design.idle.background_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.idle.text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.idle.border_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.idle.shadow_opacity' => ['required', 'integer', 'between:0,40'],
            'navbar.design.scroll.background_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.scroll.text_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.scroll.border_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar.design.scroll.shadow_opacity' => ['required', 'integer', 'between:0,40'],
        ];
    }

    public function messages(): array
    {
        return [
            'primary_color.regex' => 'Primary color harus berupa hex 6 digit.',
            'secondary_color.regex' => 'Secondary color harus berupa hex 6 digit.',
            'text_color.regex' => 'Text color harus berupa hex 6 digit.',
            'gradient.direction.in' => 'Arah gradient tidak diizinkan.',
            'gradient.colors.size' => 'Gradient harus menggunakan tepat 2 warna.',
            'gradient.colors.*.in' => 'Warna gradient harus diambil dari palette global.',
            'navbar.brand_text.required' => 'Nama brand navbar wajib diisi.',
            'navbar.items.*.label.required' => 'Nama menu navbar wajib diisi.',
            'navbar.items.*.children.*.label.required' => 'Nama submenu navbar wajib diisi.',
            'navbar.design.variant.in' => 'Varian navbar tidak valid.',
        ];
    }
}
