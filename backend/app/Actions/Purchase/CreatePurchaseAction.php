<?php

namespace App\Actions\Purchase;

use App\Models\Purchase;
use App\Services\PurchaseService;

class CreatePurchaseAction
{
    public function __construct(
        private PurchaseService $purchaseService
    ) {}

    public function execute(array $data): Purchase
    {
        $data['total_amount'] = $data['quantity_liters'] * $data['price_per_liter'];
        return $this->purchaseService->createPurchase($data);
    }
}

