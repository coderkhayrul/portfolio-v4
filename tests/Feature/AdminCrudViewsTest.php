<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_sidebar_and_crud_pages_render_cleanly_with_real_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $project = Project::firstOrFail();
        $post = Post::firstOrFail();

        $routes = [
            '/admin',
            '/dashboard',
            '/admin/pages',
            '/admin/services',
            '/admin/projects',
            '/admin/projects/create',
            "/admin/projects/{$project->id}/edit",
            '/admin/posts',
            '/admin/posts/create',
            "/admin/posts/{$post->id}/edit",
            '/admin/taxonomies',
            '/admin/experiences',
            '/admin/skills',
            '/admin/repositories',
            '/admin/products',
            '/admin/messages',
            '/admin/comments',
            '/admin/subscribers',
            '/admin/media',
            '/admin/seo',
            '/admin/profile',
            '/admin/settings',
        ];

        foreach ($routes as $path) {
            $response = $this->actingAs($admin)->get($path);
            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringContainsString('content="noindex, nofollow"', $html);
            $this->assertStringContainsString('assets/admin/js/modules/crud.js', $html);
            $this->assertStringContainsString('assets/admin/js/modules/engagement.js', $html);
            $this->assertStringContainsString('assets/admin/js/modules/media.js', $html);
            $this->assertStringNotContainsString('assets/frontend/css/style.css', $html);
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        }

        // Verify Dashboard renders live seeded DB metrics, chart series, and dynamic notifications
        $dashboardHtml = $this->actingAs($admin)->get('/admin')->getContent();
        $this->assertStringContainsString('Tanvir Ahmed', $dashboardHtml);
        $this->assertStringContainsString('Structuring large Laravel projects with a service &amp; repository layer', $dashboardHtml);
        $this->assertStringContainsString('Arialkha Limited', $dashboardHtml);
        $this->assertStringContainsString('data-chart=', $dashboardHtml);
        $this->assertStringContainsString('New message from Tanvir Ahmed', $dashboardHtml);
        $this->assertStringContainsString('Views by category', $dashboardHtml);
    }

    public function test_auth_views_use_admin_design_without_inline_scripts_or_register(): void
    {
        foreach (['/login', '/forgot-password', '/reset-password/sample-token'] as $path) {
            $response = $this->get($path);
            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringContainsString('auth-body', $html);
            $this->assertStringContainsString('auth-wrap', $html);
            $this->assertStringContainsString('assets/admin/css/admin.css', $html);
            $this->assertStringContainsString('content="noindex, nofollow"', $html);
            $this->assertStringNotContainsString('/register', $html);
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        }
    }
}
