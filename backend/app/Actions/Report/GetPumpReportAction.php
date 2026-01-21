<?php

namespace App\Actions\Report;

use App\Services\ReportService;

class GetPumpReportAction
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function execute(int $pumpId, array $filters): array
    {
        return $this->reportService->getPumpReport($pumpId, $filters);
    }
}

