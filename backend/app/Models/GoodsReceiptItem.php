<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class GoodsReceiptItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'receipt_id',
        'purchase_order_item_id',
        'item_type',
        'item_id',
        'quantity_received',
        'unit_id',
        'cost_per_unit',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class, 'receipt_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }

    public function purchaseOrderItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }
}
