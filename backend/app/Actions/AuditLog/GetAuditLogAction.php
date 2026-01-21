<?php

namespace App\Actions\AuditLog;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetAuditLogAction
{
    public function execute(string $id): AuditLog
    {
        $log = AuditLog::with('user')->find($id);

        if (!$log) {
            throw new ModelNotFoundException('Log não encontrado');
        }

        return $log;
    }
}

