<?php

namespace App\Actions\Report;

use App\Services\ReportService;

class GetOperatorReportAction
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function execute(int $operatorId, array $filters): array
    {
        return $this->reportService->getOperatorReport($operatorId, $filters);
    }
}

