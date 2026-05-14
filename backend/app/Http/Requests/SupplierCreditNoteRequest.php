<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierCreditNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        // Add specific validation rules based on schema
        return [
            // Example generic rule
            // 'name' => 'required|string|max:255',
        ];
    }
}
