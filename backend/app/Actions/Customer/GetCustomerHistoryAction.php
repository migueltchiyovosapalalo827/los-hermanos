<?php

namespace App\Actions\Customer;

use App\Repositories\CustomerRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GetCustomerHistoryAction
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function execute(string $id)
    {
        $customer = $this->customerRepository->findById((int) $id);
        
        if (!$customer) {
            throw new ModelNotFoundException('Cliente não encontrado');
        }

        return $customer->sales()
            ->with(['fuel', 'pump', 'operator'])
            ->latest()
            ->get();
    }
}

