<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Events\HireInquiryReceived;
use App\Models\HireInquiry;
use App\Models\HirePackage;
use App\Models\User;
use App\Services\Hire\HireService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HireMeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_hire_me_page_renders_seeded_packages_faqs_and_schema(): void
    {
        $this->assertSame(3, HirePackage::count());

        $this->get(route('hire-me'))
            ->assertOk()
            ->assertSee('Custom Web / App Build')
            ->assertSee('Dedicated Laravel Team Lead')
            ->assertSee('Technical & Server Audit')
            ->assertSee('Available for Q1/Q2 Projects')
            ->assertSee('"@type": "ProfessionalService"', false)
            ->assertSee('"@type": "BreadcrumbList"', false);
    }

    public function test_public_hire_inquiry_submission_with_attachment_and_honeypot(): void
    {
        Storage::fake('local');
        Event::fake([HireInquiryReceived::class]);

        // Honeypot blocks spam
        $this->postJson('/api/v1/hire-me', [
            'website' => 'https://spam.example',
            'name' => 'Bot',
            'email' => 'bot@spam.example',
            'engagement_type' => 'Custom Web / App Build',
            'service_needed' => 'Web Development',
            'project_brief' => 'Spam submission attempt.',
        ])->assertUnprocessable();

        // Valid inquiry with PDF brief
        $res = $this->post('/api/v1/hire-me', [
            'name' => 'Rafiq Hasan',
            'email' => 'rafiq@startup.io',
            'phone' => '+8801711223344',
            'company_name' => 'Startup IO',
            'engagement_type' => 'Dedicated Laravel Team Lead',
            'service_needed' => 'E-Commerce Solutions',
            'budget_range' => '$3k – $7k',
            'timeline' => '1–2 Months',
            'project_brief' => 'Looking for a Laravel team lead to architect our multi-tenant SaaS store.',
            'attachment' => UploadedFile::fake()->create('project-brief.pdf', 120, 'application/pdf'),
        ], ['Accept' => 'application/json']);

        $res->assertCreated()
            ->assertJsonPath('data.status', 'new')
            ->assertJsonPath('data.has_attachment', true);

        $inquiry = HireInquiry::firstOrFail();
        Storage::disk('local')->assertExists($inquiry->attachment_path);
        Event::assertDispatched(HireInquiryReceived::class);
    }

    public function test_admin_can_manage_hire_packages_inquiries_and_settings(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('hire-admin-test')->plainTextToken;

        $this->actingAs($admin)
            ->get(route('admin.hire.index'))
            ->assertOk()
            ->assertSee('Inquiries Pipeline')
            ->assertSee('Engagement Packages')
            ->assertSee('Page Settings & FAQs');

        // Create package
        $pkgRes = $this->withToken($token)->postJson('/api/v1/admin/hire/packages', [
            'title' => 'MVP Sprint',
            'subtitle' => 'Two-week rapid prototype build.',
            'price_label' => '$1,200',
            'billing_cycle' => 'fixed',
            'features_json' => ['Auth & Dashboard', 'Deployed MVP'],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 4,
        ])->assertCreated();

        $this->assertFalse(Cache::has(HireService::CACHE_KEY));
        $pkgId = $pkgRes->json('data.id');

        // Delete package
        $this->withToken($token)
            ->deleteJson("/api/v1/admin/hire/packages/{$pkgId}")
            ->assertOk();

        // Update Hire Me settings
        $this->withToken($token)->putJson('/api/v1/admin/hire/settings', [
            'hire_is_available' => false,
            'hire_status_text' => 'Booked until June — accepting waitlist briefs',
            'hire_response_time' => '< 48 Hours',
            'hire_faqs_json' => [
                ['question' => 'Can I join the waitlist?', 'answer' => 'Yes, send your brief below.'],
            ],
        ])->assertOk();

        $this->get(route('hire-me'))
            ->assertOk()
            ->assertSee('Booked until June')
            ->assertSee('Can I join the waitlist?');
    }
}
