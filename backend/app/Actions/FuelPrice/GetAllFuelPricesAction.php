<?php

namespace App\Actions\FuelPrice;

use App\Models\FuelPrice;
use Illuminate\Database\Eloquent\Collection;

class GetAllFuelPricesAction
{
    public function execute(array $filters = []): Collection
    {
        $query = FuelPrice::with(['fuel', 'createdBy'])->latest('effective_date');

        if (isset($filters['fuel_id'])) {
            $query->where('fuel_id', $filters['fuel_id']);
        }

        return $query->get();
    }
}

