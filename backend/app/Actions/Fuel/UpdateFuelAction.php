<?php

namespace App\Actions\Fuel;

use App\Models\Fuel;
use App\Repositories\FuelRepository;

class UpdateFuelAction
{
    public function __construct(
        private FuelRepository $fuelRepository
    ) {}

    public function execute(Fuel $fuel, array $data): Fuel
    {
        return $this->fuelRepository->update($fuel, $data);
    }
}

