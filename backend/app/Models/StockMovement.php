<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'warehouse_id',
        'item_type',
        'item_id',
        'quantity_change',
        'movement_type',
        'reference_type',
        'reference_id',
        'unit_id',
        'notes',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }

    public function reference()
    {
        return $this->morphTo();
    }
}
