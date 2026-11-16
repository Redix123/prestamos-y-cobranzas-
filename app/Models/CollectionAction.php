<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectionAction extends Model
{
    protected $fillable = ['collection_assignment_id','loan_id','collector_id','action_type','result','notes','occurred_at'];

    protected $casts = ['occurred_at' => 'datetime'];

    public function assignment(): BelongsTo { return $this->belongsTo(CollectionAssignment::class, 'collection_assignment_id'); }
    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function collector(): BelongsTo { return $this->belongsTo(User::class, 'collector_id'); }
}