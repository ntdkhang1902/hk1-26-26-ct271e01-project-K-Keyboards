<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('name', '')),
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('product')?->id;
        $specRules = [];
        foreach (array_keys(Product::SPEC_LABELS) as $key) {
            $specRules["specs.$key"] = ['nullable', 'string', 'max:150'];
        }

        return [
            'brand_id' => ['required', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('products')->ignore($id)],
            'slug' => ['required', 'string', 'max:180', Rule::unique('products')->ignore($id)],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'specs' => ['nullable', 'array'],
            ...$specRules,
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['brand_id' => 'hãng', 'category_id' => 'danh mục', 'code' => 'mã sản phẩm', 'image' => 'ảnh'];
    }
}
