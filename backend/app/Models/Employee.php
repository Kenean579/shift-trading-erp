<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'employee_type',
        'position',
        'monthly_salary',
        'daily_rate',
        'join_date',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'join_date' => 'date',
        'is_active' => 'boolean',
        'monthly_salary' => 'decimal:2',
        'daily_rate' => 'decimal:2',
    ];

    public function payments()
    {
        return $this->hasMany(EmployeePayment::class);
    }
}
