<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PageVisit;
use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SiteEvent;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoAndAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_dynamic_sitemap_and_robots_render_cleanly(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $this->assertStringContainsString('xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee('<loc>', false);
        $sitemap->assertSee('/about</loc>', false);
        $sitemap->assertSee('/services</loc>', false);
        $sitemap->assertSee('/projects</loc>', false);
        $sitemap->assertSee('/blog</loc>', false);
        $sitemap->assertSee('/projects/multi-vendor-marketplace', false);
        $sitemap->assertSee('/blog/structuring-large-laravel-projects', false);
        $this->assertTrue(Cache::has('sitemap_xml_cache'));

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $this->assertStringContainsString('text/plain', (string) $robots->headers->get('Content-Type'));
        $robots->assertSee('Disallow: /admin', false);
        $robots->assertSee('Disallow: /login', false);
        $robots->assertSee('Disallow: /api', false);
        $robots->assertSee('Disallow: /storage/private', false);
        $robots->assertSee('Sitemap:', false);
        $robots->assertSee('/sitemap.xml', false);
    }

    public function test_json_ld_schemas_and_canonical_render_on_public_pages(): void
    {
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('"@type": "WebSite"', false)
            ->assertSee('"@type": "ProfessionalService"', false)
            ->assertSee('"@type": "Person"', false)
            ->assertSee('Shukrabad', false);

        $about = $this->get('/about');
        $about->assertOk()
            ->assertSee('"@type": "BreadcrumbList"', false);

        $post = Post::where('status', 'published')->firstOrFail();
        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('"@type": "BreadcrumbList"', false)
            ->assertSee('"@type": "BlogPosting"', false);

        $project = Project::where('status', 'published')->firstOrFail();
        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee('"@type": "BreadcrumbList"', false)
            ->assertSee('"@type": "SoftwareApplication"', false);
    }

    public function test_ga4_snippet_renders_only_for_guests_when_enabled(): void
    {
        Setting::updateOrCreate(['key' => 'seo_ga4'], ['value' => 'G-TEST12345', 'group' => 'seo', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'seo_ga4_enabled'], ['value' => '1', 'group' => 'seo', 'type' => 'boolean']);
        Cache::forget('site_settings_cache');
        Cache::forget('portfolio_home_cache');

        $this->get('/')->assertOk()->assertSee('googletagmanager.com/gtag/js?id=G-TEST12345', false);

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js?id=G-TEST12345', false);
    }

    public function test_visitor_tracking_middleware_and_event_endpoint(): void
    {
        // Guest browser visit should be recorded
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0',
            'Referer' => 'https://www.google.com/search?q=khayrul+laravel',
        ])->get('/')->assertOk();

        $this->assertSame(1, PageVisit::count());
        $visit = PageVisit::firstOrFail();
        $this->assertSame('Google Search', $visit->traffic_source);
        $this->assertSame('Desktop', $visit->device_type);

        // Bot visit should be ignored
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])
            ->get('/about')->assertOk();
        $this->assertSame(1, PageVisit::count());

        // Admin visit should be ignored
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $this->actingAs($admin)
            ->withHeaders(['User-Agent' => 'Mozilla/5.0 Chrome/120.0.0.0'])
            ->get('/services')->assertOk();
        $this->assertSame(1, PageVisit::count());

        // Event tracking API (guest)
        auth()->logout();
        $this->postJson('/api/v1/track-event', [
            'event' => 'hire_me_click',
            'path' => '/',
            'label' => 'Hire Me Header Button',
        ])->assertCreated()->assertJsonPath('tracked', true);

        $this->assertSame(1, SiteEvent::count());

        // Invalid event rejected
        $this->postJson('/api/v1/track-event', [
            'event' => 'invalid_event_name',
        ])->assertUnprocessable();

        // Admin dashboard & SEO manager render with live analytics + local business fields
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Visits')
            ->assertSee('Traffic sources')
            ->assertSee('Top pages');

        $this->actingAs($admin)
            ->get(route('admin.seo.index'))
            ->assertOk()
            ->assertSee('Local Business')
            ->assertSee('Shukrabad')
            ->assertSee('Enable Google Analytics 4 tracking');
    }
}
