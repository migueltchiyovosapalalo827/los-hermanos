<?php

namespace App\Http\Controllers;

use App\Actions\Sale\CancelSaleAction;
use App\Actions\Sale\CreateSaleAction;
use App\Actions\Sale\GetAllSalesAction;
use App\Actions\Sale\GetSaleAction;
use App\Http\Requests\CancelSaleRequest;
use App\Http\Requests\CreateSaleRequest;
use App\Http\Requests\GetSalesRequest;
use App\Http\Resources\SaleResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class SaleController extends Controller
{
    public function index(GetSalesRequest $request, GetAllSalesAction $getAllSalesAction): JsonResponse
    {
        try {
            $sales = $getAllSalesAction->execute($request->validated());
            return response()->json(['data' => SaleResource::collection($sales)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar vendas', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreateSaleRequest $request, CreateSaleAction $createSaleAction): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['operator_id'] = $request->user()->id;

            $sale = $createSaleAction->execute($validated);
            return response()->json([
                'message' => 'Venda registrada com sucesso',
                'data' => new SaleResource($sale)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar venda', 'error' => $e->getMessage()], 400);
        }
    }

    public function show(string $id, GetSaleAction $getSaleAction): JsonResponse
    {
        try {
            $sale = $getSaleAction->execute($id);
            return response()->json(['data' => new SaleResource($sale)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Venda não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar venda', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(): JsonResponse
    {
        return response()->json(['message' => 'Vendas não podem ser editadas'], 403);
    }

    public function destroy(): JsonResponse
    {
        return response()->json(['message' => 'Use o endpoint de cancelamento para cancelar vendas'], 403);
    }

    public function cancel(CancelSaleRequest $request, string $id, GetSaleAction $getSaleAction, CancelSaleAction $cancelSaleAction): JsonResponse
    {
        try {
            $sale = $getSaleAction->execute($id);
            $sale = $cancelSaleAction->execute($sale, $request->validated(), $request->user());
            
            return response()->json([
                'message' => 'Venda cancelada com sucesso',
                'data' => new SaleResource($sale)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Venda não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
