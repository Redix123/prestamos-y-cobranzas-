<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanPaymentReversal extends Model
{
    protected $fillable = ['loan_payment_id', 'operation_uuid', 'reason', 'authorized_by', 'reversed_by', 'reversed_at'];

    protected $casts = ['reversed_at' => 'datetime'];

    public function payment(): BelongsTo { return $this->belongsTo(LoanPayment::class, 'loan_payment_id'); }
    public function authorizer(): BelongsTo { return $this->belongsTo(User::class, 'authorized_by'); }
    public function reverser(): BelongsTo { return $this->belongsTo(User::class, 'reversed_by'); }
}