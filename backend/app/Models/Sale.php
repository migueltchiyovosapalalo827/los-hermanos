<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Sale extends Model
{
    protected $fillable = [
        'sale_number',
        'fuel_id',
        'pump_id',
        'operator_id',
        'customer_id',
        'quantity_liters',
        'price_per_liter',
        'total_amount',
        'payment_method',
        'status',
        'cancelled_by',
        'cancellation_reason',
        'vehicle_plate',
        'notes',
    ];

    protected $casts = [
        'quantity_liters' => 'decimal:2',
        'price_per_liter' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => 'string',
        'payment_method' => 'string',
    ];

    public function fuel(): BelongsTo
    {
        return $this->belongsTo(Fuel::class);
    }

    public function pump(): BelongsTo
    {
        return $this->belongsTo(Pump::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function financialMovements(): MorphMany
    {
        return $this->morphMany(FinancialMovement::class, 'reference');
    }
}
