<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttributeDefinitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:text,number,date,select,boolean',
            'options' => 'nullable|array',
            'category_id' => 'nullable|exists:categories,id',
            'is_required' => 'boolean',
        ];
    }
}
