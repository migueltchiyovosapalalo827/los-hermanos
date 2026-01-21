<?php

namespace App\Actions\User;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuditLogService;

class UpdateUserAction
{
    public function __construct(
        private UserRepository $userRepository,
        private AuditLogService $auditLogService
    ) {}

    public function execute(User $user, array $data)
    {
        $oldValues = $user->toArray();
        
        $user = $this->userRepository->update($user, $data);
        
        $this->auditLogService->log('user.updated', $user, $oldValues, $user->toArray());
        
        return $user;
    }
}

