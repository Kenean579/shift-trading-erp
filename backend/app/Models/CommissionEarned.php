<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionEarned extends Model
{
    public $timestamps = false;

    protected $table = 'commissions_earned';

    protected $fillable = [
        'user_id',
        'sales_order_id',
        'invoice_id',
        'amount',
        'currency',
        'exchange_rate_to_base',
        'status',
        'calculated_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchange_rate_to_base' => 'decimal:6',
        'calculated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
