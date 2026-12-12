<?php

namespace Tests\Feature\Api;

use App\Events\ContactMessageReceived;
use App\Events\NewsletterSubscribed;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Message;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class V1ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_get_endpoints_return_seeded_resources_and_populate_cache(): void
    {
        Cache::forget('portfolio_home_cache');

        $this->getJson('/api/v1/portfolio')
            ->assertOk()
            ->assertJsonStructure([
                'settings',
                'pages',
                'services',
                'skills',
                'experiences',
                'flagship_project',
                'projects',
                'repositories',
                'products',
                'posts',
            ]);

        $this->assertTrue(Cache::has('portfolio_home_cache'));

        $this->getJson('/api/v1/services')->assertOk()->assertJsonCount(6, 'data');
        $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('data.0.slug', 'multi-vendor-marketplace');
        $this->getJson('/api/v1/projects/multi-vendor-marketplace')->assertOk()->assertJsonPath('data.is_flagship', true);
        $this->getJson('/api/v1/posts')->assertOk()->assertJsonPath('data.0.slug', 'structuring-large-laravel-projects');
        $this->getJson('/api/v1/posts/structuring-large-laravel-projects')->assertOk()->assertJsonPath('data.title', 'Structuring large Laravel projects with a service & repository layer');
        $this->getJson('/api/v1/products')->assertOk()->assertJsonCount(4, 'data');
        $this->getJson('/api/v1/repositories')->assertOk()->assertJsonCount(6, 'data');
    }

    public function test_contact_newsletter_and_comment_endpoints_enforce_honeypot_and_persist(): void
    {
        Event::fake([ContactMessageReceived::class, NewsletterSubscribed::class]);

        // Honeypot filled -> rejected
        $this->postJson('/api/v1/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam message',
            'website' => 'https://spam.example.com',
        ])->assertUnprocessable();

        $this->postJson('/api/v1/newsletter', [
            'email' => 'bot@example.com',
            'website' => 'https://spam.example.com',
        ])->assertUnprocessable();

        $this->postJson('/api/v1/blog/structuring-large-laravel-projects/comments', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'body' => 'Spam comment',
            'website' => 'spam',
        ])->assertUnprocessable();

        // Valid submissions
        $this->postJson('/api/v1/contact', [
            'name' => 'Client User',
            'email' => 'client@example.com',
            'phone' => '01835-061968',
            'service' => 'E-Commerce',
            'budget' => '$2k – $5k',
            'message' => 'Need a multi-vendor store.',
            'website' => '',
        ])->assertCreated();

        $this->postJson('/api/v1/newsletter', [
            'email' => 'reader@example.com',
            'website' => '',
        ])->assertCreated();

        $this->postJson('/api/v1/blog/structuring-large-laravel-projects/comments', [
            'name' => 'Reader',
            'email' => 'reader@example.com',
            'body' => 'Very clean architecture guide!',
            'website' => '',
        ])->assertCreated();

        $this->assertTrue(Message::where('email', 'client@example.com')->exists());
        $this->assertTrue(Subscriber::where('email', 'reader@example.com')->exists());
        $this->assertTrue(Comment::where('email', 'reader@example.com')->where('is_approved', false)->exists());

        Event::assertDispatched(ContactMessageReceived::class);
        Event::assertDispatched(NewsletterSubscribed::class);
    }

    public function test_admin_project_crud_invalidates_cache_and_logs_activity(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('test')->plainTextToken;

        $this->getJson('/api/v1/portfolio')->assertOk();
        $this->assertTrue(Cache::has('portfolio_home_cache'));

        $category = Category::where('type', 'project')->firstOrFail();
        $tag = Tag::firstOrFail();

        $createResponse = $this->withToken($token)->postJson('/api/v1/admin/projects', [
            'title' => 'New SaaS Billing Engine',
            'category_id' => $category->id,
            'tag_ids' => [$tag->id],
            'summary' => 'Automated subscription and invoice platform.',
            'status' => 'published',
            'year' => '2026',
            'is_featured' => true,
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.slug', 'new-saas-billing-engine');

        $this->assertFalse(Cache::has('portfolio_home_cache'));
        $this->assertTrue(ActivityLog::where('action', 'Added project')->where('subject', 'New SaaS Billing Engine')->exists());

        $projectId = $createResponse->json('data.id');

        $this->withToken($token)->putJson("/api/v1/admin/projects/{$projectId}", [
            'title' => 'Updated SaaS Billing Engine',
            'category_id' => $category->id,
            'summary' => 'Updated summary.',
            'status' => 'published',
        ])->assertOk()->assertJsonPath('data.title', 'Updated SaaS Billing Engine');

        $this->withToken($token)->deleteJson("/api/v1/admin/projects/{$projectId}")->assertOk();
    }

    public function test_media_upload_enforces_strict_mime_types_and_stores_hashed_files(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('media-test')->plainTextToken;

        // Disallowed MIME type
        $badFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
        $this->withToken($token)->postJson('/api/v1/admin/media', [
            'file' => $badFile,
        ])->assertUnprocessable();

        // Allowed PDF / image upload
        $goodFile = UploadedFile::fake()->create('khayrul-cv.pdf', 120, 'application/pdf');
        $uploadResponse = $this->withToken($token)->postJson('/api/v1/admin/media', [
            'file' => $goodFile,
            'alt_text' => 'Khayrul Islam Shanto CV',
            'directory' => 'cv',
        ]);

        $uploadResponse->assertCreated()
            ->assertJsonPath('data.file_name', 'khayrul-cv.pdf');

        $storedPath = $uploadResponse->json('data.file_path');
        $relativePath = substr($storedPath, strlen('storage/'));
        Storage::disk('public')->assertExists($relativePath);

        $mediaId = $uploadResponse->json('data.id');
        $this->withToken($token)->deleteJson("/api/v1/admin/media/{$mediaId}")->assertOk();
        Storage::disk('public')->assertMissing($relativePath);
    }

    public function test_admin_settings_and_dashboard_endpoints_work_with_cache_invalidation(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();

        $this->getJson('/api/v1/portfolio')->assertOk();
        $this->assertTrue(Cache::has('portfolio_home_cache'));
        $this->assertTrue(Cache::has('site_settings_cache'));

        $this->actingAs($admin)
            ->withHeaders(['Referer' => 'http://localhost:8000/admin'])
            ->putJson('/api/v1/admin/settings', [
                'settings' => [
                    'availability_text' => 'Open for Q1 2027 contracts',
                ],
            ])
            ->assertOk();

        $this->assertFalse(Cache::has('portfolio_home_cache'));
        $this->assertFalse(Cache::has('site_settings_cache'));

        $this->actingAs($admin)
            ->withHeaders(['Referer' => 'http://localhost:8000/admin'])
            ->getJson('/api/v1/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'kpis' => ['total_visits', 'unread_messages', 'published_posts', 'total_projects'],
                'counts',
                'checklist',
                'recent_messages',
                'recent_posts',
                'recent_activity',
            ]);
    }
}
