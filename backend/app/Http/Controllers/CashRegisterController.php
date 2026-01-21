<?php

namespace App\Http\Controllers;

use App\Actions\CashRegister\CloseCashRegisterAction;
use App\Actions\CashRegister\GetAllCashRegistersAction;
use App\Actions\CashRegister\GetCashRegisterAction;
use App\Actions\CashRegister\OpenCashRegisterAction;
use App\Http\Requests\CloseCashRegisterRequest;
use App\Http\Requests\OpenCashRegisterRequest;
use App\Http\Resources\CashRegisterResource;
use App\Repositories\CashRegisterRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class CashRegisterController extends Controller
{
    public function index(GetAllCashRegistersAction $getAllCashRegistersAction): JsonResponse
    {
        try {
            $registers = $getAllCashRegistersAction->execute();
            return response()->json(['data' => CashRegisterResource::collection($registers)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar caixas', 'error' => $e->getMessage()], 500);
        }
    }

    public function open(OpenCashRegisterRequest $request, OpenCashRegisterAction $openCashRegisterAction): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $validated['operator_id'] = $user->id;

        $register = $openCashRegisterAction->execute($validated);
        return response()->json([
            'message' => 'Caixa aberto com sucesso',
            'data' => new CashRegisterResource($register)
        ], 201);
    }

    public function close(CloseCashRegisterRequest $request, string $id, CloseCashRegisterAction $closeCashRegisterAction): JsonResponse
    {
        try {
            $validated = $request->validated();
            $register = $closeCashRegisterAction->execute($id, $validated);
            
            return response()->json([
                'message' => 'Caixa fechado com sucesso',
                'data' => new CashRegisterResource($register),
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Caixa não encontrado'], 404);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erro de validação', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function show(string $id, GetCashRegisterAction $getCashRegisterAction): JsonResponse
    {
        try {
            $register = $getCashRegisterAction->execute($id);
            return response()->json(['data' => new CashRegisterResource($register)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Caixa não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar caixa', 'error' => $e->getMessage()], 500);
        }
    }

    public function current(CashRegisterRepository $cashRegisterRepository): JsonResponse
    {
        try {
            $user = request()->user();
            $register = $cashRegisterRepository->getOpenByOperator($user->id);
            
            if (!$register) {
                return response()->json(['message' => 'Nenhum caixa aberto encontrado', 'data' => null], 200);
            }

            $register->load(['operator', 'financialMovements']);
            
            // Calcular valores esperados
            $salesAmount = $register->financialMovements()
                ->where('type', 'income')
                ->sum('amount');
            $expensesAmount = $register->financialMovements()
                ->where('type', 'expense')
                ->sum('amount');
            $expectedAmount = $register->opening_amount + $salesAmount - $expensesAmount;

            return response()->json([
                'data' => [
                    'id' => $register->id,
                    'initial_amount' => $register->opening_amount,
                    'sales_amount' => $salesAmount,
                    'expenses_amount' => $expensesAmount,
                    'expected_amount' => $expectedAmount,
                    'opening_time' => $register->opening_time,
                    'status' => $register->status,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar caixa atual', 'error' => $e->getMessage()], 500);
        }
    }
}
