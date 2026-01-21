<?php

namespace Database\Factories;

use App\Models\Fuel;
use Illuminate\Database\Eloquent\Factories\Factory;

class FuelFactory extends Factory
{
    protected $model = Fuel::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Gasolina', 'Gasóleo', 'Gás', 'AdBlue']),
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'unit' => 'liters',
            'status' => 'active',
        ];
    }
}
