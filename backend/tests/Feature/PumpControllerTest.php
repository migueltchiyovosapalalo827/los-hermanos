<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\Pump;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PumpControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_pumps(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        Pump::factory()->count(3)->create(['fuel_id' => $fuel->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/pumps');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'code',
                        'fuel_id',
                        'status',
                    ],
                ],
            ]);
    }

    public function test_can_create_pump(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/pumps', [
                'code' => 'BOMBA001',
                'fuel_id' => $fuel->id,
                'status' => 'active',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'code',
                    'fuel_id',
                ],
            ]);

        $this->assertDatabaseHas('pumps', [
            'code' => 'BOMBA001',
            'fuel_id' => $fuel->id,
        ]);
    }

    public function test_can_show_single_pump(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $pump = Pump::factory()->create(['fuel_id' => $fuel->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/pumps/' . $pump->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'code',
                    'fuel_id',
                ],
            ]);
    }

    public function test_can_update_pump(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $pump = Pump::factory()->create(['fuel_id' => $fuel->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/pumps/' . $pump->id, [
                'status' => 'maintenance',
            ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Bomba atualizada com sucesso']);

        $this->assertDatabaseHas('pumps', [
            'id' => $pump->id,
            'status' => 'maintenance',
        ]);
    }

    public function test_can_delete_pump(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $fuel = Fuel::factory()->create();
        $pump = Pump::factory()->create(['fuel_id' => $fuel->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/pumps/' . $pump->id);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Bomba deletada com sucesso']);

        $this->assertDatabaseMissing('pumps', ['id' => $pump->id]);
    }

    public function test_returns_404_when_pump_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/pumps/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Bomba não encontrada']);
    }
}

