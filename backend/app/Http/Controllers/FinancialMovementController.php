<?php

namespace App\Http\Controllers;

use App\Actions\FinancialMovement\CreateFinancialMovementAction;
use App\Actions\FinancialMovement\DeleteFinancialMovementAction;
use App\Actions\FinancialMovement\GetAllFinancialMovementsAction;
use App\Actions\FinancialMovement\GetFinancialMovementAction;
use App\Actions\FinancialMovement\UpdateFinancialMovementAction;
use App\Http\Requests\CreateFinancialMovementRequest;
use App\Http\Requests\GetFinancialMovementsRequest;
use App\Http\Requests\UpdateFinancialMovementRequest;
use App\Http\Resources\FinancialMovementResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class FinancialMovementController extends Controller
{
    public function index(GetFinancialMovementsRequest $request, GetAllFinancialMovementsAction $getAllFinancialMovementsAction): JsonResponse
    {
        try {
            $movements = $getAllFinancialMovementsAction->execute($request->validated());
            return response()->json(['data' => FinancialMovementResource::collection($movements)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar movimentações', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreateFinancialMovementRequest $request, CreateFinancialMovementAction $createFinancialMovementAction): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['created_by'] = $request->user()->id;

            $movement = $createFinancialMovementAction->execute($validated);
            return response()->json([
                'message' => 'Movimentação registrada com sucesso',
                'data' => new FinancialMovementResource($movement)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar movimentação', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetFinancialMovementAction $getFinancialMovementAction): JsonResponse
    {
        try {
            $movement = $getFinancialMovementAction->execute($id);
            return response()->json(['data' => new FinancialMovementResource($movement)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Movimentação não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar movimentação', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateFinancialMovementRequest $request, string $id, GetFinancialMovementAction $getFinancialMovementAction, UpdateFinancialMovementAction $updateFinancialMovementAction): JsonResponse
    {
        try {
            $movement = $getFinancialMovementAction->execute($id);
            $movement = $updateFinancialMovementAction->execute($movement, $request->validated());
            
            return response()->json([
                'message' => 'Movimentação atualizada com sucesso',
                'data' => new FinancialMovementResource($movement)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Movimentação não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar movimentação', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, GetFinancialMovementAction $getFinancialMovementAction, DeleteFinancialMovementAction $deleteFinancialMovementAction): JsonResponse
    {
        try {
            $movement = $getFinancialMovementAction->execute($id);
            $deleteFinancialMovementAction->execute($movement);
            
            return response()->json(['message' => 'Movimentação deletada com sucesso'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Movimentação não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar movimentação', 'error' => $e->getMessage()], 500);
        }
    }
}
