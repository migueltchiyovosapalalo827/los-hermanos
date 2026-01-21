<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelPrice extends Model
{
    use HasFactory;
    protected $fillable = [
        'fuel_id',
        'price_per_liter',
        'effective_date',
        'created_by',
    ];

    protected $casts = [
        'price_per_liter' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function fuel(): BelongsTo
    {
        return $this->belongsTo(Fuel::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
