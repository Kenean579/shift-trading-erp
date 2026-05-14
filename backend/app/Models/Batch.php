<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'batch_number',
        'production_date',
        'expiry_date',
        'custom_attributes',
    ];

    protected $casts = [
        'production_date' => 'date',
        'expiry_date' => 'date',
        'custom_attributes' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(BatchAttributeValue::class);
    }

    public function stockItems(): MorphMany
    {
        return $this->morphMany(StockItem::class, 'item');
    }

    public function salesOrderItems(): MorphMany
    {
        return $this->morphMany(SalesOrderItem::class, 'item');
    }

    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'item');
    }

    public function goodsReceiptItems(): MorphMany
    {
        return $this->morphMany(GoodsReceiptItem::class, 'item');
    }

    public function inventoryAdjustmentItems(): MorphMany
    {
        return $this->morphMany(InventoryAdjustmentItem::class, 'item');
    }
}
