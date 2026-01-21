<?php

namespace App\Actions\Pump;

use App\Repositories\PumpRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllPumpsAction
{
    public function __construct(
        private PumpRepository $pumpRepository
    ) {}

    public function execute(): Collection
    {
        return $this->pumpRepository->getAll();
    }
}

