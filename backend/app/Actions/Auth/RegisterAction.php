<?php

namespace App\Actions\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class RegisterAction
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(array $data): array
    {
        $user = $this->userRepository->create($data);
        
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}

