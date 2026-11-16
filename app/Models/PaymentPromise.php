<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentPromise extends Model
{
    protected $fillable = ['loan_id','collector_id','collection_action_id','promised_amount','promised_date','status'];

    protected $casts = ['promised_amount' => 'decimal:2', 'promised_date' => 'date'];

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function collector(): BelongsTo { return $this->belongsTo(User::class, 'collector_id'); }
    public function action(): BelongsTo { return $this->belongsTo(CollectionAction::class, 'collection_action_id'); }
}