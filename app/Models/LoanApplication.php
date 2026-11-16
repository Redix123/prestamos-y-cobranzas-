<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanApplication extends Model
{
    protected $fillable = [
        'application_number', 'customer_id', 'credit_product_id', 'credit_product_version_id',
        'requested_amount', 'requested_installments', 'proposed_disbursement_date', 'purpose',
        'status', 'created_by', 'submitted_at',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'proposed_disbursement_date' => 'date',
        'submitted_at' => 'datetime',
    ];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function product(): BelongsTo { return $this->belongsTo(CreditProduct::class, 'credit_product_id'); }
    public function version(): BelongsTo { return $this->belongsTo(CreditProductVersion::class, 'credit_product_version_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function evaluations(): HasMany { return $this->hasMany(LoanEvaluation::class); }
    public function decisions(): HasMany { return $this->hasMany(LoanDecision::class); }
    public function latestDecision(): HasOne { return $this->hasOne(LoanDecision::class)->latestOfMany(); }
    public function loan(): HasOne { return $this->hasOne(Loan::class); }
}