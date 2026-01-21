<?php

namespace Database\Factories;

use App\Models\Fuel;
use App\Models\Pump;
use Illuminate\Database\Eloquent\Factories\Factory;

class PumpFactory extends Factory
{
    protected $model = Pump::class;

    public function definition(): array
    {
        return [
            'code' => 'B' . fake()->unique()->numberBetween(1, 10),
            'fuel_id' => Fuel::factory(),
            'status' => 'active',
            'notes' => null,
        ];
    }
}
