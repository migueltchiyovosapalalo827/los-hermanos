<?php

namespace App\Repositories;

use App\Models\FinancialMovement;

class FinancialMovementRepository
{
    public function getAll()
    {
        return FinancialMovement::with(['cashRegister', 'createdBy'])->latest()->get();
    }

    public function findById(int $id): ?FinancialMovement
    {
        return FinancialMovement::with(['cashRegister', 'createdBy'])->find($id);
    }

    public function create(array $data): FinancialMovement
    {
        return FinancialMovement::create($data);
    }

    public function update(FinancialMovement $movement, array $data): FinancialMovement
    {
        $movement->update($data);
        return $movement->fresh();
    }

    public function delete(FinancialMovement $movement): bool
    {
        return $movement->delete();
    }
}

