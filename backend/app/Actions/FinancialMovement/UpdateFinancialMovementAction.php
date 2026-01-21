<?php

namespace App\Actions\FinancialMovement;

use App\Models\FinancialMovement;
use App\Repositories\FinancialMovementRepository;

class UpdateFinancialMovementAction
{
    public function __construct(
        private FinancialMovementRepository $financialMovementRepository
    ) {}

    public function execute(FinancialMovement $movement, array $data): FinancialMovement
    {
        return $this->financialMovementRepository->update($movement, $data);
    }
}

