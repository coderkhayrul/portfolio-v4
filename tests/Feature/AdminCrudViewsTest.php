<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_sidebar_and_crud_pages_render_cleanly_with_real_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $page = Page::firstOrFail();
        $service = Service::firstOrFail();
        $project = Project::firstOrFail();
        $post = Post::firstOrFail();

        $routes = [
            '/admin',
            '/dashboard',
            '/admin/pages',
            "/admin/pages/{$page->id}/edit",
            '/admin/services',
            '/admin/services/create',
            "/admin/services/{$service->id}/edit",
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
            $this->assertStringContainsString('assets/admin/js/modules/catalog-editors.js', $html);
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

    public function test_step4_catalog_views_and_ajax_crud_endpoints_work_end_to_end(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $page = Page::where('slug', 'home')->firstOrFail();

        // 1. Inspect rendered Step 4 editor elements
        $projHtml = $this->actingAs($admin)->get('/admin/projects/create')->assertOk()->getContent();
        $this->assertStringContainsString('id="conList"', $projHtml);
        $this->assertStringContainsString('id="resList"', $projHtml);
        $this->assertStringContainsString('id="coverDrop"', $projHtml);
        $this->assertStringContainsString('data-name="tech_stack_json"', $projHtml);

        $svcHtml = $this->actingAs($admin)->get('/admin/services/create')->assertOk()->getContent();
        $this->assertStringContainsString('id="repList"', $svcHtml);
        $this->assertStringContainsString('data-name="deliverables_json"', $svcHtml);
        $this->assertStringContainsString('data-name="tech_json"', $svcHtml);

        $svcIdxHtml = $this->actingAs($admin)->get('/admin/services')->assertOk()->getContent();
        $this->assertStringContainsString('id="planModal"', $svcIdxHtml);
        $this->assertStringContainsString('id="faqModal"', $svcIdxHtml);

        $pageIdxHtml = $this->actingAs($admin)->get('/admin/pages')->assertOk()->getContent();
        $this->assertStringContainsString('id="navForm"', $pageIdxHtml);
        $this->assertStringContainsString('id="footerForm"', $pageIdxHtml);
        $this->assertStringContainsString('id="newPageModal"', $pageIdxHtml);

        $pageEditHtml = $this->actingAs($admin)->get("/admin/pages/{$page->id}/edit")->assertOk()->getContent();
        $this->assertStringContainsString('id="outline"', $pageEditHtml);

        $taxHtml = $this->actingAs($admin)->get('/admin/taxonomies')->assertOk()->getContent();
        $this->assertStringContainsString('id="tab-blog"', $taxHtml);
        $this->assertStringContainsString('id="tab-project"', $taxHtml);
        $this->assertStringContainsString('id="tab-tags"', $taxHtml);
        $this->assertStringContainsString('id="bulkTagForm"', $taxHtml);
        $this->assertStringContainsString('id="tagCloud"', $taxHtml);

        // 2. Submit AJAX-compatible multipart Project creation matching _form.blade.php fields
        $cover = UploadedFile::fake()->image('case-cover.png', 1200, 630);
        $projRes = $this->actingAs($admin)->post('/api/v1/admin/projects', [
            'title' => 'Enterprise Multi-Tenant ERP',
            'summary' => 'Modular Laravel ERP architecture with real-time reporting.',
            'client' => 'Dhaka Logistics',
            'year' => '2026',
            'constraints_json' => ['Legacy SQL locks', 'Zero downtime cutover'],
            'approach_json' => ['Event sourcing', 'Read replicas'],
            'highlights_json' => ['Real-time stock alerts'],
            'metrics_json' => [
                ['value' => '-72%', 'label' => 'Query latency'],
            ],
            'learnings' => 'Index JSON queries early',
            'tech_stack_json' => ['Laravel 13', 'PostgreSQL', 'Redis'],
            'cover' => $cover,
            'status' => 'published',
            'is_featured' => '1',
            'show_home' => '1',
        ], ['Accept' => 'application/json']);
        $projRes->assertCreated();
        $this->assertDatabaseHas('projects', ['slug' => 'enterprise-multi-tenant-erp']);

        // 3. Submit Service creation with full pricing, deliverables, and tech fields
        $svcRes = $this->actingAs($admin)->postJson('/api/v1/admin/services', [
            'title' => 'Cloud Migration Sprint',
            'short_desc' => 'Zero-downtime VPS and container cutover.',
            'icon' => 'fa-solid fa-cloud',
            'price' => '950',
            'price_unit' => 'one-time',
            'price_label' => 'From $950 · one-time',
            'features' => ['Dockerization', 'Zero-downtime Nginx reload'],
            'deliverables_json' => ['Terraform scripts', 'Runbook PDF'],
            'tech_json' => ['Nginx', 'PHP 8.4', 'Supervisor'],
            'is_active' => true,
            'show_home' => true,
        ]);
        $svcRes->assertCreated();
        $this->assertDatabaseHas('services', ['slug' => 'cloud-migration-sprint', 'price_label' => 'From $950 · one-time']);

        // 4. Update Page section visibility via PUT
        $pageRes = $this->actingAs($admin)->putJson("/api/v1/admin/pages/{$page->id}", [
            'title' => 'Home',
            'status' => 'published',
            'content_json' => [
                'sections_visible' => [
                    'hero' => true,
                    'services' => true,
                    'projects' => true,
                    'github' => false,
                ],
            ],
        ]);
        $pageRes->assertOk();

        // 5. Create Category with hex swatch & bulk Tag
        $catRes = $this->actingAs($admin)->postJson('/api/v1/admin/categories', [
            'name' => 'DevOps & Cloud',
            'type' => 'post',
            'color' => '#ff2d20',
            'description' => 'Server and CI/CD deep dives.',
        ]);
        $catRes->assertCreated();
        $this->assertDatabaseHas('categories', ['slug' => 'devops-cloud', 'color' => '#ff2d20']);
    }
}
