<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CollectorSettlement extends Model
{
    protected $fillable = ['collector_id','cash_session_id','operation_uuid','expected_amount','delivered_amount','difference_amount','status','reviewed_by','submitted_at','reviewed_at','notes'];

    protected $casts = [
        'expected_amount' => 'decimal:2',
        'delivered_amount' => 'decimal:2',
        'difference_amount' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function collector(): BelongsTo { return $this->belongsTo(User::class, 'collector_id'); }
    public function session(): BelongsTo { return $this->belongsTo(CashSession::class, 'cash_session_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function items(): HasMany { return $this->hasMany(CollectorSettlementItem::class); }
}