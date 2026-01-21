<?php

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;

class CreateSupplierAction
{
    public function __construct(
        private SupplierRepository $supplierRepository
    ) {}

    public function execute(array $data): Supplier
    {
        return $this->supplierRepository->create($data);
    }
}

