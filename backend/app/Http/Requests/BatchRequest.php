<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'batch_number' => 'required|string|max:100|unique:batches,batch_number,'.($this->batch ? $this->batch->id : 'NULL'),
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:manufacturing_date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_per_unit' => 'nullable|numeric|min:0',
        ];
    }
}
