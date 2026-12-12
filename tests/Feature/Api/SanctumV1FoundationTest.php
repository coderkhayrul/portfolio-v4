<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\Paginator;
use Tests\TestCase;

class SanctumV1FoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_v1_health_endpoint_responds_cleanly(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
                'version' => 'v1',
            ]);
    }

    public function test_api_v1_user_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertUnauthorized();
    }

    public function test_stateful_web_session_works_on_api_v1(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $response = $this->withHeaders([
            'Referer' => 'http://localhost:8000/dashboard',
            'X-Requested-With' => 'XMLHttpRequest',
        ])->getJson('/api/v1/user');

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $user->id,
                'email' => $user->email,
            ]);
    }

    public function test_bearer_token_works_on_api_v1(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('mobile-vue-client')->plainTextToken;

        $response = $this->withToken($token)->getJson('/api/v1/user');

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $user->id,
                'email' => $user->email,
            ]);
    }

    public function test_paginator_uses_bootstrap_five(): void
    {
        $this->assertSame('pagination::bootstrap-5', Paginator::$defaultView);
        $this->assertSame('pagination::simple-bootstrap-5', Paginator::$defaultSimpleView);
    }
}
