<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\SalesOrderItemResource;

class SalesOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'customer_id' => $this->customer_id,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'salesperson_id' => $this->salesperson_id,
            'status' => $this->status?->name ?? 'pending',
            'order_date' => $this->order_date?->format('Y-m-d') ?? now()->format('Y-m-d'),
            'currency' => $this->currency,
            'grand_total' => $this->grand_total,
            'total_amount' => $this->grand_total, // mapping for frontend
            'items' => SalesOrderItemResource::collection($this->whenLoaded('items')),
            'notes' => $this->notes,
        ];
    }
}
