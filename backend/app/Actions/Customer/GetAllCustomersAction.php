<?php

namespace App\Actions\Customer;

use App\Repositories\CustomerRepository;

class GetAllCustomersAction
{
    public function __construct(
        private CustomerRepository $customerRepository
    ) {}

    public function execute()
    {
        return $this->customerRepository->getAll();
    }
}

