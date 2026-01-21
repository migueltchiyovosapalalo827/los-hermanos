<?php

namespace App\Http\Controllers;

use App\Actions\Supplier\CreateSupplierAction;
use App\Actions\Supplier\DeleteSupplierAction;
use App\Actions\Supplier\GetAllSuppliersAction;
use App\Actions\Supplier\GetSupplierAction;
use App\Actions\Supplier\UpdateSupplierAction;
use App\Http\Requests\CreateSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function index(GetAllSuppliersAction $getAllSuppliersAction): JsonResponse
    {
        try {
            $suppliers = $getAllSuppliersAction->execute();
            return response()->json(['data' => SupplierResource::collection($suppliers)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar fornecedores', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreateSupplierRequest $request, CreateSupplierAction $createSupplierAction): JsonResponse
    {
        try {
            $supplier = $createSupplierAction->execute($request->validated());
            return response()->json([
                'message' => 'Fornecedor criado com sucesso',
                'data' => new SupplierResource($supplier)
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao criar fornecedor', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetSupplierAction $getSupplierAction): JsonResponse
    {
        try {
            $supplier = $getSupplierAction->execute($id);
            return response()->json(['data' => new SupplierResource($supplier)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Fornecedor não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar fornecedor', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateSupplierRequest $request, string $id, GetSupplierAction $getSupplierAction, UpdateSupplierAction $updateSupplierAction): JsonResponse
    {
        try {
            $supplier = $getSupplierAction->execute($id);
            $supplier = $updateSupplierAction->execute($supplier, $request->validated());
            
            return response()->json([
                'message' => 'Fornecedor atualizado com sucesso',
                'data' => new SupplierResource($supplier)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Fornecedor não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar fornecedor', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, GetSupplierAction $getSupplierAction, DeleteSupplierAction $deleteSupplierAction): JsonResponse
    {
        try {
            $supplier = $getSupplierAction->execute($id);
            $deleteSupplierAction->execute($supplier);
            
            return response()->json(['message' => 'Fornecedor deletado com sucesso'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Fornecedor não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar fornecedor', 'error' => $e->getMessage()], 500);
        }
    }
}
