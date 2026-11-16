<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditProductVersion extends Model
{
    protected $fillable = [
        'credit_product_id', 'version_number', 'status', 'payment_frequency',
        'amortization_method', 'annual_effective_rate', 'min_amount', 'max_amount',
        'min_installments', 'max_installments', 'calendar_config', 'effective_from',
        'published_at', 'published_by',
    ];

    protected $casts = [
        'annual_effective_rate' => 'decimal:6',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'calendar_config' => 'array',
        'effective_from' => 'date',
        'published_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(CreditProduct::class, 'credit_product_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }
}