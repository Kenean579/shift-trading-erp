<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        // Add specific validation rules based on schema
        return [
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'batch_id' => 'nullable|exists:batches,id',
            'quantity_change' => 'required|numeric',
            'movement_type' => 'required|string',
            'unit_id' => 'required|exists:units,id',
            'reference_type' => 'nullable|string',
            'reference_id' => 'nullable|integer',
            'notes' => 'nullable|string',
        ];
    }
}
