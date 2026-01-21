<?php

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;

class UpdateSupplierAction
{
    public function __construct(
        private SupplierRepository $supplierRepository
    ) {}

    public function execute(Supplier $supplier, array $data): Supplier
    {
        return $this->supplierRepository->update($supplier, $data);
    }
}

