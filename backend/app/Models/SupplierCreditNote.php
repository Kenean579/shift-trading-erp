<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupplierCreditNote extends Model
{
    use HasFactory;

    public $timestamps = false;

    const UPDATED_AT = null;

    protected $fillable = [
        'credit_note_number',
        'supplier_id',
        'supplier_invoice_id',
        'issue_date',
        'currency',
        'exchange_rate_to_base',
        'total_amount',
        'reason',
        'status',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'exchange_rate_to_base' => 'decimal:6',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function supplierInvoice(): BelongsTo
    {
        return $this->belongsTo(SupplierInvoice::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SupplierCreditNoteItem::class, 'credit_note_id');
    }
}
