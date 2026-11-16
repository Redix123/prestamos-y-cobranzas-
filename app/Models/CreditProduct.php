<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreditProduct extends Model
{
    protected $fillable = ['code', 'name', 'description', 'status', 'created_by', 'updated_by'];

    public function versions(): HasMany
    {
        return $this->hasMany(CreditProductVersion::class);
    }

    public function publishedVersion()
    {
        return $this->hasOne(CreditProductVersion::class)->where('status', 'published')->latest('version_number');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}