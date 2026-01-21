<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => fake()->randomElement(['create', 'update', 'delete', 'view']),
            'model_type' => fake()->randomElement(['App\Models\Sale', 'App\Models\Purchase', 'App\Models\Customer']),
            'model_id' => fake()->numberBetween(1, 100),
            'old_values' => null,
            'new_values' => ['field' => 'value'],
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}

