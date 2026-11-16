<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    protected $fillable = [
        'loan_number', 'loan_application_id', 'customer_id', 'credit_product_version_id',
        'principal_amount', 'annual_effective_rate', 'frequency', 'amortization_method',
        'calendar_config', 'status', 'disbursed_at', 'maturity_date',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'annual_effective_rate' => 'decimal:6',
        'calendar_config' => 'array',
        'disbursed_at' => 'datetime',
        'maturity_date' => 'date',
    ];

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function version(): BelongsTo { return $this->belongsTo(CreditProductVersion::class, 'credit_product_version_id'); }
    public function scheduleVersions(): HasMany { return $this->hasMany(LoanScheduleVersion::class); }
    public function activeSchedule(): HasOne { return $this->hasOne(LoanScheduleVersion::class)->where('status','active')->latestOfMany(); }
    public function disbursements(): HasMany { return $this->hasMany(LoanDisbursement::class); }
    public function payments(): HasMany { return $this->hasMany(LoanPayment::class); }
    public function events(): HasMany { return $this->hasMany(LoanEvent::class); }
}