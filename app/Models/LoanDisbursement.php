<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanDisbursement extends Model
{
    protected $fillable = [
        'loan_id', 'operation_uuid', 'idempotency_key', 'amount', 'method',
        'external_reference', 'evidence_path', 'status', 'recorded_by',
        'confirmed_by', 'recorded_at', 'confirmed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'recorded_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
    public function confirmer(): BelongsTo { return $this->belongsTo(User::class, 'confirmed_by'); }
}