<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttributeValue extends Model
{
    public $timestamps = false;

    // Note: Eloquent doesn't support composite primary keys for relationships easily,
    // but we define them here for clarity.
    protected $table = 'product_attribute_values';

    public $incrementing = false;

    protected $fillable = [
        'product_id',
        'attribute_definition_id',
        'value',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeDefinition(): BelongsTo
    {
        return $this->belongsTo(AttributeDefinition::class);
    }
}
