<?php

namespace App\Services;

use App\Models\Fuel;
use App\Models\Sale;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $fuel = Fuel::findOrFail($data['fuel_id']);
            $currentPrice = $fuel->currentPrice;
            
            if (!$currentPrice) {
                throw new \Exception('Preço não definido para este combustível');
            }

            // Calcular valores se necessário
            if (isset($data['quantity_liters'])) {
                $data['total_amount'] = $data['quantity_liters'] * $currentPrice->price_per_liter;
                $data['price_per_liter'] = $currentPrice->price_per_liter;
            } elseif (isset($data['total_amount'])) {
                $data['quantity_liters'] = $data['total_amount'] / $currentPrice->price_per_liter;
                $data['price_per_liter'] = $currentPrice->price_per_liter;
            }

            // Gerar número único de venda
            $data['sale_number'] = $this->generateSaleNumber();

            // Criar venda
            $sale = Sale::create($data);

            // Atualizar estoque
            $stockService = app(\App\Services\StockService::class);
            $stockService->updateStock($fuel, $data['quantity_liters'], 'exit', $sale);

            return $sale->load(['fuel', 'pump', 'operator', 'customer']);
        });
    }

    private function generateSaleNumber(): string
    {
        $prefix = 'VND';
        $date = now()->format('Ymd');
        $lastSale = Sale::whereDate('created_at', today())->latest()->first();
        
        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->sale_number, -6);
            $number = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $number = '000001';
        }

        return $prefix . $date . $number;
    }
}

