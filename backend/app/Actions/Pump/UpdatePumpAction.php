<?php

namespace App\Actions\Pump;

use App\Models\Pump;
use App\Repositories\PumpRepository;

class UpdatePumpAction
{
    public function __construct(
        private PumpRepository $pumpRepository
    ) {}

    public function execute(Pump $pump, array $data): Pump
    {
        return $this->pumpRepository->update($pump, $data);
    }
}

