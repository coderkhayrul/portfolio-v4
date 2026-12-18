<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Mail\CustomerEmailMail;
use App\Models\HireInquiry;
use App\Models\Message;
use App\Models\OutboundEmail;
use App\Models\Subscriber;
use App\Services\System\ActivityLogService;
use App\Services\System\DynamicMailConfigService;
use App\Services\System\MediaService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MailDispatchService
{
    public function __construct(
        private readonly DynamicMailConfigService $mailConfig,
        private readonly MediaService $media,
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * Send a brand-new direct email to any customer and record delivery status in outbound_emails.
     *
     * @param  array<string, mixed>  $data
     */
    public function sendDirectEmail(array $data, ?int $userId = null, ?UploadedFile $attachment = null): OutboundEmail
    {
        $attachmentPath = null;
        if ($attachment instanceof UploadedFile) {
            $uploaded = $this->media->upload($attachment, 'Email attachment: '.$data['subject'], 'attachments', 'Documents');
            $attachmentPath = $uploaded->file_path;
        }

        $record = DB::transaction(function () use ($data, $userId, $attachmentPath): OutboundEmail {
            return OutboundEmail::create([
                'user_id' => $userId,
                'recipient_name' => $data['recipient_name'] ?? null,
                'recipient_email' => (string) $data['recipient_email'],
                'subject' => (string) $data['subject'],
                'body' => (string) $data['body'],
                'attachment_path' => $attachmentPath,
                'delivery_status' => 'sent',
                'sent_at' => now(),
            ]);
        });

        try {
            $this->mailConfig->apply();

            Mail::to($record->recipient_email, $record->recipient_name ?: null)->send(
                new CustomerEmailMail(
                    emailSubject: $record->subject,
                    bodyText: $record->body,
                    recipientName: $record->recipient_name,
                    quotedOriginal: null,
                    attachmentPath: $attachmentPath,
                    replyToEmail: $this->mailConfig->replyToAddress(),
                )
            );

            $record->update([
                'delivery_status' => 'sent',
                'error_message' => null,
                'sent_at' => now(),
            ]);

            $this->activityLogs->record(
                'Sent email',
                $record->recipient_email.' — '.$record->subject,
                'fa-solid fa-paper-plane',
                'lime'
            );
        } catch (\Throwable $e) {
            $record->update([
                'delivery_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $this->activityLogs->record(
                'Email failed',
                $record->recipient_email.' (SMTP error)',
                'fa-solid fa-circle-exclamation',
                'rose'
            );
        }

        return $record->refresh();
    }

    /**
     * Send a diagnostic test email to verify current SMTP settings.
     *
     * @return array{sent: bool, message: string, error: ?string}
     */
    public function sendTestEmail(string $toEmail): array
    {
        try {
            $this->mailConfig->apply(true);

            Mail::to($toEmail)->send(
                new CustomerEmailMail(
                    emailSubject: 'SMTP Test — khayrul.dev Mail System',
                    bodyText: "Your dynamic SMTP configuration on khayrul.dev is working properly!\n\nDriver: ".config('mail.default')."\nHost: ".config('mail.mailers.smtp.host')."\nSent at: ".now()->toDateTimeString(),
                    recipientName: 'Admin',
                    replyToEmail: $this->mailConfig->replyToAddress(),
                )
            );

            return [
                'sent' => true,
                'message' => "Test email sent successfully to {$toEmail}.",
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'sent' => false,
                'message' => 'SMTP test failed: '.$e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    public function recentOutbound(int $limit = 20): Collection
    {
        return OutboundEmail::query()->latest()->limit($limit)->get();
    }

    /**
     * Unique quick-pick recipients from contacts, hire inquiries, and subscribers.
     *
     * @return array<int, array{name: string, email: string, source: string}>
     */
    public function quickContacts(): array
    {
        $list = collect();

        Message::query()->select(['name', 'email'])->latest()->limit(30)->get()
            ->each(fn (Message $m) => $list->push(['name' => $m->name, 'email' => $m->email, 'source' => 'Contact']));

        HireInquiry::query()->select(['name', 'email'])->latest()->limit(30)->get()
            ->each(fn (HireInquiry $h) => $list->push(['name' => $h->name, 'email' => $h->email, 'source' => 'Hire Me']));

        Subscriber::query()->where('is_active', true)->select(['name', 'email'])->latest()->limit(30)->get()
            ->each(fn (Subscriber $s) => $list->push(['name' => $s->name ?: $s->email, 'email' => $s->email, 'source' => 'Subscriber']));

        return $list->unique('email')->values()->all();
    }
}
