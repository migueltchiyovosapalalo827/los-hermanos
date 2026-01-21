<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_suppliers(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        Supplier::factory()->count(3)->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/suppliers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'nif',
                        'status',
                    ],
                ],
            ]);
    }

    public function test_can_create_supplier(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/suppliers', [
                'name' => 'Fornecedor Teste',
                'nif' => '123456789',
                'contact_person' => 'João Silva',
                'phone' => '123456789',
                'email' => 'fornecedor@teste.com',
                'status' => 'active',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'name',
                    'nif',
                ],
            ]);

        $this->assertDatabaseHas('suppliers', [
            'name' => 'Fornecedor Teste',
            'nif' => '123456789',
        ]);
    }

    public function test_can_show_single_supplier(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/suppliers/' . $supplier->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'nif',
                ],
            ]);
    }

    public function test_can_update_supplier(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/suppliers/' . $supplier->id, [
                'name' => 'Fornecedor Atualizado',
            ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Fornecedor atualizado com sucesso']);

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Fornecedor Atualizado',
        ]);
    }

    public function test_can_delete_supplier(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $supplier = Supplier::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/suppliers/' . $supplier->id);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Fornecedor deletado com sucesso']);

        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_returns_404_when_supplier_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/suppliers/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Fornecedor não encontrado']);
    }
}

