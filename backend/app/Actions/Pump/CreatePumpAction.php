<?php

namespace App\Actions\Pump;

use App\Models\Pump;
use App\Repositories\PumpRepository;

class CreatePumpAction
{
    public function __construct(
        private PumpRepository $pumpRepository
    ) {}

    public function execute(array $data): Pump
    {
        return $this->pumpRepository->create($data);
    }
}

