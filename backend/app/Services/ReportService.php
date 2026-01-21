<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\FinancialMovement;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getSalesReport(array $filters): array
    {
        $query = Sale::with(['fuel', 'pump', 'operator', 'customer']);

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (isset($filters['fuel_id'])) {
            $query->where('fuel_id', $filters['fuel_id']);
        }
        if (isset($filters['pump_id'])) {
            $query->where('pump_id', $filters['pump_id']);
        }
        if (isset($filters['operator_id'])) {
            $query->where('operator_id', $filters['operator_id']);
        }

        $sales = $query->get();

        return [
            'total_sales' => $sales->count(),
            'total_quantity' => $sales->sum('quantity_liters'),
            'total_amount' => $sales->sum('total_amount'),
            'sales' => $sales,
        ];
    }

    public function getFinancialReport(array $filters): array
    {
        $query = FinancialMovement::query();

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $movements = $query->get();

        return [
            'total_income' => $movements->where('type', 'income')->sum('amount'),
            'total_expense' => $movements->where('type', 'expense')->sum('amount'),
            'balance' => $movements->where('type', 'income')->sum('amount') - $movements->where('type', 'expense')->sum('amount'),
            'movements' => $movements,
        ];
    }

    public function getStockReport(array $filters = []): array
    {
        $stocks = Stock::with('fuel')->get();

        // Buscar movimentações de estoque
        $movementsQuery = StockMovement::with(['fuel', 'reference']);

        if (isset($filters['date_from'])) {
            $movementsQuery->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $movementsQuery->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (isset($filters['fuel_id'])) {
            $movementsQuery->where('fuel_id', $filters['fuel_id']);
        }

        $movements = $movementsQuery->orderBy('created_at', 'desc')->get();

        return [
            'stocks' => $stocks,
            'low_stock_alerts' => $stocks->filter(fn($stock) => $stock->isBelowMinimum()),
            'movements' => \App\Http\Resources\StockMovementResource::collection($movements),
        ];
    }

    public function getOperatorReport(int $operatorId, array $filters): array
    {
        $query = Sale::where('operator_id', $operatorId)
            ->with(['fuel', 'pump']);

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $sales = $query->get();

        return [
            'operator_id' => $operatorId,
            'total_sales' => $sales->count(),
            'total_quantity' => $sales->sum('quantity_liters'),
            'total_amount' => $sales->sum('total_amount'),
            'sales' => $sales,
        ];
    }

    public function getPumpReport(int $pumpId, array $filters): array
    {
        $query = Sale::where('pump_id', $pumpId)
            ->with(['fuel', 'operator']);

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $sales = $query->get();

        return [
            'pump_id' => $pumpId,
            'total_sales' => $sales->count(),
            'total_quantity' => $sales->sum('quantity_liters'),
            'total_amount' => $sales->sum('total_amount'),
            'sales' => $sales,
        ];
    }
}

