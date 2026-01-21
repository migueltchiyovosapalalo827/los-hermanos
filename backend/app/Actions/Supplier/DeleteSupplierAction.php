<?php

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;

class DeleteSupplierAction
{
    public function __construct(
        private SupplierRepository $supplierRepository
    ) {}

    public function execute(Supplier $supplier): void
    {
        $this->supplierRepository->delete($supplier);
    }
}

