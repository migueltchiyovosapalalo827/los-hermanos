<?php

namespace App\Actions\FinancialMovement;

use App\Models\FinancialMovement;
use App\Repositories\FinancialMovementRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetFinancialMovementAction
{
    public function __construct(
        private FinancialMovementRepository $financialMovementRepository
    ) {}

    public function execute(string $id): FinancialMovement
    {
        $movement = $this->financialMovementRepository->findById($id);
        
        if (!$movement) {
            throw new ModelNotFoundException('Movimentação não encontrada');
        }

        return $movement;
    }
}

