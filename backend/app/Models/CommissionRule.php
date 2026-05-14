<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionRule extends Model
{
    use HasFactory;

    public $timestamps = false; // Schema only has no timestamps? Wait, schema: id, user_id, type, rate, min_target, start_date, end_date, is_active. Doesn't list created_at.

    protected $fillable = [
        'user_id',
        'type',
        'rate',
        'min_target',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'rate' => 'decimal:4',
        'min_target' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
