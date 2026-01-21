<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Pump;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_can_be_created(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $pump = Pump::factory()->create(['fuel_id' => $fuel->id]);
        
        FuelPrice::create([
            'fuel_id' => $fuel->id,
            'price_per_liter' => 2.50,
            'effective_date' => now(),
            'created_by' => $user->id,
        ]);

        Stock::create([
            'fuel_id' => $fuel->id,
            'current_quantity' => 1000.0,
            'minimum_level' => 100.0,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/sales', [
                'fuel_id' => $fuel->id,
                'pump_id' => $pump->id,
                'quantity_liters' => 50.0,
                'payment_method' => 'cash',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'sale_number',
                    'quantity_liters',
                    'total_amount',
                ],
            ]);
    }
}
