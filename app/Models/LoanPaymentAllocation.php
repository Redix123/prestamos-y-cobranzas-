<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanPaymentAllocation extends Model
{
    protected $fillable = ['loan_payment_id', 'loan_installment_id', 'allocation_type', 'amount'];

    protected $casts = ['amount' => 'decimal:2'];

    public function payment(): BelongsTo { return $this->belongsTo(LoanPayment::class, 'loan_payment_id'); }
    public function installment(): BelongsTo { return $this->belongsTo(LoanInstallment::class, 'loan_installment_id'); }
}