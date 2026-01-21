<?php

namespace App\Actions\Fuel;

use App\Models\Fuel;
use App\Repositories\FuelRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetFuelAction
{
    public function __construct(
        private FuelRepository $fuelRepository
    ) {}

    public function execute(string $id): Fuel
    {
        $fuel = $this->fuelRepository->findById($id);
        
        if (!$fuel) {
            throw new ModelNotFoundException('Combustível não encontrado');
        }

        return $fuel;
    }
}

