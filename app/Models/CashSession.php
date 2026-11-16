<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashSession extends Model
{
    protected $fillable = [
        'cash_box_id', 'opened_by', 'opened_at', 'opening_amount', 'status',
        'closed_by', 'closed_at', 'expected_closing_amount', 'counted_closing_amount',
        'difference_amount', 'closing_notes',
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'expected_closing_amount' => 'decimal:2',
        'counted_closing_amount' => 'decimal:2',
        'difference_amount' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function box(): BelongsTo { return $this->belongsTo(CashBox::class, 'cash_box_id'); }
    public function opener(): BelongsTo { return $this->belongsTo(User::class, 'opened_by'); }
    public function closer(): BelongsTo { return $this->belongsTo(User::class, 'closed_by'); }
    public function movements(): HasMany { return $this->hasMany(CashMovement::class); }
    public function counts(): HasMany { return $this->hasMany(CashCount::class); }
}