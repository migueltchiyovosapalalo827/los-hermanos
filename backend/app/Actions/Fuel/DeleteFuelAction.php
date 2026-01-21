<?php

namespace App\Actions\Fuel;

use App\Models\Fuel;
use App\Repositories\FuelRepository;

class DeleteFuelAction
{
    public function __construct(
        private FuelRepository $fuelRepository
    ) {}

    public function execute(Fuel $fuel): void
    {
        $this->fuelRepository->delete($fuel);
    }
}

