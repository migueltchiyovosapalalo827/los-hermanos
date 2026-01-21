<?php

namespace App\Http\Controllers;

use App\Actions\Report\GetDashboardReportAction;
use App\Actions\Report\GetFinancialReportAction;
use App\Actions\Report\GetOperatorReportAction;
use App\Actions\Report\GetPumpReportAction;
use App\Actions\Report\GetSalesReportAction;
use App\Actions\Report\GetStockReportAction;
use App\Http\Requests\GetReportsRequest;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function index(GetReportsRequest $request, GetSalesReportAction $getSalesReportAction, GetFinancialReportAction $getFinancialReportAction, GetStockReportAction $getStockReportAction): JsonResponse
    {
        $reportType = $request->input('report_type', 'sales');
        
        try {
            $filters = $request->only(['date_from', 'date_to', 'fuel_id', 'pump_id', 'operator_id']);
            
            switch ($reportType) {
                case 'sales':
                    $report = $getSalesReportAction->execute($filters);
                    break;
                case 'financial':
                    $report = $getFinancialReportAction->execute($request->only(['date_from', 'date_to']));
                    break;
                case 'stock':
                    $report = $getStockReportAction->execute($request->only(['date_from', 'date_to', 'fuel_id']));
                    break;
                default:
                    return response()->json(['message' => 'Tipo de relatório inválido'], 400);
            }
            
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório', 'error' => $e->getMessage()], 500);
        }
    }

    public function sales(GetReportsRequest $request, GetSalesReportAction $getSalesReportAction): JsonResponse
    {
        try {
            $report = $getSalesReportAction->execute($request->validated());
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório de vendas', 'error' => $e->getMessage()], 500);
        }
    }

    public function financial(GetReportsRequest $request, GetFinancialReportAction $getFinancialReportAction): JsonResponse
    {
        try {
            $filters = $request->only(['date_from', 'date_to']);
            $report = $getFinancialReportAction->execute($filters);
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório financeiro', 'error' => $e->getMessage()], 500);
        }
    }

    public function stock(GetReportsRequest $request, GetStockReportAction $getStockReportAction): JsonResponse
    {
        try {
            $filters = $request->only(['date_from', 'date_to', 'fuel_id']);
            $report = $getStockReportAction->execute($filters);
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório de estoque', 'error' => $e->getMessage()], 500);
        }
    }

    public function operator(GetReportsRequest $request, string $operatorId, GetOperatorReportAction $getOperatorReportAction): JsonResponse
    {
        try {
            $filters = $request->only(['date_from', 'date_to']);
            $report = $getOperatorReportAction->execute((int)$operatorId, $filters);
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório do operador', 'error' => $e->getMessage()], 500);
        }
    }

    public function pump(GetReportsRequest $request, string $pumpId, GetPumpReportAction $getPumpReportAction): JsonResponse
    {
        try {
            $filters = $request->only(['date_from', 'date_to']);
            $report = $getPumpReportAction->execute((int)$pumpId, $filters);
            return response()->json(['data' => $report], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório da bomba', 'error' => $e->getMessage()], 500);
        }
    }

    public function dashboard(GetDashboardReportAction $getDashboardReportAction): JsonResponse
    {
        try {
            $data = $getDashboardReportAction->execute();
            return response()->json(['data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar dashboard', 'error' => $e->getMessage()], 500);
        }
    }

    public function pdf(GetReportsRequest $request, GetSalesReportAction $getSalesReportAction, GetFinancialReportAction $getFinancialReportAction, GetStockReportAction $getStockReportAction)
    {
        $reportType = $request->input('report_type', 'sales');
        
        try {
            $filters = $request->only(['date_from', 'date_to', 'fuel_id', 'pump_id', 'operator_id']);
            
            switch ($reportType) {
                case 'sales':
                    $report = $getSalesReportAction->execute($filters);
                    break;
                case 'financial':
                    $report = $getFinancialReportAction->execute($request->only(['date_from', 'date_to']));
                    break;
                case 'stock':
                    $report = $getStockReportAction->execute($request->only(['date_from', 'date_to', 'fuel_id']));
                    break;
                default:
                    return response()->json(['message' => 'Tipo de relatório inválido'], 400);
            }
            
            // Retornar dados formatados para o frontend gerar o PDF
            return response()->json([
                'data' => $report,
                'type' => $reportType,
                'filters' => $filters
            ], 200)->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório PDF', 'error' => $e->getMessage()], 500);
        }
    }

    public function excel(GetReportsRequest $request, GetSalesReportAction $getSalesReportAction, GetFinancialReportAction $getFinancialReportAction, GetStockReportAction $getStockReportAction)
    {
        $reportType = $request->input('report_type', 'sales');
        
        try {
            $filters = $request->only(['date_from', 'date_to', 'fuel_id', 'pump_id', 'operator_id']);
            
            switch ($reportType) {
                case 'sales':
                    $report = $getSalesReportAction->execute($filters);
                    break;
                case 'financial':
                    $report = $getFinancialReportAction->execute($request->only(['date_from', 'date_to']));
                    break;
                case 'stock':
                    $report = $getStockReportAction->execute($request->only(['date_from', 'date_to', 'fuel_id']));
                    break;
                default:
                    return response()->json(['message' => 'Tipo de relatório inválido'], 400);
            }
            
            // Retornar dados formatados para o frontend gerar o Excel
            return response()->json([
                'data' => $report,
                'type' => $reportType,
                'filters' => $filters
            ], 200)->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao gerar relatório Excel', 'error' => $e->getMessage()], 500);
        }
    }
}
