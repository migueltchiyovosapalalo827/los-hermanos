<?php

namespace App\Actions\CashRegister;

use App\Repositories\CashRegisterRepository;

class GetAllCashRegistersAction
{
    public function __construct(
        private CashRegisterRepository $cashRegisterRepository
    ) {}

    public function execute()
    {
        return $this->cashRegisterRepository->getAll();
    }
}

