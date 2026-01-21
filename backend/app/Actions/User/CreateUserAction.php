<?php

namespace App\Actions\User;

use App\Repositories\UserRepository;
use App\Services\AuditLogService;

class CreateUserAction
{
    public function __construct(
        private UserRepository $userRepository,
        private AuditLogService $auditLogService
    ) {}

    public function execute(array $data)
    {
        $user = $this->userRepository->create($data);
        
        $this->auditLogService->log('user.created', $user, null, $user->toArray());
        
        return $user;
    }
}

