<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_purchases(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();
        $fuel = Fuel::factory()->create();
        Purchase::factory()->count(3)->create([
            'supplier_id' => $supplier->id,
            'fuel_id' => $fuel->id,
            'created_by' => $user->id,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/purchases');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'purchase_number',
                        'supplier_id',
                        'fuel_id',
                    ],
                ],
            ]);
    }

    public function test_can_create_purchase(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();
        $fuel = Fuel::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/purchases', [
                'supplier_id' => $supplier->id,
                'fuel_id' => $fuel->id,
                'quantity_liters' => 1000.0,
                'price_per_liter' => 2.50,
                'received_at' => now()->format('Y-m-d'),
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'purchase_number',
                    'supplier_id',
                    'fuel_id',
                ],
            ]);

        $this->assertDatabaseHas('purchases', [
            'supplier_id' => $supplier->id,
            'fuel_id' => $fuel->id,
            'quantity_liters' => 1000.0,
            'price_per_liter' => 2.50,
        ]);
    }

    public function test_can_show_single_purchase(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();
        $fuel = Fuel::factory()->create();
        $purchase = Purchase::factory()->create([
            'supplier_id' => $supplier->id,
            'fuel_id' => $fuel->id,
            'created_by' => $user->id,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/purchases/' . $purchase->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'purchase_number',
                    'supplier_id',
                    'fuel_id',
                ],
            ]);
    }

    public function test_cannot_update_purchase(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/purchases/1', []);

        $response->assertStatus(403)
            ->assertJson(['message' => 'Compras não podem ser editadas']);
    }

    public function test_cannot_delete_purchase(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/purchases/1');

        $response->assertStatus(403)
            ->assertJson(['message' => 'Compras não podem ser deletadas']);
    }

    public function test_returns_404_when_purchase_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/purchases/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Compra não encontrada']);
    }
}

