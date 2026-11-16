<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashCount extends Model
{
    protected $fillable = ['cash_session_id', 'counted_by', 'counted_at', 'counted_amount', 'notes'];

    protected $casts = ['counted_amount' => 'decimal:2', 'counted_at' => 'datetime'];

    public function session(): BelongsTo { return $this->belongsTo(CashSession::class, 'cash_session_id'); }
    public function counter(): BelongsTo { return $this->belongsTo(User::class, 'counted_by'); }
}