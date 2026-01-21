<?php

namespace App\Actions\CashRegister;

use App\Models\CashRegister;
use App\Repositories\CashRegisterRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetCashRegisterAction
{
    public function __construct(
        private CashRegisterRepository $cashRegisterRepository
    ) {}

    public function execute(string $id): CashRegister
    {
        $register = $this->cashRegisterRepository->findById((int) $id);
        
        if (!$register) {
            throw new ModelNotFoundException('Caixa não encontrado');
        }

        return $register;
    }
}

