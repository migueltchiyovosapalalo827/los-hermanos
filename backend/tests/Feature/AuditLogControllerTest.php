<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_audit_logs(): void
    {
        $user = User::factory()->create(['status' => 'active', 'role' => 'admin']);
        AuditLog::factory()->count(5)->create(['user_id' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/audit-logs');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'action',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_can_filter_audit_logs_by_user_id(): void
    {
        $user1 = User::factory()->create(['status' => 'active', 'role' => 'admin']);
        $user2 = User::factory()->create(['status' => 'active']);
        
        AuditLog::factory()->count(3)->create(['user_id' => $user1->id]);
        AuditLog::factory()->count(2)->create(['user_id' => $user2->id]);

        $token = $user1->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/audit-logs?user_id=' . $user1->id);

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data'));
    }

    public function test_can_show_single_audit_log(): void
    {
        $user = User::factory()->create(['status' => 'active', 'role' => 'admin']);
        $log = AuditLog::factory()->create(['user_id' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/audit-logs/' . $log->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user_id',
                    'action',
                    'created_at',
                ],
            ]);
    }

    public function test_returns_404_when_audit_log_not_found(): void
    {
        $user = User::factory()->create(['status' => 'active', 'role' => 'admin']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/audit-logs/999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Log não encontrado']);
    }
}

