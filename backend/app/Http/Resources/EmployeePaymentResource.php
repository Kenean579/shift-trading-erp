<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeePaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'employee_name' => $this->employee?->name,
            'amount' => (float) $this->amount,
            'payment_date' => $this->payment_date ? $this->payment_date->toDateString() : null,
            'days_worked' => $this->days_worked,
            'work_description' => $this->work_description,
            'linked_purchase_id' => $this->linked_purchase_id,
            'payment_method_id' => $this->payment_method_id,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
        ];
    }
}
