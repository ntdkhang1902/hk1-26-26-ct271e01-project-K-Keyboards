<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post');

        return [
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:40'],
            // Chi cho phep duong dan noi bo (/...) hoac http(s) de tranh javascript: URL
            'link' => ['nullable', 'string', 'max:255', 'regex:#^(/|https?://)#'],
            'position' => ['required', 'integer', 'min:0', 'max:999'],
            'image' => [$creating ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'tiêu đề', 'subtitle' => 'mô tả', 'button_text' => 'chữ trên nút', 'link' => 'liên kết', 'position' => 'thứ tự', 'image' => 'ảnh banner'];
    }

    public function messages(): array
    {
        return ['link.regex' => 'Liên kết phải bắt đầu bằng "/" hoặc "http(s)://".'];
    }
}
