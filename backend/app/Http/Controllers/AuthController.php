<?php

namespace App\Http\Controllers;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Actions\Auth\RegisterAction;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
    
    ) {}

    public function login(LoginRequest $request, LoginAction $loginAction): JsonResponse
    {
        try {
            $result = $loginAction->execute($request->validated());
            
            return response()->json([
                'message' => 'Login realizado com sucesso',
                'data' => $result,
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function logout(Request $request, LogoutAction $logoutAction): JsonResponse
    {
        $logoutAction->execute($request->user());
        
        return response()->json([
            'message' => 'Logout realizado com sucesso',
        ], 200);
    }

    public function register(RegisterRequest $request, RegisterAction $registerAction): JsonResponse
    {
        try {
            $result = $registerAction->execute($request->validated());
            
            return response()->json([
                'message' => 'Usuário criado com sucesso',
                'data' => $result,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar usuário',
                'error' => $e->getMessage(),
            ], 402);
        }
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'data' => new \App\Http\Resources\UserResource($request->user()),
        ], 200);
    }
}
