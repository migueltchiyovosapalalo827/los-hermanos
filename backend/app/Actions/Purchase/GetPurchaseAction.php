<?php

namespace App\Actions\Purchase;

use App\Models\Purchase;
use App\Repositories\PurchaseRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetPurchaseAction
{
    public function __construct(
        private PurchaseRepository $purchaseRepository
    ) {}

    public function execute(string $id): Purchase
    {
        $purchase = $this->purchaseRepository->findById($id);
        
        if (!$purchase) {
            throw new ModelNotFoundException('Compra não encontrada');
        }

        return $purchase;
    }
}

