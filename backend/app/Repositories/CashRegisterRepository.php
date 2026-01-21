<?php

namespace App\Repositories;

use App\Models\CashRegister;

class CashRegisterRepository
{
    public function getAll()
    {
        return CashRegister::with('operator')->latest()->get();
    }

    public function findById(int $id): ?CashRegister
    {
        return CashRegister::with(['operator', 'financialMovements'])->find($id);
    }

    public function getOpenByOperator(int $operatorId): ?CashRegister
    {
        return CashRegister::where('operator_id', $operatorId)
            ->where('status', 'open')
            ->first();
    }

    public function create(array $data): CashRegister
    {
        return CashRegister::create($data);
    }

    public function update(CashRegister $cashRegister, array $data): CashRegister
    {
        $cashRegister->update($data);
        return $cashRegister->fresh();
    }
}

