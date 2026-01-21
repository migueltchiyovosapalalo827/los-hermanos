<?php

namespace App\Http\Controllers;

use App\Actions\Customer\CreateCustomerAction;
use App\Actions\Customer\DeleteCustomerAction;
use App\Actions\Customer\GetAllCustomersAction;
use App\Actions\Customer\GetCustomerAction;
use App\Actions\Customer\GetCustomerHistoryAction;
use App\Actions\Customer\UpdateCustomerAction;
use App\Http\Requests\CreateCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\SaleResource;
use App\Models\Customer;
use App\Models\FinancialMovement;
use App\Models\CashRegister;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function index(GetAllCustomersAction $getAllCustomersAction): JsonResponse
    {
        try {
            $customers = $getAllCustomersAction->execute();
            return response()->json(['data' => CustomerResource::collection($customers)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar clientes', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(CreateCustomerRequest $request, CreateCustomerAction $createCustomerAction): JsonResponse
    {
        try {
            $customer = $createCustomerAction->execute($request->validated());
            return response()->json(['message' => 'Cliente criado com sucesso', 'data' => new CustomerResource($customer)], 201);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erro de validação', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao criar cliente', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetCustomerAction $getCustomerAction): JsonResponse
    {
        try {
            $customer = $getCustomerAction->execute($id);
            return response()->json(['data' => new CustomerResource($customer)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar cliente', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateCustomerRequest $request, string $id, UpdateCustomerAction $updateCustomerAction): JsonResponse
    {
        try {
            $customer = $updateCustomerAction->execute($request->validated(), $id);
            return response()->json(['message' => 'Cliente atualizado com sucesso', 'data' => new CustomerResource($customer)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erro de validação', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar cliente', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, DeleteCustomerAction $deleteCustomerAction): JsonResponse
    {
        try {
            $deleteCustomerAction->execute($id);
            return response()->json(['message' => 'Cliente deletado com sucesso'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar cliente', 'error' => $e->getMessage()], 500);
        }
    }

    public function history(string $id, GetCustomerHistoryAction $getCustomerHistoryAction): JsonResponse
    {
        try {
            $sales = $getCustomerHistoryAction->execute($id);
            return response()->json(['data' => SaleResource::collection($sales)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar histórico do cliente', 'error' => $e->getMessage()], 500);
        }
    }

    public function credit(string $id, GetCustomerAction $getCustomerAction): JsonResponse
    {
        try {
            $customer = $getCustomerAction->execute($id);
            
            // Calcular crédito utilizado (vendas com payment_method 'credit' ou 'transfer' que ainda não foram pagas)
            // Por enquanto, vamos considerar vendas com payment_method 'credit' como crédito utilizado
            $usedCredit = $customer->sales()
                ->where('payment_method', 'credit')
                ->where('status', 'completed')
                ->sum('total_amount');

            // Subtrair pagamentos registrados
            $payments = FinancialMovement::where('type', 'income')
                ->where('description', 'like', "%Pagamento crédito cliente {$customer->id}%")
                ->sum('amount');

            $usedCredit = max(0, $usedCredit - $payments);

            return response()->json([
                'data' => [
                    'credit_limit' => $customer->credit_limit ?? 0,
                    'used_credit' => $usedCredit,
                    'available_credit' => max(0, ($customer->credit_limit ?? 0) - $usedCredit)
                ]
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar dados de crédito', 'error' => $e->getMessage()], 500);
        }
    }

    public function updateCredit(Request $request, string $id, UpdateCustomerAction $updateCustomerAction): JsonResponse
    {
        try {
            $request->validate([
                'credit_limit' => ['required', 'numeric', 'min:0']
            ]);

            $customer = $updateCustomerAction->execute(['credit_limit' => $request->credit_limit], $id);
            
            return response()->json([
                'message' => 'Limite de crédito atualizado com sucesso',
                'data' => new CustomerResource($customer)
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erro de validação', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar limite de crédito', 'error' => $e->getMessage()], 500);
        }
    }

    public function creditPayment(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'amount' => ['required', 'numeric', 'min:0.01']
            ]);

            $customer = Customer::findOrFail($id);
            
            // Buscar caixa aberto do operador atual
            $cashRegister = CashRegister::where('operator_id', auth()->id())
                ->where('status', 'open')
                ->first();
            
            $cashRegisterId = null;
            if ($cashRegister instanceof CashRegister) {
                $cashRegisterId = $cashRegister->id;
            }
            
            // Criar movimentação financeira para registrar o pagamento
            $financialMovement = FinancialMovement::create([
                'cash_register_id' => $cashRegisterId,
                'type' => 'income',
                'amount' => $request->amount,
                'payment_method' => 'cash',
                'description' => "Pagamento crédito cliente {$customer->id} - {$customer->name}",
                'created_by' => auth()->id()
            ]);

            return response()->json([
                'message' => 'Pagamento registrado com sucesso',
                'data' => [
                    'id' => $financialMovement->id,
                    'amount' => $financialMovement->amount,
                    'date' => $financialMovement->created_at
                ]
            ], 201);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Cliente não encontrado'], 404);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erro de validação', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar pagamento', 'error' => $e->getMessage()], 500);
        }
    }
}
