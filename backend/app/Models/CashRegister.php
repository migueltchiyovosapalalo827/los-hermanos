<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashRegister extends Model
{
    protected $fillable = [
        'operator_id',
        'opening_amount',
        'closing_amount',
        'opening_time',
        'closing_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'opening_time' => 'datetime',
        'closing_time' => 'datetime',
        'status' => 'string',
    ];

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function financialMovements(): HasMany
    {
        return $this->hasMany(FinancialMovement::class);
    }

    public function getDifferenceAttribute(): float
    {
        if (!$this->closing_amount) {
            return 0;
        }
        
        $expected = $this->opening_amount + $this->financialMovements()
            ->where('type', 'income')
            ->sum('amount') - $this->financialMovements()
            ->where('type', 'expense')
            ->sum('amount');
            
        return $this->closing_amount - $expected;
    }
}
