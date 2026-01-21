<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'type',
        'document',
        'phone',
        'email',
        'address',
        'credit_limit',
        'status',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'status' => 'string',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
