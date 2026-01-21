<?php

namespace App\Repositories;

use App\Models\Purchase;

class PurchaseRepository
{
    public function getAll()
    {
        return Purchase::with(['supplier', 'fuel', 'createdBy'])->get();
    }

    public function findById(int $id): ?Purchase
    {
        return Purchase::with(['supplier', 'fuel', 'createdBy'])->find($id);
    }

    public function create(array $data): Purchase
    {
        return Purchase::create($data);
    }

    public function update(Purchase $purchase, array $data): Purchase
    {
        $purchase->update($data);
        return $purchase->fresh();
    }

    public function delete(Purchase $purchase): bool
    {
        return $purchase->delete();
    }
}

