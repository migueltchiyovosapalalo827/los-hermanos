<?php

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Services\SaleService;

class CreateSaleAction
{
    public function __construct(
        private SaleService $saleService
    ) {}

    public function execute(array $data): Sale
    {
        return $this->saleService->createSale($data);
    }
}

