<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_number',
        'order_id',
        'carrier',
        'tracking_number',
        'shipping_date',
        'estimated_delivery',
        'actual_delivery',
        'origin_port',
        'destination_port',
        'container_number',
        'bill_of_lading',
        'status',
        'notes',
    ];

    protected $casts = [
        'shipping_date' => 'date',
        'estimated_delivery' => 'date',
        'actual_delivery' => 'date',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'order_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function shippingCosts(): HasMany
    {
        return $this->hasMany(ShippingCost::class);
    }
}
