<?php

namespace App\Actions\Purchase;

use App\Repositories\PurchaseRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllPurchasesAction
{
    public function __construct(
        private PurchaseRepository $purchaseRepository
    ) {}

    public function execute(array $filters = []): Collection
    {
        $purchases = $this->purchaseRepository->getAll();
        
        if (isset($filters['supplier_id'])) {
            $purchases = $purchases->where('supplier_id', $filters['supplier_id']);
        }
        
        if (isset($filters['fuel_id'])) {
            $purchases = $purchases->where('fuel_id', $filters['fuel_id']);
        }

        return $purchases->values();
    }
}

