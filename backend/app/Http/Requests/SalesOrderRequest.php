<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalesOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled in controllers via Policies
    }

    public function rules(): array
    {
        return [
            'order_number' => 'required|string|max:100|unique:sales_orders,order_number,'.($this->order ? $this->order->id : 'NULL'),
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'currency' => 'required|string|size:3',
            'exchange_rate_to_base' => 'required|numeric|min:0',
            'status_id' => 'required|exists:sales_order_statuses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_id' => 'required|exists:units,id',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.batch_id' => 'nullable|exists:batches,id',
        ];
    }
}
