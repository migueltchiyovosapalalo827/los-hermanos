<?php

namespace App\Http\Controllers;

use App\Actions\AuditLog\GetAllAuditLogsAction;
use App\Actions\AuditLog\GetAuditLogAction;
use App\Http\Requests\GetAuditLogsRequest;
use App\Http\Resources\AuditLogResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    public function index(GetAuditLogsRequest $request, GetAllAuditLogsAction $getAllAuditLogsAction): JsonResponse
    {
        try {
            $logs = $getAllAuditLogsAction->execute($request->validated());
            return response()->json(['data' => AuditLogResource::collection($logs)], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar logs', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id, GetAuditLogAction $getAuditLogAction): JsonResponse
    {
        try {
            $log = $getAuditLogAction->execute($id);
            return response()->json(['data' => new AuditLogResource($log)], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Log não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao buscar log', 'error' => $e->getMessage()], 500);
        }
    }
}

