<?php

namespace App\Actions\Customer;

use App\Models\Customer;
use App\Repositories\CustomerRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateCustomerAction
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function execute(array $data, string $id): Customer
    {
        $customer = $this->customerRepository->findById((int) $id);
        
        if (!$customer) {
            throw new ModelNotFoundException('Cliente não encontrado');
        }

        return $this->customerRepository->update($customer, $data);
    }
}

