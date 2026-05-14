<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'batch_id' => 'nullable|exists:batches,id',
            'quantity_on_hand' => 'required|numeric|min:0',
            'quantity_reserved' => 'nullable|numeric|min:0',
            'reorder_level' => 'nullable|numeric|min:0',
        ];
    }
}
