<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanDecision extends Model
{
    protected $fillable = [
        'loan_application_id', 'actor_id', 'decision', 'approved_amount',
        'approved_installments', 'reason', 'decided_at',
    ];

    protected $casts = [
        'approved_amount' => 'decimal:2',
        'decided_at' => 'datetime',
    ];

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }
}