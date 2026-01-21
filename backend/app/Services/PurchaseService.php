<?php

namespace App\Services;

use App\Models\Fuel;
use App\Models\Purchase;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function createPurchase(array $data): Purchase
    {
        return DB::transaction(function () use ($data) {
            // Gerar número único de compra
            $data['purchase_number'] = $this->generatePurchaseNumber();
            $data['created_by'] = auth()->id();

            // Criar compra
            $purchase = Purchase::create($data);

            // Atualizar estoque automaticamente
            $fuel = Fuel::findOrFail($data['fuel_id']);
            $stockService = app(\App\Services\StockService::class);
            $stockService->updateStock($fuel, $data['quantity_liters'], 'entry', $purchase);

            return $purchase->load(['supplier', 'fuel', 'createdBy']);
        });
    }

    private function generatePurchaseNumber(): string
    {
        $prefix = 'CMP';
        $date = now()->format('Ymd');
        $lastPurchase = Purchase::whereDate('created_at', today())->latest()->first();
        
        if ($lastPurchase) {
            $lastNumber = (int) substr($lastPurchase->purchase_number, -6);
            $number = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $number = '000001';
        }

        return $prefix . $date . $number;
    }
}

