<?php

namespace App\Actions\FinancialMovement;

use App\Models\FinancialMovement;
use App\Repositories\FinancialMovementRepository;

class CreateFinancialMovementAction
{
    public function __construct(
        private FinancialMovementRepository $financialMovementRepository
    ) {}

    public function execute(array $data): FinancialMovement
    {
        return $this->financialMovementRepository->create($data);
    }
}

