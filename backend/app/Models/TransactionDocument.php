<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDocument extends Model
{
    public $timestamps = false;

    const UPDATED_AT = null;

    protected $fillable = [
        'file_id',
        'transaction_type',
        'transaction_id',
        'link_description',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }
}
