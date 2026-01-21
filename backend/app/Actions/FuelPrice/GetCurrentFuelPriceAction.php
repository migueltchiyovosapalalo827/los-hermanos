<?php

namespace App\Actions\FuelPrice;

use App\Models\Fuel;
use App\Models\FuelPrice;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetCurrentFuelPriceAction
{
    public function execute(string $fuelId): FuelPrice
    {
        $fuel = Fuel::find($fuelId);
        
        if (!$fuel) {
            throw new ModelNotFoundException('Combustível não encontrado');
        }

        $currentPrice = $fuel->currentPrice;
        
        if (!$currentPrice) {
            throw new ModelNotFoundException('Preço não definido para este combustível');
        }

        return $currentPrice;
    }
}

