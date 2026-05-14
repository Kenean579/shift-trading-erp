<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'priority',
        'is_active',
        'conditions',
        'tax_type',
        'tax_rate',
        'applies_to',
        'effective_from',
        'effective_to',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'conditions' => 'array', // JSON NOT NULL
        'tax_rate' => 'decimal:4',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    public function transactionTaxes(): HasMany
    {
        return $this->hasMany(TransactionTax::class);
    }
}
