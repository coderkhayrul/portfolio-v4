<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndAuthLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_split_screen_admin_auth_layout_with_noindex(): void
    {
        $response = $this->get('/login');

        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('content="noindex, nofollow"', $html);
        $this->assertStringContainsString('class="auth-body"', $html);
        $this->assertStringContainsString('class="auth-wrap"', $html);
        $this->assertStringContainsString('assets/admin/css/admin.css', $html);
        $this->assertStringContainsString('assets/admin/js/admin.js', $html);
        $this->assertStringNotContainsString('assets/frontend/css/style.css', $html);
        $this->assertStringNotContainsString('register.html', $html);
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
    }

    public function test_admin_dashboard_renders_all_mastered_sections_with_noindex(): void
    {
        $user = User::factory()->create([
            'name' => 'Khayrul Islam Shanto',
            'email' => 'khayrul@example.com',
        ]);

        foreach (['/dashboard', '/admin'] as $path) {
            $response = $this->actingAs($user)->get($path);

            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringContainsString('content="noindex, nofollow"', $html);
            $this->assertStringContainsString('class="admin-sidebar"', $html);
            $this->assertStringContainsString('class="topbar"', $html);
            $this->assertStringContainsString('class="admin-bottom d-lg-none"', $html);
            $this->assertStringContainsString('id="quickCreate"', $html);
            $this->assertStringContainsString('id="visitChart"', $html);
            $this->assertStringContainsString('class="donut"', $html);
            $this->assertStringContainsString('class="msg-list"', $html);
            $this->assertStringContainsString('class="table a-table"', $html);
            $this->assertStringContainsString('class="setup-box"', $html);
            $this->assertStringContainsString('class="timeline-s"', $html);
            $this->assertStringContainsString('assets/admin/css/admin.css', $html);
            $this->assertStringContainsString('assets/admin/js/admin.js', $html);
            $this->assertStringNotContainsString('assets/frontend/css/style.css', $html);
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        }
    }
}
