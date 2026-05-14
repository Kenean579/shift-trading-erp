<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetDepreciation extends Model
{
    public $timestamps = false;

    protected $table = 'asset_depreciation';

    protected $fillable = [
        'asset_id',
        'depreciation_date',
        'amount',
        'accumulated',
        'notes',
        'created_at',
    ];

    protected $casts = [
        'depreciation_date' => 'date',
        'amount' => 'decimal:2',
        'accumulated' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
