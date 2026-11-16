<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanInstallment extends Model
{
    protected $fillable = [
        'loan_schedule_version_id', 'installment_number', 'due_date', 'days_in_period',
        'opening_principal', 'scheduled_principal', 'scheduled_interest',
        'scheduled_total', 'closing_principal',
    ];

    protected $casts = [
        'due_date' => 'date',
        'opening_principal' => 'decimal:2',
        'scheduled_principal' => 'decimal:2',
        'scheduled_interest' => 'decimal:2',
        'scheduled_total' => 'decimal:2',
        'closing_principal' => 'decimal:2',
    ];

    public function scheduleVersion(): BelongsTo { return $this->belongsTo(LoanScheduleVersion::class, 'loan_schedule_version_id'); }
}