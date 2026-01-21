<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Rotas de usuários
    Route::apiResource('users', \App\Http\Controllers\UserController::class);
    
    // Rotas de combustíveis
    Route::apiResource('fuels', \App\Http\Controllers\FuelController::class);
    Route::get('fuels/{fuelId}/prices', [\App\Http\Controllers\FuelPriceController::class, 'index']);
    Route::post('fuels/{fuelId}/prices', [\App\Http\Controllers\FuelPriceController::class, 'store']);
    Route::get('fuels/{fuelId}/prices/current', [\App\Http\Controllers\FuelPriceController::class, 'current']);
    Route::apiResource('fuel-prices', \App\Http\Controllers\FuelPriceController::class)->only(['show']);
    
    // Rotas de bombas
    Route::apiResource('pumps', \App\Http\Controllers\PumpController::class);
    
    // Rotas de vendas
    Route::apiResource('sales', \App\Http\Controllers\SaleController::class);
    Route::post('sales/{id}/cancel', [\App\Http\Controllers\SaleController::class, 'cancel']);
    
    // Rotas de clientes
    Route::apiResource('customers', \App\Http\Controllers\CustomerController::class);
    Route::get('customers/{id}/history', [\App\Http\Controllers\CustomerController::class, 'history']);
    Route::get('customers/{id}/credit', [\App\Http\Controllers\CustomerController::class, 'credit']);
    Route::put('customers/{id}/credit', [\App\Http\Controllers\CustomerController::class, 'updateCredit']);
    Route::post('customers/{id}/credit/payment', [\App\Http\Controllers\CustomerController::class, 'creditPayment']);
    
    // Rotas de fornecedores
    Route::apiResource('suppliers', \App\Http\Controllers\SupplierController::class);
    Route::get('suppliers/{id}/purchases', [\App\Http\Controllers\PurchaseController::class, 'getSupplierPurchases']);
    
    // Rotas de compras
    Route::apiResource('purchases', \App\Http\Controllers\PurchaseController::class);
    
    // Rotas de caixa
    Route::get('cash-registers', [\App\Http\Controllers\CashRegisterController::class, 'index']);
    Route::get('cash-registers/current', [\App\Http\Controllers\CashRegisterController::class, 'current']);
    Route::post('cash-registers/open', [\App\Http\Controllers\CashRegisterController::class, 'open']);
    Route::post('cash-registers/{id}/close', [\App\Http\Controllers\CashRegisterController::class, 'close']);
    Route::get('cash-registers/{id}', [\App\Http\Controllers\CashRegisterController::class, 'show']);
    
    // Rotas de movimentações financeiras
    Route::apiResource('financial-movements', \App\Http\Controllers\FinancialMovementController::class);
    
    // Rota de dashboard
    Route::get('dashboard', [\App\Http\Controllers\ReportController::class, 'dashboard']);
    
    // Rotas de relatórios
    Route::get('reports/sales', [\App\Http\Controllers\ReportController::class, 'sales']);
    Route::get('reports/financial', [\App\Http\Controllers\ReportController::class, 'financial']);
    Route::get('reports/stock', [\App\Http\Controllers\ReportController::class, 'stock']);
    Route::get('reports/operator/{operatorId}', [\App\Http\Controllers\ReportController::class, 'operator']);
    Route::get('reports/pump/{pumpId}', [\App\Http\Controllers\ReportController::class, 'pump']);
    Route::get('reports/dashboard', [\App\Http\Controllers\ReportController::class, 'dashboard']);
    Route::get('reports/pdf', [\App\Http\Controllers\ReportController::class, 'pdf']);
    Route::get('reports/excel', [\App\Http\Controllers\ReportController::class, 'excel']);
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index']);
    
    // Rotas de auditoria (apenas admin)
    Route::middleware('permission:admin')->group(function () {
        Route::get('audit-logs', [\App\Http\Controllers\AuditLogController::class, 'index']);
        Route::get('audit-logs/{id}', [\App\Http\Controllers\AuditLogController::class, 'show']);
    });
});



