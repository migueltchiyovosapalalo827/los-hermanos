<?php

namespace App\Actions\FuelPrice;

use App\Models\FuelPrice;

class CreateFuelPriceAction
{
    public function execute(array $data): FuelPrice
    {
        $price = FuelPrice::create($data);
        $price->load(['fuel', 'createdBy']);
        
        return $price;
    }
}

