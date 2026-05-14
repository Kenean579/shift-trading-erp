<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

use App\Traits\LogsActivity;

class StockItem extends Model
{
    use HasFactory, LogsActivity;

    public $timestamps = false;
    const CREATED_AT = null;

    protected $fillable = [
        'warehouse_id',
        'item_type',
        'item_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }
}
