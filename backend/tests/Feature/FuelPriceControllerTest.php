<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuelPriceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_fuel_prices(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        FuelPrice::factory()->count(3)->create(['fuel_id' => $fuel->id, 'created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuels/' . $fuel->id . '/prices');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'fuel_id',
                        'price_per_liter',
                        'effective_date',
                    ],
                ],
            ]);
    }

    public function test_can_create_fuel_price(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/fuels/' . $fuel->id . '/prices', [
                'price_per_liter' => 2.50,
                'effective_date' => now()->format('Y-m-d'),
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'fuel_id',
                    'price_per_liter',
                ],
            ]);

        $this->assertDatabaseHas('fuel_prices', [
            'fuel_id' => $fuel->id,
            'price_per_liter' => 2.50,
            'created_by' => $user->id,
        ]);
    }

    public function test_can_show_single_fuel_price(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $price = FuelPrice::factory()->create(['fuel_id' => $fuel->id, 'created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuel-prices/' . $price->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'fuel_id',
                    'price_per_liter',
                ],
            ]);
    }

    public function test_can_get_current_fuel_price(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        FuelPrice::factory()->create([
            'fuel_id' => $fuel->id,
            'price_per_liter' => 2.50,
            'effective_date' => now(),
            'created_by' => $user->id,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuels/' . $fuel->id . '/prices/current');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'fuel_id',
                    'price_per_liter',
                ],
            ]);
    }

    public function test_returns_404_when_fuel_price_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuel-prices/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Preço não encontrado']);
    }
}

