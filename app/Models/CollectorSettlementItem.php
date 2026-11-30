<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectorSettlementItem extends Model
{
    protected $fillable = ['collector_settlement_id','collector_cash_movement_id','amount'];

    protected $casts = ['amount' => 'decimal:2'];

    public function settlement(): BelongsTo { return $this->belongsTo(CollectorSettlement::class, 'collector_settlement_id'); }
    public function movement(): BelongsTo { return $this->belongsTo(CollectorCashMovement::class, 'collector_cash_movement_id'); }
}