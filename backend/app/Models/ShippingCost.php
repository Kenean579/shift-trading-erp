<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingCost extends Model
{
    public $timestamps = false;

    const UPDATED_AT = null;

    protected $fillable = [
        'shipment_id',
        'description',
        'amount',
        'currency',
        'exchange_rate_to_base',
        'cost_date',
        'created_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchange_rate_to_base' => 'decimal:6',
        'cost_date' => 'date',
        'created_at' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
