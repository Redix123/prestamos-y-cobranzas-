<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanEvaluation extends Model
{
    protected $fillable = [
        'loan_application_id', 'evaluator_id', 'declared_monthly_income',
        'declared_monthly_expenses', 'existing_monthly_obligations',
        'estimated_payment_capacity', 'recommendation', 'observations', 'evaluated_at',
    ];

    protected $casts = [
        'declared_monthly_income' => 'decimal:2',
        'declared_monthly_expenses' => 'decimal:2',
        'existing_monthly_obligations' => 'decimal:2',
        'estimated_payment_capacity' => 'decimal:2',
        'evaluated_at' => 'datetime',
    ];

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function evaluator(): BelongsTo { return $this->belongsTo(User::class, 'evaluator_id'); }
}