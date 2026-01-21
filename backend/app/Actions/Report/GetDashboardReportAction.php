<?php

namespace App\Actions\Report;

use App\Services\ReportService;

class GetDashboardReportAction
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function execute(): array
    {
        $today = now()->format('Y-m-d');
        
        $todaySales = $this->reportService->getSalesReport(['date_from' => $today, 'date_to' => $today]);
        $stockReport = $this->reportService->getStockReport();
        $financialReport = $this->reportService->getFinancialReport(['date_from' => $today, 'date_to' => $today]);

        return [
            'today_sales' => [
                'count' => $todaySales['total_sales'],
                'amount' => $todaySales['total_amount'],
            ],
            'stock_alerts' => $stockReport['low_stock_alerts']->count(),
            'financial' => [
                'income' => $financialReport['total_income'],
                'expense' => $financialReport['total_expense'],
                'balance' => $financialReport['balance'],
            ],
        ];
    }
}

