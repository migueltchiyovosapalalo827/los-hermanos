<?php

namespace App\Actions\Fuel;

use App\Repositories\FuelRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllFuelsAction
{
    public function __construct(
        private FuelRepository $fuelRepository
    ) {}

    public function execute(): Collection
    {
        return $this->fuelRepository->getAll();
    }
}

