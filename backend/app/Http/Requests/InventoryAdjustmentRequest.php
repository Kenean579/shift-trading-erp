<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'adjustment_number' => 'required|string|max:50|unique:inventory_adjustments,adjustment_number,'.($this->inventory_adjustment?->id ?? 'NULL'),
            'warehouse_id' => 'required|exists:warehouses,id',
            'adjustment_date' => 'required|date',
            'reason' => 'nullable|string',
            'status' => 'required|in:draft,approved',
            'approved_by' => 'nullable|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'nullable|exists:batches,id',
            'items.*.quantity_change' => 'required|numeric|not_in:0',
            'items.*.unit_id' => 'required|exists:units,id',
            'items.*.reason' => 'nullable|string',
        ];
    }
}
