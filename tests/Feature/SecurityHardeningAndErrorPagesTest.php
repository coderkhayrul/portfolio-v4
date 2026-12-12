<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityHardeningAndErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_web_and_api_responses(): void
    {
        $this->seed(DatabaseSeeder::class);

        $webResponse = $this->get('/');
        $webResponse->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $apiResponse = $this->getJson('/api/v1/health');
        $apiResponse->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_custom_404_and_500_error_views_use_brand_tokens(): void
    {
        $notFound = $this->get('/non-existent-route-check');
        $notFound->assertNotFound();

        $html404 = $notFound->getContent();
        $this->assertStringContainsString('#060b16', $html404);
        $this->assertStringContainsString('#c6f432', $html404);
        $this->assertStringContainsString('noindex, nofollow', $html404);
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html404);

        $html500 = view('errors.500')->render();
        $this->assertStringContainsString('#060b16', $html500);
        $this->assertStringContainsString('#c6f432', $html500);
        $this->assertStringContainsString('noindex, nofollow', $html500);
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html500);
    }

    public function test_public_register_route_is_disabled_and_admin_routes_are_protected_and_throttled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();

        $adminWebRoute = Route::getRoutes()->getByName('admin.dashboard');
        $this->assertNotNull($adminWebRoute);
        $this->assertContains('auth', $adminWebRoute->gatherMiddleware());
        $this->assertContains('throttle:admin', $adminWebRoute->gatherMiddleware());

        $adminApiRoute = Route::getRoutes()->getByName('api.v1.admin.projects.index');
        $this->assertNotNull($adminApiRoute);
        $this->assertContains('auth:sanctum', $adminApiRoute->gatherMiddleware());
        $this->assertContains('throttle:admin', $adminApiRoute->gatherMiddleware());
    }
}
