<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'keyboard_variant_id' => ['required', 'exists:keyboard_variants,id'],
            'type' => ['required', Rule::in(['import', 'export'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'unit_cost' => ['nullable', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['keyboard_variant_id' => 'phiên bản', 'type' => 'loại phiếu', 'quantity' => 'số lượng', 'unit_cost' => 'giá nhập'];
    }
}
