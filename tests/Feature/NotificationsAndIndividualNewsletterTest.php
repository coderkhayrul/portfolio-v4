<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\NewsletterCampaignMail;
use App\Models\AdminNotification;
use App\Models\OutboundEmail;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\System\NotificationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationsAndIndividualNewsletterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_notifications_mark_all_read_persists_across_reload(): void
    {
        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('notif-test')->plainTextToken;

        AdminNotification::query()->delete();
        $service = app(NotificationService::class);
        $service->record('message', 'New message from Client', 'E-Commerce project', route('admin.messages.index'), 'fa-solid fa-envelope', 'lime');
        $service->record('hire', 'New Hire Inquiry', 'Laravel Retainer', route('admin.hire.index'), 'fa-solid fa-handshake', 'amber');

        $this->assertSame(2, AdminNotification::whereNull('read_at')->count());

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('has-dot', false)
            ->assertSee('New message from Client');

        $this->withToken($token)
            ->postJson('/api/v1/admin/notifications/mark-all-read')
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertSame(0, AdminNotification::whereNull('read_at')->count());

        // Reloading the dashboard no longer renders has-dot
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('icon-btn has-dot', false);
    }

    public function test_send_individual_and_broadcast_newsletter_with_unsubscribe_link(): void
    {
        Mail::fake();

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('news-test')->plainTextToken;
        $subscriber = Subscriber::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.subscribers.index'))
            ->assertOk()
            ->assertSee('Broadcast to All Active')
            ->assertSee('sendNewsletterModal', false);

        // Send to individual subscriber
        $this->withToken($token)
            ->postJson('/api/v1/admin/subscribers/send-newsletter', [
                'recipient_mode' => 'individual',
                'subscriber_id' => $subscriber->id,
                'subject' => 'Exclusive Laravel 13 Tips',
                'body' => 'Here are my favorite Laravel 13 architecture patterns for 2026.',
                'cta_text' => 'Read More',
                'cta_url' => 'https://khayrul.dev/blog',
            ])
            ->assertOk()
            ->assertJsonPath('data.sent', 1);

        $subscriber->refresh();
        $this->assertNotNull($subscriber->last_sent_at);
        $this->assertSame(1, $subscriber->emails_sent_count);
        $this->assertNotEmpty($subscriber->unsubscribe_token);
        $this->assertSame(1, OutboundEmail::count());

        Mail::assertSent(NewsletterCampaignMail::class, fn (NewsletterCampaignMail $m) => $m->hasTo($subscriber->email));

        // One-click unsubscribe link works
        $this->get(route('newsletter.unsubscribe', $subscriber->unsubscribe_token))
            ->assertOk()
            ->assertSee('You have been unsubscribed');

        $this->assertFalse($subscriber->fresh()->is_active);
        $this->assertSame('unsub', $subscriber->fresh()->status);
    }
}
