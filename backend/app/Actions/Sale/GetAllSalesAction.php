<?php

namespace App\Actions\Sale;

use App\Models\Sale;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllSalesAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Sale::with(['fuel', 'pump', 'operator', 'customer']);
        
        if (isset($filters['fuel_id'])) {
            $query->where('fuel_id', $filters['fuel_id']);
        }
        
        if (isset($filters['pump_id'])) {
            $query->where('pump_id', $filters['pump_id']);
        }
        
        if (isset($filters['operator_id'])) {
            $query->where('operator_id', $filters['operator_id']);
        }
        
        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->paginate(50);
    }
}

