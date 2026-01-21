<?php

namespace App\Http\Controllers;

use App\Actions\User\CreateUserAction;
use App\Actions\User\DeleteUserAction;
use App\Actions\User\GetAllUsersAction;
use App\Actions\User\GetUserAction;
use App\Actions\User\UpdateUserAction;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function index(GetAllUsersAction $getAllUsersAction): JsonResponse
    {
        try {
            $users = $getAllUsersAction->execute();
            return response()->json([
                'data' => UserResource::collection($users),
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar usuários', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(StoreUserRequest $request, CreateUserAction $createUserAction): JsonResponse
    {
        try {
            $user = $createUserAction->execute($request->validated());
            return response()->json([
                'message' => 'Usuário criado com sucesso',
                'data' => new UserResource($user),
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao criar usuário', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetUserAction $getUserAction): JsonResponse
    {
        try {
            $user = $getUserAction->execute($id);
            return response()->json([
                'data' => new UserResource($user),
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Usuário não encontrado',
            ], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar usuário', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateUserRequest $request, string $id, GetUserAction $getUserAction, UpdateUserAction $updateUserAction): JsonResponse
    {
        try {
            $user = $getUserAction->execute($id);
            $user = $updateUserAction->execute($user, $request->validated());
            
            return response()->json([
                'message' => 'Usuário atualizado com sucesso',
                'data' => new UserResource($user),
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Usuário não encontrado',
            ], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao atualizar usuário', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(string $id, GetUserAction $getUserAction, DeleteUserAction $deleteUserAction): JsonResponse
    {
        try {
            $user = $getUserAction->execute($id);
            $deleteUserAction->execute($user);
            
            return response()->json([
                'message' => 'Usuário deletado com sucesso',
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Usuário não encontrado',
            ], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao deletar usuário', 'error' => $e->getMessage()], 500);
        }
    }
}
