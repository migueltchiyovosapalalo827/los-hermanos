<?php

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class CancelSaleAction
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function execute(Sale $sale, array $data, User $user): Sale
    {
        if ($sale->status === 'cancelled') {
            throw new \Exception('Venda já está cancelada');
        }

        if (!in_array($user->role, ['admin', 'manager'])) {
            throw new \Exception('Apenas gerentes e administradores podem cancelar vendas');
        }

        return DB::transaction(function () use ($sale, $data, $user) {
            $sale->status = 'cancelled';
            $sale->cancelled_by = $user->id;
            $sale->cancellation_reason = $data['cancellation_reason'];
            $sale->save();

            $fuel = $sale->fuel;
            $this->stockService->updateStock($fuel, $sale->quantity_liters, 'entry', $sale);

            $sale->load(['fuel', 'pump', 'operator', 'customer', 'cancelledBy']);
            
            return $sale;
        });
    }
}

