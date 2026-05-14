<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,'.($this->category ? $this->category->id : 'NULL'),
            'type' => 'required|string|max:50',
            'parent_id' => 'nullable|exists:categories,id|not_in:'.($this->category ? $this->category->id : ''),
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }
}
