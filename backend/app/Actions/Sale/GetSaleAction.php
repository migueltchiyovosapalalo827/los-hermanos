<?php

namespace App\Actions\Sale;

use App\Models\Sale;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetSaleAction
{
    public function execute(string $id): Sale
    {
        $sale = Sale::with(['fuel', 'pump', 'operator', 'customer'])->find($id);
        
        if (!$sale) {
            throw new ModelNotFoundException('Venda não encontrada');
        }

        return $sale;
    }
}

