<?php

namespace App\Actions\User;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuditLogService;

class DeleteUserAction
{
    public function __construct(
        private UserRepository $userRepository,
        private AuditLogService $auditLogService
    ) {}

    public function execute(User $user): bool
    {
        $oldValues = $user->toArray();
        
        $result = $this->userRepository->delete($user);
        
        $this->auditLogService->log('user.deleted', null, $oldValues, null);
        
        return $result;
    }
}

