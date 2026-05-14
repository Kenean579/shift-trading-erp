<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'employee_type' => $this->employee_type,
            'position' => $this->position,
            'monthly_salary' => (float) $this->monthly_salary,
            'daily_rate' => (float) $this->daily_rate,
            'join_date' => $this->join_date ? $this->join_date->toDateString() : null,
            'is_active' => (bool) $this->is_active,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
