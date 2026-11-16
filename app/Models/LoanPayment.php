<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanPayment extends Model
{
    protected $fillable = [
        'loan_id', 'payment_number', 'operation_uuid', 'idempotency_key', 'amount',
        'payment_type', 'payment_method', 'external_reference', 'effective_date',
        'recorded_at', 'status', 'recorded_by', 'reversed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'effective_date' => 'date',
        'recorded_at' => 'datetime',
        'reversed_at' => 'datetime',
    ];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
    public function allocations(): HasMany { return $this->hasMany(LoanPaymentAllocation::class); }
    public function reversals(): HasMany { return $this->hasMany(LoanPaymentReversal::class); }
}