<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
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
            $this->assertStringContainsString('assets/admin/js/modules/content-editors.js', $html);
            $this->assertStringContainsString('assets/admin/js/modules/engagement.js', $html);
            $this->assertStringContainsString('assets/admin/js/modules/media.js', $html);
            $this->assertStringContainsString('assets/admin/js/modules/seo-settings.js', $html);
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
        $this->assertStringContainsString('id="headerMenuSortable"', $pageIdxHtml);
        $this->assertStringContainsString('id="pagesListTable"', $pageIdxHtml);
        $this->assertStringContainsString('id="createCustomPageModal"', $pageIdxHtml);

        $pageEditHtml = $this->actingAs($admin)->get("/admin/pages/{$page->id}/edit")->assertOk()->getContent();
        $this->assertStringContainsString('id="pageEditorForm"', $pageEditHtml);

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

    public function test_step5_blog_career_repos_and_products_work_end_to_end(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $post = Post::firstOrFail();

        // 1. Inspect rendered Step 5 views & components
        $postsIdxHtml = $this->actingAs($admin)->get('/admin/posts')->assertOk()->getContent();
        $this->assertStringContainsString('id="postTabs"', $postsIdxHtml);
        $this->assertStringContainsString('id="listBulk"', $postsIdxHtml);

        $postCreateHtml = $this->actingAs($admin)->get('/admin/posts/create')->assertOk()->getContent();
        $this->assertStringContainsString('md-editor', $postCreateHtml);
        $this->assertStringContainsString('id="cPublishAt"', $postCreateHtml);
        $this->assertStringContainsString('data-name="tag_names"', $postCreateHtml);

        $postEditHtml = $this->actingAs($admin)->get("/admin/posts/{$post->id}/edit")->assertOk()->getContent();
        $this->assertStringContainsString('id="coverDrop"', $postEditHtml);

        $expHtml = $this->actingAs($admin)->get('/admin/experiences')->assertOk()->getContent();
        $this->assertStringContainsString('id="jobList"', $expHtml);
        $this->assertStringContainsString('id="experienceModal"', $expHtml);
        $this->assertStringContainsString('id="expHighlightsText"', $expHtml);

        $skillsHtml = $this->actingAs($admin)->get('/admin/skills')->assertOk()->getContent();
        $this->assertStringContainsString('id="skillGroups"', $skillsHtml);
        $this->assertStringContainsString('id="skProfRange"', $skillsHtml);
        $this->assertStringContainsString('id="skColorPicker"', $skillsHtml);
        $this->assertStringContainsString('id="skPreview"', $skillsHtml);

        $reposHtml = $this->actingAs($admin)->get('/admin/repositories')->assertOk()->getContent();
        $this->assertStringContainsString('id="ghForm"', $reposHtml);
        $this->assertStringContainsString('id="ghDisplay"', $reposHtml);
        $this->assertStringContainsString('id="repoList"', $reposHtml);
        $this->assertStringContainsString('id="repoModal"', $reposHtml);

        $productsHtml = $this->actingAs($admin)->get('/admin/products')->assertOk()->getContent();
        $this->assertStringContainsString('id="shopToggle"', $productsHtml);
        $this->assertStringContainsString('id="itemGrid"', $productsHtml);
        $this->assertStringContainsString('id="payForm"', $productsHtml);
        $this->assertStringContainsString('id="productModal"', $productsHtml);

        // 2. Blog post create (with multipart cover, scheduled date & tag_names) + bulk publish
        $postCover = UploadedFile::fake()->image('post-cover.png', 1200, 675);
        $postRes = $this->actingAs($admin)->post('/api/v1/admin/posts', [
            'title' => 'Scaling Laravel Queues Safely',
            'excerpt' => 'Zero-downtime queue horizon & supervisor tips.',
            'content' => "## Queues\nUse Horizon and idempotent jobs.",
            'read_time' => 6,
            'status' => 'scheduled',
            'published_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'tag_names' => ['Queues', 'Horizon'],
            'cover' => $postCover,
            'is_featured' => '1',
            'comments_enabled' => '1',
        ], ['Accept' => 'application/json']);
        $postRes->assertCreated();
        $createdPostId = (int) $postRes->json('data.id');
        $this->assertDatabaseHas('posts', ['id' => $createdPostId, 'status' => 'scheduled']);

        $this->actingAs($admin)->postJson('/api/v1/admin/posts/bulk', [
            'ids' => [$createdPostId],
            'action' => 'published',
        ])->assertOk();
        $this->assertDatabaseHas('posts', ['id' => $createdPostId, 'status' => 'published']);

        // 3. Experience creation with highlights & tech tags
        $expRes = $this->actingAs($admin)->postJson('/api/v1/admin/experiences', [
            'role' => 'Principal Systems Architect',
            'company' => 'CloudScale Studio',
            'employment_type' => 'Contract',
            'start_date' => '2025-01',
            'location' => 'Remote',
            'description' => 'Led multi-region SaaS migrations.',
            'highlights_json' => ['Cut p95 API latency by 48%', 'Designed zero-downtime DB cutover'],
            'tags_json' => ['Laravel', 'Redis', 'Docker'],
            'is_current' => true,
            'sort_order' => 0,
        ]);
        $expRes->assertCreated();
        $this->assertDatabaseHas('experiences', ['company' => 'CloudScale Studio', 'employment_type' => 'Contract']);

        // 4. Skill creation with color, icon & primary flag
        $skillRes = $this->actingAs($admin)->postJson('/api/v1/admin/skills', [
            'name' => 'Docker Compose',
            'group' => 'server',
            'icon_class' => 'fa-brands fa-docker',
            'icon_color' => '#0db7ed',
            'proficiency' => 88,
            'is_primary' => true,
            'sort_order' => 99,
        ]);
        $skillRes->assertCreated();
        $this->assertDatabaseHas('skills', ['name' => 'Docker Compose', 'icon_color' => '#0db7ed', 'is_primary' => 1]);

        // 5. GitHub API sync endpoint (mocked external response)
        Http::fake([
            'https://api.github.com/users/*/repos*' => Http::response([
                [
                    'name' => 'laravel-saas-boilerplate',
                    'description' => 'Clean multi-tenant SaaS starter.',
                    'language' => 'PHP',
                    'stargazers_count' => 142,
                    'forks_count' => 27,
                    'html_url' => 'https://github.com/coderkhayrul/laravel-saas-boilerplate',
                    'pushed_at' => now()->subDay()->toIso8601String(),
                    'fork' => false,
                ],
            ], 200),
        ]);

        $syncRes = $this->actingAs($admin)->postJson('/api/v1/admin/repositories/sync', [
            'username' => 'coderkhayrul',
        ]);
        $syncRes->assertOk();
        $this->assertDatabaseHas('github_repos', ['name' => 'laravel-saas-boilerplate', 'stars' => 142]);

        // 6. Digital Product multipart upload (thumbnail + zip archive)
        $prodThumb = UploadedFile::fake()->image('kit-thumb.png', 800, 600);
        $prodZip = UploadedFile::fake()->create('laravel-kit.zip', 120, 'application/zip');
        $prodRes = $this->actingAs($admin)->post('/api/v1/admin/products', [
            'title' => 'SaaS Billing Starter Kit',
            'type' => 'Starter kit',
            'short_desc' => 'Complete Cashier + Stripe billing module for Laravel 13.',
            'price' => '79',
            'old_price' => '119',
            'version' => '1.1.0',
            'badge_text' => 'NEW RELEASE',
            'demo_url' => 'https://demo.khayrul.dev/saas-billing',
            'status' => 'published',
            'tags_json' => ['Laravel 13', 'Stripe', 'Cashier'],
            'thumbnail_file' => $prodThumb,
            'product_file' => $prodZip,
            'sort_order' => 1,
        ], ['Accept' => 'application/json']);
        $prodRes->assertCreated();
        $this->assertDatabaseHas('digital_products', ['slug' => 'saas-billing-starter-kit', 'badge_text' => 'NEW RELEASE']);
    }

    public function test_step6_engagement_media_seo_and_settings_work_end_to_end(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $message = Message::firstOrFail();
        $comment = Comment::firstOrFail();
        $page = Page::where('slug', 'home')->firstOrFail();
        $post = Post::firstOrFail();
        $project = Project::firstOrFail();

        // 1. Inspect rendered Step 6 Blade views
        $msgHtml = $this->actingAs($admin)->get('/admin/messages')->assertOk()->getContent();
        $this->assertStringContainsString('id="mailApp"', $msgHtml);
        $this->assertStringContainsString('id="mailRead"', $msgHtml);
        $this->assertStringContainsString('id="replyForm"', $msgHtml);

        $cmHtml = $this->actingAs($admin)->get('/admin/comments')->assertOk()->getContent();
        $this->assertStringContainsString('id="cmTabs"', $cmHtml);
        $this->assertStringContainsString('id="cmList"', $cmHtml);
        $this->assertStringContainsString('id="cmReplyModal"', $cmHtml);

        $subHtml = $this->actingAs($admin)->get('/admin/subscribers')->assertOk()->getContent();
        $this->assertStringContainsString('id="subTable"', $subHtml);
        $this->assertStringContainsString('id="importModal"', $subHtml);
        $this->assertStringContainsString('id="newsModal"', $subHtml);

        $medHtml = $this->actingAs($admin)->get('/admin/media')->assertOk()->getContent();
        $this->assertStringContainsString('id="dropzone"', $medHtml);
        $this->assertStringContainsString('id="mediaGrid"', $medHtml);
        $this->assertStringContainsString('id="mediaPanel"', $medHtml);

        $seoHtml = $this->actingAs($admin)->get('/admin/seo')->assertOk()->getContent();
        $this->assertStringContainsString('id="scoreRing"', $seoHtml);
        $this->assertStringContainsString('id="seoTable"', $seoHtml);
        $this->assertStringContainsString('id="globalSeoForm"', $seoHtml);
        $this->assertStringContainsString('id="redirectForm"', $seoHtml);
        $this->assertStringContainsString('id="seoEditor"', $seoHtml);

        $setHtml = $this->actingAs($admin)->get('/admin/settings')->assertOk()->getContent();
        $this->assertStringContainsString('id="settingsTabs"', $setHtml);
        $this->assertStringContainsString('id="settingsForm"', $setHtml);
        $this->assertStringContainsString('id="accentPicker"', $setHtml);

        // 2. Messages API: update status/star/folder + reply + mark all read
        $this->actingAs($admin)->putJson("/api/v1/admin/messages/{$message->id}", [
            'is_read' => true,
            'is_starred' => true,
            'folder' => 'archived',
            'lead_status' => 'Won',
        ])->assertOk();
        $this->assertDatabaseHas('messages', ['id' => $message->id, 'folder' => 'archived', 'lead_status' => 'Won']);

        $this->actingAs($admin)->postJson("/api/v1/admin/messages/{$message->id}/reply", [
            'body' => 'Thanks! Here is the timeline proposal.',
        ])->assertOk();
        $this->actingAs($admin)->postJson('/api/v1/admin/messages/mark-all-read')->assertOk();

        // 3. Comments API: update status + reply
        $this->actingAs($admin)->putJson("/api/v1/admin/comments/{$comment->id}", [
            'status' => 'approved',
        ])->assertOk();
        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'status' => 'approved', 'is_approved' => 1]);

        $this->actingAs($admin)->postJson("/api/v1/admin/comments/{$comment->id}/reply", [
            'body' => 'Thanks for reading!',
        ])->assertCreated();

        // 4. Subscribers API: store, update status (unsubscribe), import CSV, campaign
        $subRes = $this->actingAs($admin)->postJson('/api/v1/admin/subscribers', [
            'email' => 'new.dev@khayrul.dev',
            'name' => 'New Dev',
        ])->assertCreated();
        $subId = (int) $subRes->json('data.id');
        $this->actingAs($admin)->putJson("/api/v1/admin/subscribers/{$subId}", ['status' => 'unsub'])->assertOk();
        $this->assertDatabaseHas('subscribers', ['id' => $subId, 'status' => 'unsub', 'is_active' => 0]);

        $csv = UploadedFile::fake()->createWithContent('subs.csv', "email,name\nalice@example.com,Alice\n");
        $this->actingAs($admin)->post('/api/v1/admin/subscribers/import', ['file' => $csv], ['Accept' => 'application/json'])->assertOk();
        $this->assertDatabaseHas('subscribers', ['email' => 'alice@example.com']);

        $this->actingAs($admin)->postJson('/api/v1/admin/subscribers/campaign', [
            'subject' => 'Monthly Engineering Notes',
            'body' => 'Here is what shipped this month.',
        ])->assertCreated();

        // 5. Media API: upload, update alt_text/folder, delete
        $img = UploadedFile::fake()->image('gallery-shot.png', 1000, 600);
        $mediaRes = $this->actingAs($admin)->post('/api/v1/admin/media', [
            'file' => $img,
            'folder' => 'Projects',
        ], ['Accept' => 'application/json'])->assertCreated();
        $mediaId = (int) $mediaRes->json('data.id');
        $this->actingAs($admin)->putJson("/api/v1/admin/media/{$mediaId}", [
            'alt_text' => 'Portfolio gallery shot',
            'folder' => 'Blog',
        ])->assertOk();
        $this->assertDatabaseHas('media', ['id' => $mediaId, 'alt_text' => 'Portfolio gallery shot', 'folder' => 'Blog']);
        $this->actingAs($admin)->deleteJson("/api/v1/admin/media/{$mediaId}")->assertOk();

        // 6. SEO API + Redirects
        $this->actingAs($admin)->putJson('/api/v1/admin/seo', [
            'seo_default_title' => 'khayrul.dev — Web Engineer',
            'pages' => [['slug' => $page->slug, 'meta_title' => 'Home — khayrul.dev', 'allow_indexing' => true]],
            'posts' => [['slug' => $post->slug, 'meta_title' => 'Post SEO Title']],
            'projects' => [['slug' => $project->slug, 'meta_title' => 'Project SEO Title']],
        ])->assertOk();
        $this->assertDatabaseHas('posts', ['slug' => $post->slug, 'meta_title' => 'Post SEO Title']);

        $this->actingAs($admin)->postJson('/api/v1/admin/redirects', [
            'from_path' => '/legacy-blog',
            'to_path' => '/blog',
            'status_code' => 301,
        ])->assertCreated();
        $this->assertDatabaseHas('redirects', ['from_path' => '/legacy-blog', 'status_code' => 301]);

        // 7. Settings API: multipart files (logo, cv_file PDF, og_image) + values + cache clear
        $logo = UploadedFile::fake()->image('logo.png', 200, 200);
        $cvPdf = UploadedFile::fake()->create('khayrul-cv.pdf', 150, 'application/pdf');
        $this->actingAs($admin)->put('/api/v1/admin/settings', [
            'settings' => [
                'site_name' => 'khayrul.dev',
                'accent_color' => '#c6f432',
            ],
            'logo' => $logo,
            'cv_file' => $cvPdf,
        ], ['Accept' => 'application/json'])->assertOk();
        $this->assertDatabaseHas('settings', ['key' => 'accent_color', 'value' => '#c6f432']);
        $this->assertDatabaseHas('media', ['file_name' => 'khayrul-cv.pdf']);

        $this->actingAs($admin)->postJson('/api/v1/admin/settings/clear-cache')->assertOk();
    }
}
