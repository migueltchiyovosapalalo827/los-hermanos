<?php

namespace App\Actions\CashRegister;

use App\Models\CashRegister;
use App\Repositories\CashRegisterRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CloseCashRegisterAction
{
    public function __construct(
        private CashRegisterRepository $cashRegisterRepository
    ) {}

    public function execute(string $id, array $data): CashRegister
    {
        $register = $this->cashRegisterRepository->findById((int) $id);
        
        if (!$register) {
            throw new ModelNotFoundException('Caixa não encontrado');
        }

        if ($register->status === 'closed') {
            throw new \Exception('Caixa já está fechado');
        }

        $data['closing_time'] = now();
        $data['status'] = 'closed';

        $register = $this->cashRegisterRepository->update($register, $data);
        $register->load('financialMovements');
        
        return $register;
    }
}

