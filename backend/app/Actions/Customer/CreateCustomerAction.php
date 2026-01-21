<?php

namespace App\Actions\Customer;

use App\Models\Customer;
use App\Repositories\CustomerRepository;

class CreateCustomerAction
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function execute(array $data): Customer
    {
        return $this->customerRepository->create($data);
    }
}