<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\CustomerEmailMail;
use App\Models\Message;
use App\Models\MessageReply;
use App\Models\OutboundEmail;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailAndReplySystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_env_example_contains_mail_configuration_template(): void
    {
        $content = file_get_contents(base_path('.env.example'));
        $this->assertIsString($content);
        $this->assertStringContainsString('MAIL_MAILER=smtp', $content);
        $this->assertStringContainsString('MAIL_HOST=smtp.gmail.com', $content);
        $this->assertStringContainsString('MAIL_PORT=587', $content);
        $this->assertStringContainsString('MAIL_ENCRYPTION=tls', $content);
        $this->assertStringContainsString('MAIL_FROM_ADDRESS="hello@khayrul.dev"', $content);
        $this->assertStringContainsString('MAIL_FROM_NAME="Khayrul Islam Shanto"', $content);
    }

    public function test_admin_can_save_encrypted_smtp_settings_and_send_test_email(): void
    {
        Mail::fake();

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('mail-test')->plainTextToken;

        $res = $this->withToken($token)->postJson('/api/v1/admin/settings/mail', [
            'mail_is_active' => true,
            'mail_driver' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'hello@khayrul.dev',
            'mail_password' => 'super-secret-app-password',
            'mail_from_address' => 'hello@khayrul.dev',
            'mail_from_name' => 'Khayrul Islam Shanto',
            'mail_reply_to' => 'hello@khayrul.dev',
        ]);

        $res->assertOk()
            ->assertJsonPath('data.has_password', true)
            ->assertJsonMissing(['mail_password' => 'super-secret-app-password']);

        $storedEncrypted = Setting::where('key', 'mail_password')->value('value');
        $this->assertNotSame('super-secret-app-password', $storedEncrypted);
        $this->assertSame('super-secret-app-password', Crypt::decryptString((string) $storedEncrypted));

        $this->withToken($token)
            ->postJson('/api/v1/admin/settings/mail/test', ['test_email' => 'verify@example.com'])
            ->assertOk()
            ->assertJsonPath('sent', true);

        Mail::assertSent(CustomerEmailMail::class, fn (CustomerEmailMail $m) => $m->hasTo('verify@example.com'));
    }

    public function test_admin_can_reply_to_message_and_send_direct_customer_email(): void
    {
        Mail::fake();

        $admin = User::where('email', 'hello@khayrul.dev')->firstOrFail();
        $token = $admin->createToken('reply-test')->plainTextToken;
        $message = Message::firstOrFail();

        $replyRes = $this->withToken($token)->postJson("/api/v1/admin/messages/{$message->id}/reply", [
            'subject' => 'Re: Your Laravel Inquiry',
            'body' => 'Thanks for reaching out! Happy to jump on a call tomorrow.',
        ]);

        $replyRes->assertOk()
            ->assertJsonPath('delivery_status', 'sent')
            ->assertJsonPath('data.status', 'replied');

        $this->assertSame(1, MessageReply::count());
        $this->assertNotNull($message->fresh()->replied_at);
        Mail::assertSent(CustomerEmailMail::class, fn (CustomerEmailMail $m) => $m->hasTo($message->email));

        // Direct customer email composer
        $directRes = $this->withToken($token)->postJson('/api/v1/admin/emails/send', [
            'recipient_name' => 'Valued Client',
            'recipient_email' => 'client@example.com',
            'subject' => 'Project Proposal Ready',
            'body' => 'Here is the link and timeline for your Laravel project.',
        ]);

        $directRes->assertCreated()
            ->assertJsonPath('data.delivery_status', 'sent');

        $this->assertSame(1, OutboundEmail::count());
        Mail::assertSent(CustomerEmailMail::class, fn (CustomerEmailMail $m) => $m->hasTo('client@example.com'));

        // Verify Admin views render cleanly
        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Mail / SMTP')
            ->assertSee('Enable Dynamic DB Mail Config');

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Compose Email')
            ->assertSee('Sent Log');
    }
}
