<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuelControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_fuels(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        Fuel::factory()->count(3)->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuels');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'code',
                        'status',
                    ],
                ],
            ]);
    }

    public function test_can_create_fuel(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/fuels', [
                'name' => 'Gasolina',
                'code' => 'GAS001',
                'unit' => 'litros',
                'status' => 'active',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'name',
                    'code',
                ],
            ]);

        $this->assertDatabaseHas('fuels', [
            'name' => 'Gasolina',
            'code' => 'GAS001',
        ]);
    }

    public function test_can_show_single_fuel(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuels/' . $fuel->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'code',
                ],
            ]);
    }

    public function test_can_update_fuel(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/fuels/' . $fuel->id, [
                'name' => 'Gasolina Atualizada',
            ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Combustível atualizado com sucesso']);

        $this->assertDatabaseHas('fuels', [
            'id' => $fuel->id,
            'name' => 'Gasolina Atualizada',
        ]);
    }

    public function test_can_delete_fuel(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/fuels/' . $fuel->id);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Combustível deletado com sucesso']);

        $this->assertDatabaseMissing('fuels', ['id' => $fuel->id]);
    }

    public function test_returns_404_when_fuel_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/fuels/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Combustível não encontrado']);
    }
}

