<?php

namespace App\Http\Controllers;

use App\Actions\Purchase\CreatePurchaseAction;
use App\Actions\Purchase\GetAllPurchasesAction;
use App\Actions\Purchase\GetPurchaseAction;
use App\Http\Requests\CreatePurchaseRequest;
use App\Http\Requests\GetPurchasesRequest;
use App\Http\Resources\PurchaseResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class PurchaseController extends Controller
{
    public function index(GetPurchasesRequest $request, GetAllPurchasesAction $getAllPurchasesAction): JsonResponse
    {
        try {
            $purchases = $getAllPurchasesAction->execute($request->validated());
            return response()->json(['data' => PurchaseResource::collection($purchases)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar compras', 'error' => $e->getMessage()], 500);
        }
    }

    public function getSupplierPurchases(string $id, GetAllPurchasesAction $getAllPurchasesAction): JsonResponse
    {
        try {
            $purchases = $getAllPurchasesAction->execute(['supplier_id' => $id]);
            return response()->json(['data' => PurchaseResource::collection($purchases)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar compras do fornecedor', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreatePurchaseRequest $request, CreatePurchaseAction $createPurchaseAction): JsonResponse
    {
        try {
            $purchase = $createPurchaseAction->execute($request->validated());
            return response()->json([
                'message' => 'Compra registrada com sucesso',
                'data' => new PurchaseResource($purchase)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar compra', 'error' => $e->getMessage()], 400);
        }
    }

    public function show(string $id, GetPurchaseAction $getPurchaseAction): JsonResponse
    {
        try {
            $purchase = $getPurchaseAction->execute($id);
            return response()->json(['data' => new PurchaseResource($purchase)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Compra não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar compra', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(): JsonResponse
    {
        return response()->json(['message' => 'Compras não podem ser editadas'], 403);
    }

    public function destroy(): JsonResponse
    {
        return response()->json(['message' => 'Compras não podem ser deletadas'], 403);
    }
}
