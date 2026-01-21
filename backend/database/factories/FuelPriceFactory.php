<?php

namespace Database\Factories;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FuelPriceFactory extends Factory
{
    protected $model = FuelPrice::class;

    public function definition(): array
    {
        return [
            'fuel_id' => Fuel::factory(),
            'price_per_liter' => fake()->randomFloat(2, 1.5, 3.0),
            'effective_date' => fake()->date(),
            'created_by' => User::factory(),
        ];
    }
}

