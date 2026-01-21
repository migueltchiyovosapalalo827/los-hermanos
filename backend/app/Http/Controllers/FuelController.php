<?php

namespace App\Http\Controllers;

use App\Actions\Fuel\CreateFuelAction;
use App\Actions\Fuel\DeleteFuelAction;
use App\Actions\Fuel\GetAllFuelsAction;
use App\Actions\Fuel\GetFuelAction;
use App\Actions\Fuel\UpdateFuelAction;
use App\Http\Requests\CreateFuelRequest;
use App\Http\Requests\UpdateFuelRequest;
use App\Http\Resources\FuelResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class FuelController extends Controller
{
    public function index(GetAllFuelsAction $getAllFuelsAction): JsonResponse
    {
        try {
            $fuels = $getAllFuelsAction->execute();
            return response()->json(['data' => FuelResource::collection($fuels)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar combustíveis', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreateFuelRequest $request, CreateFuelAction $createFuelAction): JsonResponse
    {
        try {
            $fuel = $createFuelAction->execute($request->validated());
            return response()->json([
                'message' => 'Combustível criado com sucesso',
                'data' => new FuelResource($fuel)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao criar combustível', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetFuelAction $getFuelAction): JsonResponse
    {
        try {
            $fuel = $getFuelAction->execute($id);
            return response()->json(['data' => new FuelResource($fuel)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Combustível não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar combustível', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateFuelRequest $request, string $id, GetFuelAction $getFuelAction, UpdateFuelAction $updateFuelAction): JsonResponse
    {
        try {
            $fuel = $getFuelAction->execute($id);
            $fuel = $updateFuelAction->execute($fuel, $request->validated());
            
            return response()->json([
                'message' => 'Combustível atualizado com sucesso',
                'data' => new FuelResource($fuel)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Combustível não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar combustível', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, GetFuelAction $getFuelAction, DeleteFuelAction $deleteFuelAction): JsonResponse
    {
        try {
            $fuel = $getFuelAction->execute($id);
            $deleteFuelAction->execute($fuel);
            
            return response()->json(['message' => 'Combustível deletado com sucesso'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Combustível não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar combustível', 'error' => $e->getMessage()], 500);
        }
    }
}
