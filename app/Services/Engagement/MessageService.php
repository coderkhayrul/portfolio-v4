<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Events\ContactMessageReceived;
use App\Models\Message;
use App\Services\System\ActivityLogService;
use App\Services\System\MediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class MessageService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
    ) {}

    /**
     * @param  array{folder?: ?string, label?: ?string, search?: ?string}  $filters
     */
    public function paginate(?bool $unreadOnly = null, int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $folder = $filters['folder'] ?? null;

        return Message::query()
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

    public function reply(Message $message, string $body, ?UploadedFile $attachment = null): Message
    {
        return DB::transaction(function () use ($message, $body, $attachment): Message {
            $attachmentPath = null;
            if ($attachment !== null) {
                $uploaded = $this->media->upload($attachment, 'Reply attachment to '.$message->name, 'attachments', 'Documents');
                $attachmentPath = $uploaded->file_path;
            }

            $replies = is_array($message->replies_json) ? $message->replies_json : [];
            $replies[] = [
                'body' => $body,
                'attachment_path' => $attachmentPath,
                'sent_at' => now()->toIso8601String(),
            ];

            $message->update([
                'replies_json' => $replies,
                'is_read' => true,
            ]);

            $this->activityLogs->record('Replied to message', $message->name, 'fa-solid fa-reply', 'lime');

            return $message->refresh();
        });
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
