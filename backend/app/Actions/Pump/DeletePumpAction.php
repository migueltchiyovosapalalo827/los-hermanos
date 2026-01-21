<?php

namespace App\Actions\Pump;

use App\Models\Pump;
use App\Repositories\PumpRepository;

class DeletePumpAction
{
    public function __construct(
        private PumpRepository $pumpRepository
    ) {}

    public function execute(Pump $pump): void
    {
        $this->pumpRepository->delete($pump);
    }
}

