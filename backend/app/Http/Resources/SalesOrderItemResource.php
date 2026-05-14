<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesOrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product?->name,
            'batch_id' => $this->batch_id,
            'quantity' => (float)$this->quantity,
            'unit_id' => $this->unit_id,
            'unit_name' => $this->unit?->name,
            'unit_price' => (float)$this->unit_price,
            'subtotal' => (float)$this->line_total,
            'item_type' => 'Product', // Default for now
        ];
    }
}
