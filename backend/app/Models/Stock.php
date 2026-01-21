<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'fuel_id',
        'current_quantity',
        'minimum_level',
    ];

    protected $casts = [
        'current_quantity' => 'decimal:2',
        'minimum_level' => 'decimal:2',
    ];

    public function fuel(): BelongsTo
    {
        return $this->belongsTo(Fuel::class);
    }

    public function isBelowMinimum(): bool
    {
        return $this->current_quantity <= $this->minimum_level;
    }
}
