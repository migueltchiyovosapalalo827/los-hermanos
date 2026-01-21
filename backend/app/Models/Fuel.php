<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Fuel extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'unit',
        'status',
        'min_stock_level',
        
    ];

    protected $casts = [
        'status' => 'string',
        'min_stock_level' => 'decimal:2',
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(FuelPrice::class);
    }

    public function currentPrice(): HasOne
    {
        return $this->hasOne(FuelPrice::class)->latestOfMany('effective_date');
    }

    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class);
    }

    public function pumps(): HasMany
    {
        return $this->hasMany(Pump::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}
