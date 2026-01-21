<?php

namespace App\Actions\FinancialMovement;

use App\Models\FinancialMovement;
use App\Repositories\FinancialMovementRepository;

class DeleteFinancialMovementAction
{
    public function __construct(
        private FinancialMovementRepository $financialMovementRepository
    ) {}

    public function execute(FinancialMovement $movement): void
    {
        $this->financialMovementRepository->delete($movement);
    }
}

