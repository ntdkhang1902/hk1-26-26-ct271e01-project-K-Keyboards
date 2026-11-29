<?php

namespace App\Http\Requests\Admin;

use App\Models\KeyboardVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VariantRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => strtoupper(trim((string) $this->input('sku'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('variant')?->id;
        $creating = $this->isMethod('post');

        return [
            'sku' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('keyboard_variants')->ignore($id)],
            'color' => ['required', 'string', 'max:60'],
            'color_hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'keycap_hex' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'layout' => ['required', Rule::in(KeyboardVariant::LAYOUTS)],
            'connection_type' => ['required', Rule::in(KeyboardVariant::CONNECTIONS)],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'cost_price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            // Ton kho chi khai bao khi tao moi; ve sau thay doi qua module Kho hang de co log.
            'stock' => [$creating ? 'required' : 'prohibited', 'integer', 'min:0', 'max:100000'],
            'specs.battery' => ['nullable', 'string', 'max:150'],
            'specs.connection_standard' => ['nullable', 'string', 'max:150'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sku' => 'SKU', 'color' => 'màu sắc', 'color_hex' => 'màu vỏ', 'keycap_hex' => 'màu keycap',
            'price' => 'giá bán', 'cost_price' => 'giá vốn', 'stock' => 'tồn kho',
        ];
    }
}
