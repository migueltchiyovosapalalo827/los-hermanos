<?php

namespace App\Actions\FuelPrice;

use App\Models\FuelPrice;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetFuelPriceAction
{
    public function execute(string $id): FuelPrice
    {
        $price = FuelPrice::with(['fuel', 'createdBy'])->find($id);
        
        if (!$price) {
            throw new ModelNotFoundException('Preço não encontrado');
        }

        return $price;
    }
}

