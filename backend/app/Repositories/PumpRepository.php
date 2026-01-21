<?php

namespace App\Repositories;

use App\Models\Pump;

class PumpRepository
{
    public function getAll()
    {
        return Pump::with('fuel')->get();
    }

    public function findById(int $id): ?Pump
    {
        return Pump::with('fuel')->find($id);
    }

    public function create(array $data): Pump
    {
        return Pump::create($data);
    }

    public function update(Pump $pump, array $data): Pump
    {
        $pump->update($data);
        return $pump->fresh();
    }

    public function delete(Pump $pump): bool
    {
        return $pump->delete();
    }
}

