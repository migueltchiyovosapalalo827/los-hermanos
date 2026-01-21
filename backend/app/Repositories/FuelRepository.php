<?php

namespace App\Repositories;

use App\Models\Fuel;

class FuelRepository
{
    public function getAll()
    {
        return Fuel::with(['currentPrice', 'stock'])->get();
    }

    public function findById(int $id): ?Fuel
    {
        return Fuel::with(['currentPrice', 'stock'])->find($id);
    }

    public function create(array $data): Fuel
    {
        return Fuel::create($data);
    }

    public function update(Fuel $fuel, array $data): Fuel
    {
        $fuel->update($data);
        return $fuel->fresh();
    }

    public function delete(Fuel $fuel): bool
    {
        return $fuel->delete();
    }
}

