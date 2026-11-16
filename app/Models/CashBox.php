<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashBox extends Model
{
    protected $fillable = ['code', 'name', 'description', 'status', 'created_by'];

    public function sessions(): HasMany { return $this->hasMany(CashSession::class); }
    public function openSession(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CashSession::class)->where('status', 'open');
    }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}