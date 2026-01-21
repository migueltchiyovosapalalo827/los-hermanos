<?php

namespace App\Http\Controllers;

use App\Actions\Pump\CreatePumpAction;
use App\Actions\Pump\DeletePumpAction;
use App\Actions\Pump\GetAllPumpsAction;
use App\Actions\Pump\GetPumpAction;
use App\Actions\Pump\UpdatePumpAction;
use App\Http\Requests\CreatePumpRequest;
use App\Http\Requests\UpdatePumpRequest;
use App\Http\Resources\PumpResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class PumpController extends Controller
{
    public function index(GetAllPumpsAction $getAllPumpsAction): JsonResponse
    {
        try {
            $pumps = $getAllPumpsAction->execute();
            return response()->json(['data' => PumpResource::collection($pumps)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar bombas', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreatePumpRequest $request, CreatePumpAction $createPumpAction): JsonResponse
    {
        try {
            $pump = $createPumpAction->execute($request->validated());
            return response()->json([
                'message' => 'Bomba criada com sucesso',
                'data' => new PumpResource($pump)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao criar bomba', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetPumpAction $getPumpAction): JsonResponse
    {
        try {
            $pump = $getPumpAction->execute($id);
            return response()->json(['data' => new PumpResource($pump)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Bomba não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar bomba', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdatePumpRequest $request, string $id, GetPumpAction $getPumpAction, UpdatePumpAction $updatePumpAction): JsonResponse
    {
        try {
            $pump = $getPumpAction->execute($id);
            $pump = $updatePumpAction->execute($pump, $request->validated());
            
            return response()->json([
                'message' => 'Bomba atualizada com sucesso',
                'data' => new PumpResource($pump)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Bomba não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar bomba', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, GetPumpAction $getPumpAction, DeletePumpAction $deletePumpAction): JsonResponse
    {
        try {
            $pump = $getPumpAction->execute($id);
            $deletePumpAction->execute($pump);
            
            return response()->json(['message' => 'Bomba deletada com sucesso'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Bomba não encontrada'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar bomba', 'error' => $e->getMessage()], 500);
        }
    }
}
