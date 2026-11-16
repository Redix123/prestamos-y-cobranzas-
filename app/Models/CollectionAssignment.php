<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectionAssignment extends Model
{
    protected $fillable = ['loan_id','collector_id','assigned_by','starts_at','ends_at','status','reason'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function collector(): BelongsTo { return $this->belongsTo(User::class, 'collector_id'); }
    public function assigner(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by'); }
}