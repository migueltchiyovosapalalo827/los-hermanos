<?php

namespace App\Actions\Report;

use App\Services\ReportService;

class GetSalesReportAction
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function execute(array $filters): array
    {
        return $this->reportService->getSalesReport($filters);
    }
}

