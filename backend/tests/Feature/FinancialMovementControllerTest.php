<?php

namespace Tests\Feature;

use App\Models\CashRegister;
use App\Models\FinancialMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialMovementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_financial_movements(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        FinancialMovement::factory()->count(3)->create(['created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/financial-movements');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'description',
                        'amount',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_can_create_financial_movement(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/financial-movements', [
                'type' => 'income',
                'description' => 'Teste de receita',
                'amount' => 100.50,
                'payment_method' => 'cash',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'type',
                    'description',
                    'amount',
                ],
            ]);

        $this->assertDatabaseHas('financial_movements', [
            'type' => 'income',
            'description' => 'Teste de receita',
            'amount' => 100.50,
            'created_by' => $user->id,
        ]);
    }

    public function test_can_show_single_financial_movement(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $movement = FinancialMovement::factory()->create(['created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/financial-movements/' . $movement->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'type',
                    'description',
                    'amount',
                ],
            ]);
    }

    public function test_can_update_financial_movement(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $movement = FinancialMovement::factory()->create(['created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/financial-movements/' . $movement->id, [
                'description' => 'Descrição atualizada',
                'amount' => 200.00,
            ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Movimentação atualizada com sucesso']);

        $this->assertDatabaseHas('financial_movements', [
            'id' => $movement->id,
            'description' => 'Descrição atualizada',
            'amount' => 200.00,
        ]);
    }

    public function test_can_delete_financial_movement(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $movement = FinancialMovement::factory()->create(['created_by' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/financial-movements/' . $movement->id);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Movimentação deletada com sucesso']);

        $this->assertDatabaseMissing('financial_movements', ['id' => $movement->id]);
    }

    public function test_returns_404_when_financial_movement_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/financial-movements/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Movimentação não encontrada']);
    }
}

