<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryAdjustmentItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'adjustment_id',
        'item_type',
        'item_id',
        'quantity_change',
        'unit_id',
        'reason',
    ];

    public function adjustment(): BelongsTo
    {
        return $this->belongsTo(InventoryAdjustment::class);
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }
}
