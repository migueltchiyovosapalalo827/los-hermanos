<?php

namespace Database\Factories;

use App\Models\Fuel;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 100, 5000);
        $pricePerLiter = fake()->randomFloat(2, 1.5, 2.5);
        
        return [
            'purchase_number' => 'PUR-' . fake()->unique()->numerify('######'),
            'supplier_id' => Supplier::factory(),
            'fuel_id' => Fuel::factory(),
            'quantity_liters' => $quantity,
            'price_per_liter' => $pricePerLiter,
            'total_amount' => $quantity * $pricePerLiter,
            'invoice_number' => fake()->optional()->numerify('INV-######'),
            'received_at' => fake()->dateTime(),
            'notes' => fake()->optional()->sentence(),
            'created_by' => User::factory(),
        ];
    }
}

