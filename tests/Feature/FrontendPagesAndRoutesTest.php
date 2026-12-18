<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FrontendPagesAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_frontend_pages_render_dynamic_data_without_inline_scripts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $project = Project::query()->where('status', 'published')->firstOrFail();
        $post = Post::query()->where('status', 'published')->firstOrFail();

        $paths = [
            '/',
            '/about',
            '/services',
            '/projects',
            '/projects/'.$project->slug,
            '/blog',
            '/blog/'.$post->slug,
            '/shop',
        ];

        $expectedScripts = [
            'assets/frontend/js/modules/api-client.js',
            'assets/frontend/js/script.js',
            'assets/frontend/js/modules/contact.js',
            'assets/frontend/js/modules/newsletter.js',
            'assets/frontend/js/modules/comments.js',
            'assets/frontend/js/modules/projects-filter.js',
            'assets/frontend/js/modules/github-repos.js',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);
            $response->assertOk();

            $html = $response->getContent();
            $this->assertStringContainsString('data-theme="dark"', $html);
            $this->assertStringContainsString('name="csrf-token"', $html);
            $this->assertStringContainsString('property="og:title"', $html);
            $this->assertStringContainsString('property="og:description"', $html);
            $this->assertStringContainsString('property="og:url"', $html);
            $this->assertStringContainsString('assets/frontend/css/style.css', $html);

            foreach ($expectedScripts as $scriptPath) {
                $this->assertStringContainsString($scriptPath, $html);
            }

            $this->assertStringNotContainsString('admin.css', $html);
            $this->assertStringNotContainsString('admin.js', $html);
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)(?![^>]*\btype=["\']application\/ld\+json["\'])[^>]*>/i', $html);
        }

        // Verify authentic seeded profile & portfolio values on home page
        $homeHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Khayrul Islam Shanto', $homeHtml);
        $this->assertStringContainsString('01835-061968', $homeHtml);
        $this->assertStringContainsString('Araihazar, Dhaka, Bangladesh', $homeHtml);
        $this->assertStringContainsString($project->title, $homeHtml);
    }

    public function test_blog_details_sanitizes_unsafe_html_and_shows_only_approved_comments(): void
    {
        $this->seed(DatabaseSeeder::class);

        $post = Post::query()->where('status', 'published')->firstOrFail();
        $post->update([
            'content' => '<h2>Safe Heading</h2><p onclick="alert(1)">Hello</p><script>window.hacked=1;</script>',
        ]);
        Cache::flush();

        Comment::create([
            'post_id' => $post->id,
            'name' => 'Approved Reader',
            'email' => 'approved@example.com',
            'body' => 'Great deep dive!',
            'is_approved' => true,
        ]);

        Comment::create([
            'post_id' => $post->id,
            'name' => 'Pending Reader',
            'email' => 'pending@example.com',
            'body' => 'Should remain hidden until approved.',
            'is_approved' => false,
        ]);

        $response = $this->get('/blog/'.$post->slug);
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('<h2>Safe Heading</h2>', $html);
        $this->assertStringNotContainsString('<script>window.hacked=1;</script>', $html);
        $this->assertStringNotContainsString('onclick=', $html);
        $this->assertStringContainsString('Approved Reader', $html);
        $this->assertStringContainsString('Great deep dive!', $html);
        $this->assertStringNotContainsString('Pending Reader', $html);
        $this->assertStringNotContainsString('Should remain hidden until approved.', $html);
    }

    public function test_resume_download_returns_404_when_unset_and_downloads_pdf_from_settings(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        Setting::query()->where('key', 'cv_path')->update(['value' => '']);
        Cache::flush();

        $this->get('/resume/download')->assertNotFound();

        Storage::disk('public')->put('resumes/khayrul-cv.pdf', '%PDF-1.4 fake pdf content');
        Setting::query()->where('key', 'cv_path')->update(['value' => 'storage/resumes/khayrul-cv.pdf']);
        Cache::flush();

        $download = $this->get('/resume/download');
        $download->assertOk();
        $this->assertStringContainsString('.pdf', (string) $download->headers->get('content-disposition'));
    }

    public function test_home_and_portfolio_api_work_on_database_cache_with_serializable_classes_disabled(): void
    {
        $this->seed(DatabaseSeeder::class);

        config(['cache.default' => 'database']);
        Cache::forgetDriver('database');
        Cache::flush();

        // First request populates database cache; second request reads from serialized cache
        $this->get('/')->assertOk()->assertSee('Khayrul Islam Shanto');
        $this->get('/')->assertOk()->assertSee('Khayrul Islam Shanto');

        $this->getJson('/api/v1/portfolio')->assertOk();
        $this->getJson('/api/v1/portfolio')->assertOk();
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

    public function test_step7_dynamic_home_sections_layout_and_public_forms(): void
    {
        $this->seed(DatabaseSeeder::class);

        $homeHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('oc-head', $homeHtml);
        $this->assertStringContainsString('id="newsletterForm"', $homeHtml);
        $this->assertStringContainsString('/api/v1/newsletter', $homeHtml);
        $this->assertStringContainsString('id="contactForm"', $homeHtml);
        $this->assertStringContainsString('/api/v1/contact', $homeHtml);
        $this->assertStringContainsString('id="repoGrid"', $homeHtml);
        $this->assertStringContainsString('marquee-track', $homeHtml);

        // Verify dynamic Skill update reflects in Home toolkit & marquee
        Skill::create([
            'name' => 'RustLang',
            'group' => 'backend',
            'icon_class' => 'fa-solid fa-code',
            'icon_color' => '#dea584',
            'proficiency' => 99,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
        Cache::forget('portfolio_home_cache');

        $updatedHome = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('RustLang', $updatedHome);

        // Verify section visibility toggle on Home Page hides GitHub section cleanly
        $homePage = Page::where('slug', 'home')->firstOrFail();
        $homePage->update([
            'sections_config' => array_merge($homePage->sections_config ?? [], [
                'show_github' => false,
            ]),
            'content_json' => array_merge($homePage->content_json ?? [], [
                'sections_visible' => ['github' => false],
            ]),
        ]);
        Cache::forget('portfolio_home_cache');

        $hiddenGithubHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('id="repoGrid"', $hiddenGithubHtml);

        // Verify Home Contact Form & Footer Newsletter endpoints
        $this->postJson('/api/v1/contact', [
            'name' => 'Karim Uddin',
            'email' => 'karim@example.com',
            'phone' => '+8801711000000',
            'service' => 'Web Development',
            'budget' => '$2k – $5k',
            'message' => 'Need a modular Laravel SaaS dashboard built cleanly.',
            'website' => '',
        ])->assertCreated();
        $this->assertDatabaseHas('messages', ['email' => 'karim@example.com']);

        $this->postJson('/api/v1/newsletter', [
            'email' => 'reader.step7@example.com',
            'website' => '',
        ])->assertCreated();
        $this->assertDatabaseHas('subscribers', ['email' => 'reader.step7@example.com']);
    }
}
