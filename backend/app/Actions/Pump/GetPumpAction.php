<?php

namespace App\Actions\Pump;

use App\Models\Pump;
use App\Repositories\PumpRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetPumpAction
{
    public function __construct(
        private PumpRepository $pumpRepository
    ) {}

    public function execute(string $id): Pump
    {
        $pump = $this->pumpRepository->findById($id);
        
        if (!$pump) {
            throw new ModelNotFoundException('Bomba não encontrada');
        }

        return $pump;
    }
}

