<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['loan_id', 'actor_id', 'event_type', 'metadata', 'created_at'];

    protected $casts = ['metadata' => 'array', 'created_at' => 'datetime'];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'actor_id'); }
}