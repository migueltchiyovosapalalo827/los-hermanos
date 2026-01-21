<?php

namespace App\Http\Controllers;

use App\Actions\FuelPrice\CreateFuelPriceAction;
use App\Actions\FuelPrice\GetAllFuelPricesAction;
use App\Actions\FuelPrice\GetCurrentFuelPriceAction;
use App\Actions\FuelPrice\GetFuelPriceAction;
use App\Http\Requests\CreateFuelPriceRequest;
use App\Http\Requests\GetFuelPricesRequest;
use App\Http\Resources\FuelPriceResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class FuelPriceController extends Controller
{
    public function index(string $fuelId, GetAllFuelPricesAction $getAllFuelPricesAction): JsonResponse
    {
        try {
            $prices = $getAllFuelPricesAction->execute(['fuel_id' => $fuelId]);
            return response()->json(['data' => FuelPriceResource::collection($prices)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar preços', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(string $fuelId, CreateFuelPriceRequest $request, CreateFuelPriceAction $createFuelPriceAction): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['fuel_id'] = $fuelId;
            $validated['created_by'] = $request->user()->id;

            $price = $createFuelPriceAction->execute($validated);
            return response()->json([
                'message' => 'Preço definido com sucesso',
                'data' => new FuelPriceResource($price)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao definir preço', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetFuelPriceAction $getFuelPriceAction): JsonResponse
    {
        try {
            $price = $getFuelPriceAction->execute($id);
            return response()->json(['data' => new FuelPriceResource($price)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Preço não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar preço', 'error' => $e->getMessage()], 500);
        }
    }

    public function current(string $fuelId, GetCurrentFuelPriceAction $getCurrentFuelPriceAction): JsonResponse
    {
        try {
            $currentPrice = $getCurrentFuelPriceAction->execute($fuelId);
            return response()->json(['data' => new FuelPriceResource($currentPrice)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar preço atual', 'error' => $e->getMessage()], 500);
        }
    }
}
