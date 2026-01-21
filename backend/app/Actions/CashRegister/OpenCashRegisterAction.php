<?php

namespace App\Actions\CashRegister;

use App\Models\CashRegister;
use App\Repositories\CashRegisterRepository;

class OpenCashRegisterAction
{
    public function __construct(
        private CashRegisterRepository $cashRegisterRepository
    ) {}

    public function execute(array $data): CashRegister
    {
        // Verificar se já existe caixa aberto para este operador
        $openRegister = $this->cashRegisterRepository->getOpenByOperator($data['operator_id']);
        if ($openRegister) {
            throw new \Exception('Já existe um caixa aberto');
        }

        $data['opening_time'] = now();
        $data['status'] = 'open';
        
        return $this->cashRegisterRepository->create($data);
    }
}

