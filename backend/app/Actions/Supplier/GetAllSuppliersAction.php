<?php

namespace App\Actions\Supplier;

use App\Repositories\SupplierRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllSuppliersAction
{
    public function __construct(
        private SupplierRepository $supplierRepository
    ) {}

    public function execute(): Collection
    {
        return $this->supplierRepository->getAll();
    }
}

