<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Traits\LogsActivity;

class Expense extends Model
{
    use HasFactory, LogsActivity;
    
    public const UPDATED_AT = null;

    protected $fillable = [
        'branch_id',
        'description',
        'amount',
        'currency',
        'exchange_rate_to_base',
        'expense_date',
        'category_id',
        'linked_transaction_type',
        'linked_transaction_id',
        'receipt_file_id',
        'notes',
        'created_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function linkedTransaction()
    {
        return $this->morphTo('linked_transaction', 'linked_transaction_type', 'linked_transaction_id');
    }
}
