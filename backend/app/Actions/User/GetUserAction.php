<?php

namespace App\Actions\User;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetUserAction
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(string $id): User
    {
        $user = $this->userRepository->findById($id);
        
        if (!$user) {
            throw new ModelNotFoundException('Usuário não encontrado');
        }

        return $user;
    }
}

