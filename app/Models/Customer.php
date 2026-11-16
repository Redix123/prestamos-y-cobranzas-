<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code', 'customer_type', 'document_type', 'document_number',
        'first_names', 'paternal_surname', 'maternal_surname', 'business_name',
        'email', 'phone', 'alternative_phone', 'occupation', 'economic_activity',
        'status', 'observations', 'created_by', 'updated_by',
    ];

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(CustomerEvent::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFullNameAttribute(): string
    {
        if ($this->customer_type === 'business') {
            return $this->business_name ?? '';
        }
        return trim(implode(' ', array_filter([
            $this->first_names, $this->paternal_surname, $this->maternal_surname,
        ])));
    }
}