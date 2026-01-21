<?php

namespace App\Actions\User;

use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;

class GetAllUsersAction
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(): Collection
    {
        return $this->userRepository->getAll();
    }
}

