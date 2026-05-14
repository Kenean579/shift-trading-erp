<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        // Add specific validation rules based on schema
        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,'.($this->product ? $this->product->id : 'NULL'),
            'description' => 'nullable|string',
            'base_unit_id' => 'required|exists:units,id',
            'is_active' => 'boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'attributes' => 'nullable|array',
            'attributes.*.attribute_definition_id' => 'required|exists:attribute_definitions,id',
            'attributes.*.value' => 'required',
        ];
    }
}
