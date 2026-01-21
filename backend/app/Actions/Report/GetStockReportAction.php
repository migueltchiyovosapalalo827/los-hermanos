<?php

namespace App\Actions\Report;

use App\Services\ReportService;

class GetStockReportAction
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function execute(array $filters = []): array
    {
        return $this->reportService->getStockReport($filters);
    }
}

