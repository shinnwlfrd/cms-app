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
        ];
    }
}
