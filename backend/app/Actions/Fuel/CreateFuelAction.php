<?php

namespace App\Actions\Fuel;

use App\Models\Fuel;
use App\Repositories\FuelRepository;

class CreateFuelAction
{
    public function __construct(
        private FuelRepository $fuelRepository
    ) {}

    public function execute(array $data): Fuel
    {
        return $this->fuelRepository->create($data);
    }
}

