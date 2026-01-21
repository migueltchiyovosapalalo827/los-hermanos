<?php

namespace Database\Factories;

use App\Models\FinancialMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FinancialMovementFactory extends Factory
{
    protected $model = FinancialMovement::class;

    public function definition(): array
    {
        return [
            'cash_register_id' => null,
            'type' => fake()->randomElement(['income', 'expense']),
            'description' => fake()->sentence(),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'payment_method' => fake()->randomElement(['cash', 'debit_card', 'credit_card', 'transfer', 'check']),
            'reference_type' => null,
            'reference_id' => null,
            'created_by' => User::factory(),
        ];
    }
}

