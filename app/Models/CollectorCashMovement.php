<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectorCashMovement extends Model
{
    protected $fillable = ['collector_id','loan_payment_id','movement_type','direction','amount','description','recorded_at'];

    protected $casts = ['amount' => 'decimal:2', 'recorded_at' => 'datetime'];

    public function collector(): BelongsTo { return $this->belongsTo(User::class, 'collector_id'); }
    public function payment(): BelongsTo { return $this->belongsTo(LoanPayment::class, 'loan_payment_id'); }
}