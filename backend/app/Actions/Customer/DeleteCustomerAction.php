<?php

namespace App\Actions\Customer;

use App\Repositories\CustomerRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteCustomerAction
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function execute(string $id): void
    {
        $customer = $this->customerRepository->findById((int) $id);
        
        if (!$customer) {
            throw new ModelNotFoundException('Cliente não encontrado');
        }

        $this->customerRepository->delete($customer);
    }
}

