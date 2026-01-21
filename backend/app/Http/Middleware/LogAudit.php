<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAudit
{
    public function __construct(
        private AuditLogService $auditLogService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log apenas para métodos que modificam dados
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $action = strtolower($request->method()) . '.' . $request->route()->getName();
            
            try {
                $this->auditLogService->logAction($action);
            } catch (\Exception $e) {
                // Não interromper o fluxo se o log falhar
            }
        }

        return $response;
    }
}

