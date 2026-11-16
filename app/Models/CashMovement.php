<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashMovement extends Model
{
    protected $fillable = [
        'cash_session_id', 'operation_uuid', 'movement_number', 'movement_type',
        'direction', 'amount', 'source_type', 'source_id', 'description',
        'recorded_by', 'recorded_at', 'reversal_of_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function session(): BelongsTo { return $this->belongsTo(CashSession::class, 'cash_session_id'); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
    public function reversalOf(): BelongsTo { return $this->belongsTo(CashMovement::class, 'reversal_of_id'); }
}