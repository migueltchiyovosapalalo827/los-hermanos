<?php

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetSupplierAction
{
    public function __construct(
        private SupplierRepository $supplierRepository
    ) {}

    public function execute(string $id): Supplier
    {
        $supplier = $this->supplierRepository->findById($id);
        
        if (!$supplier) {
            throw new ModelNotFoundException('Fornecedor não encontrado');
        }

        $supplier->load('purchases');
        
        return $supplier;
    }
}

