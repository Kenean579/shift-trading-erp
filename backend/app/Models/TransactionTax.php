<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionTax extends Model
{
    public $timestamps = false;

    const UPDATED_AT = null;

    protected $fillable = [
        'transaction_type',
        'transaction_id',
        'tax_rule_id',
        'tax_amount',
        'tax_rate_applied',
        'created_at',
    ];

    protected $casts = [
        'tax_amount' => 'decimal:2',
        'tax_rate_applied' => 'decimal:4',
        'created_at' => 'datetime',
    ];

    public function taxRule(): BelongsTo
    {
        return $this->belongsTo(TaxRule::class);
    }
}
