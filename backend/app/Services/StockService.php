<?php

namespace App\Services;

use App\Models\Fuel;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function updateStock(Fuel $fuel, float $quantity, string $type, $reference = null): Stock
    {
        return DB::transaction(function () use ($fuel, $quantity, $type, $reference) {
            $stock = Stock::firstOrCreate(
                ['fuel_id' => $fuel->id],
                ['current_quantity' => 0, 'minimum_level' => 0]
            );

            if ($type === 'entry') {
                $stock->current_quantity += $quantity;
            } else {
                $stock->current_quantity -= $quantity;
                
                if ($stock->current_quantity < 0) {
                    throw new \Exception('Estoque insuficiente');
                }
            }

            $stock->save();

            // Registrar movimentação
            StockMovement::create([
                'fuel_id' => $fuel->id,
                'type' => $type,
                'quantity' => $quantity,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference?->id,
            ]);

            return $stock->fresh();
        });
    }

    public function checkMinimumLevel(Fuel $fuel): bool
    {
        $stock = Stock::where('fuel_id', $fuel->id)->first();
        
        if (!$stock) {
            return false;
        }

        return $stock->isBelowMinimum();
    }
}

