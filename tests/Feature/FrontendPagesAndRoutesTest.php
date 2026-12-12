<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_frontend_pages_render_without_inline_scripts(): void
    {
        $paths = [
            '/',
            '/about',
            '/services',
            '/projects',
            '/projects/multi-vendor-marketplace',
            '/blog',
            '/blog/structuring-large-laravel-projects',
            '/shop',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);

            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringContainsString('data-theme="dark"', $html);
            $this->assertStringContainsString('name="csrf-token"', $html);
            $this->assertStringContainsString('assets/frontend/css/style.css', $html);
            $this->assertStringContainsString('assets/frontend/js/script.js', $html);
            $this->assertStringNotContainsString('admin.css', $html);
            $this->assertStringNotContainsString('admin.js', $html);
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        }
    }

    public function test_admin_web_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/projects')->assertRedirect('/login');

        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/projects')->assertOk();
    }

    public function test_api_v1_admin_routes_require_sanctum_and_token_endpoint_works(): void
    {
        $this->getJson('/api/v1/projects')->assertOk();
        $this->getJson('/api/v1/admin/projects')->assertUnauthorized();

        $user = User::factory()->create();

        $tokenResponse = $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'test-suite',
        ]);

        $tokenResponse->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name', 'email']]);

        $token = $tokenResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/admin/projects')
            ->assertOk();
    }
}
