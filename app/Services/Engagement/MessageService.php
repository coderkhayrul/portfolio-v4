<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Events\ContactMessageReceived;
use App\Mail\CustomerEmailMail;
use App\Models\Message;
use App\Models\MessageReply;
use App\Services\System\ActivityLogService;
use App\Services\System\DynamicMailConfigService;
use App\Services\System\MediaService;
use App\Services\System\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MessageService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
        private readonly DynamicMailConfigService $mailConfig,
        private readonly ?NotificationService $notifications = null,
    ) {}

    /**
     * @param  array{folder?: ?string, label?: ?string, search?: ?string}  $filters
     */
    public function paginate(?bool $unreadOnly = null, int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $folder = $filters['folder'] ?? null;

        return Message::query()
            ->with('replies')
            ->when($unreadOnly === true, fn ($query) => $query->where('is_read', false))
            ->when($unreadOnly === false, fn ($query) => $query->where('is_read', true))
            ->when($folder === 'starred', fn ($query) => $query->where('is_starred', true)->where('folder', '!=', 'trash'))
            ->when($folder === 'unread', fn ($query) => $query->where('is_read', false)->where('folder', '!=', 'trash'))
            ->when(in_array($folder, ['inbox', 'archived', 'spam', 'trash'], true), fn ($query) => $query->where('folder', $folder))
            ->when(! empty($filters['label']), fn ($query) => $query->where('label', (string) $filters['label']))
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('subject', 'like', $term)
                    ->orWhere('message', 'like', $term));
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Submit an inquiry from the home contact form, /contact page, or /hire project brief form.
     *
     * @param  array<string, mixed>  $data
     */
    public function submit(
        array $data,
        ?string $ipAddress = null,
        ?string $userAgent = null,
        ?UploadedFile $attachment = null,
    ): Message {
        $message = DB::transaction(function () use ($data, $ipAddress, $userAgent, $attachment): Message {
            $attachmentPath = null;
            if ($attachment !== null) {
                $uploaded = $this->media->upload($attachment, 'Attachment from '.$data['name'], 'attachments', 'Documents');
                $attachmentPath = $uploaded->file_path;
            }

            $service = $data['service'] ?? null;
            if ($service === null && ! empty($data['services']) && is_array($data['services'])) {
                $service = implode(', ', $data['services']);
            }

            $body = (string) ($data['message'] ?? $data['description'] ?? '');
            $subject = $data['subject'] ?? $data['project_name'] ?? ($service ? $service.' inquiry' : null);
            $source = (string) ($data['source'] ?? (! empty($data['engagement']) ? 'hire' : 'contact'));

            $hireMeta = Arr::only($data, [
                'engagement',
                'services',
                'project_name',
                'project_type',
                'have',
                'reference',
                'timeline',
                'start_date',
                'company',
                'country',
                'referral_source',
                'contact_pref',
                'consent',
            ]);

            $created = Message::create([
                'source' => $source,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'service' => $service,
                'subject' => $subject,
                'label' => $data['label'] ?? ($source === 'hire' ? 'Hiring' : $service),
                'budget' => $data['budget'] ?? null,
                'message' => $body,
                'attachment_path' => $attachmentPath,
                'meta_json' => $hireMeta !== [] ? $hireMeta : null,
                'is_read' => false,
                'folder' => 'inbox',
                'is_starred' => false,
                'lead_status' => 'New',
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'source_page' => $data['source_page'] ?? ($source === 'hire' ? '/hire' : '/#contact'),
            ]);

            $this->activityLogs->record('New message', $created->name.' ('.($created->subject ?? $created->service ?? 'General').')', 'fa-solid fa-envelope', 'sky');
            $this->notifications?->record(
                type: 'message',
                title: 'New message from '.$created->name,
                subtitle: (string) ($created->subject ?? $created->service ?? 'Contact inquiry'),
                url: route('admin.messages.index'),
                iconClass: 'fa-solid fa-envelope',
                tone: 'lime',
            );

            return $created;
        });

        event(new ContactMessageReceived($message));

        return $message;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Message $message, array $data): Message
    {
        return DB::transaction(function () use ($message, $data): Message {
            $message->update($data);

            return $message->refresh();
        });
    }

    public function reply(Message $message, string $body, ?UploadedFile $attachment = null, ?string $subject = null, ?int $userId = null): Message
    {
        return $this->replyToCustomer($message, $subject, $body, $userId, $attachment);
    }

    /**
     * Save a reply in message_replies, update message status, and dispatch branded HTML email.
     */
    public function replyToCustomer(
        Message $message,
        ?string $subject,
        string $body,
        ?int $userId = null,
        ?UploadedFile $attachment = null,
    ): Message {
        $resolvedSubject = trim((string) $subject) !== ''
            ? trim((string) $subject)
            : 'Re: '.($message->subject ?: ($message->service ? $message->service.' inquiry' : 'Your inquiry'));

        $attachmentPath = null;
        if ($attachment !== null) {
            $uploaded = $this->media->upload($attachment, 'Reply attachment to '.$message->name, 'attachments', 'Documents');
            $attachmentPath = $uploaded->file_path;
        }

        $reply = DB::transaction(function () use ($message, $resolvedSubject, $body, $userId, $attachmentPath): MessageReply {
            $created = $message->replies()->create([
                'user_id' => $userId,
                'subject' => $resolvedSubject,
                'body' => $body,
                'attachment_path' => $attachmentPath,
                'delivery_status' => 'queued',
            ]);

            $replies = is_array($message->replies_json) ? $message->replies_json : [];
            $replies[] = [
                'subject' => $resolvedSubject,
                'body' => $body,
                'attachment_path' => $attachmentPath,
                'sent_at' => now()->toIso8601String(),
                'delivery_status' => 'queued',
            ];

            $message->update([
                'replies_json' => $replies,
                'is_read' => true,
                'status' => 'replied',
                'replied_at' => now(),
            ]);

            return $created;
        });

        try {
            $this->mailConfig->apply();

            Mail::to($message->email, $message->name)->send(
                new CustomerEmailMail(
                    emailSubject: $resolvedSubject,
                    bodyText: $body,
                    recipientName: $message->name,
                    quotedOriginal: $message->message,
                    attachmentPath: $attachmentPath,
                    replyToEmail: $this->mailConfig->replyToAddress(),
                )
            );

            $reply->update([
                'delivery_status' => 'sent',
                'error_message' => null,
                'sent_at' => now(),
            ]);

            $this->syncLastReplyStatus($message, 'sent');
            $this->activityLogs->record('Replied to message', $message->name.' (email sent)', 'fa-solid fa-reply', 'lime');
        } catch (\Throwable $e) {
            $reply->update([
                'delivery_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $this->syncLastReplyStatus($message, 'failed', $e->getMessage());
            $this->activityLogs->record('Reply email failed', $message->name.' (SMTP error)', 'fa-solid fa-circle-exclamation', 'rose');
        }

        return $message->fresh(['replies']);
    }

    private function syncLastReplyStatus(Message $message, string $status, ?string $error = null): void
    {
        $replies = is_array($message->replies_json) ? $message->replies_json : [];
        if ($replies !== []) {
            $lastIdx = count($replies) - 1;
            $replies[$lastIdx]['delivery_status'] = $status;
            if ($error !== null) {
                $replies[$lastIdx]['error_message'] = $error;
            }
            $message->update(['replies_json' => $replies]);
        }
    }

    public function markAllRead(): int
    {
        return Message::query()->where('is_read', false)->update(['is_read' => true]);
    }

    /**
     * @return array{inbox: int, starred: int, unread: int, archived: int, spam: int, trash: int}
     */
    public function folderCounts(): array
    {
        return [
            'inbox' => Message::query()->where('folder', 'inbox')->count(),
            'starred' => Message::query()->where('is_starred', true)->where('folder', '!=', 'trash')->count(),
            'unread' => Message::query()->where('is_read', false)->where('folder', '!=', 'trash')->count(),
            'archived' => Message::query()->where('folder', 'archived')->count(),
            'spam' => Message::query()->where('folder', 'spam')->count(),
            'trash' => Message::query()->where('folder', 'trash')->count(),
        ];
    }

    public function delete(Message $message): void
    {
        DB::transaction(function () use ($message): void {
            $sender = $message->name;
            $message->delete();

            $this->activityLogs->record('Deleted message', $sender, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
