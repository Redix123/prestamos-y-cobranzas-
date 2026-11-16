<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanScheduleVersion extends Model
{
    protected $fillable = [
        'loan_id', 'version_number', 'calculation_snapshot', 'total_principal',
        'total_interest', 'total_scheduled', 'status', 'generated_at',
    ];

    protected $casts = [
        'calculation_snapshot' => 'array',
        'total_principal' => 'decimal:2',
        'total_interest' => 'decimal:2',
        'total_scheduled' => 'decimal:2',
        'generated_at' => 'datetime',
    ];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function installments(): HasMany { return $this->hasMany(LoanInstallment::class, 'loan_schedule_version_id'); }
}