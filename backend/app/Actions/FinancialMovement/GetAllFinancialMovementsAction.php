<?php

namespace App\Actions\FinancialMovement;

use App\Repositories\FinancialMovementRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllFinancialMovementsAction
{
    public function __construct(
        private FinancialMovementRepository $financialMovementRepository
    ) {}

    public function execute(array $filters = []): Collection
    {
        $movements = $this->financialMovementRepository->getAll();
        
        if (isset($filters['cash_register_id'])) {
            $movements = $movements->where('cash_register_id', $filters['cash_register_id']);
        }
        
        if (isset($filters['type'])) {
            $movements = $movements->where('type', $filters['type']);
        }
        
        if (isset($filters['date_from'])) {
            $movements = $movements->filter(function ($movement) use ($filters) {
                return $movement->created_at->format('Y-m-d') >= $filters['date_from'];
            });
        }
        
        if (isset($filters['date_to'])) {
            $movements = $movements->filter(function ($movement) use ($filters) {
                return $movement->created_at->format('Y-m-d') <= $filters['date_to'];
            });
        }

        return $movements->values();
    }
}

