<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Events\NewsletterSubscribed;
use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterCampaign;
use App\Models\OutboundEmail;
use App\Models\Subscriber;
use App\Services\System\ActivityLogService;
use App\Services\System\DynamicMailConfigService;
use App\Services\System\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly ?DynamicMailConfigService $mailConfig = null,
        private readonly ?NotificationService $notifications = null,
    ) {}

    /**
     * @param  array{status?: ?string, search?: ?string}  $filters
     */
    public function paginate(int $perPage = 20, array $filters = []): LengthAwarePaginator
    {
        return Subscriber::query()
            ->when(! empty($filters['status']) && $filters['status'] !== 'all', fn ($q) => $q->where('status', (string) $filters['status']))
            ->when(! empty($filters['search']), function ($q) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $q->where(fn ($sub) => $sub->where('email', 'like', $term)->orWhere('name', 'like', $term));
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @param  array{email: string, name?: ?string, source?: ?string}  $meta
     */
    public function subscribe(string $email, array $meta = []): Subscriber
    {
        $subscriber = DB::transaction(function () use ($email, $meta): Subscriber {
            $record = Subscriber::updateOrCreate(
                ['email' => strtolower(trim($email))],
                [
                    'name' => $meta['name'] ?? null,
                    'source' => $meta['source'] ?? 'Footer',
                    'is_active' => true,
                    'status' => 'active',
                    'subscribed_at' => now(),
                ]
            );
            $record->ensureUnsubscribeToken();

            $this->activityLogs->record('Subscribed', $record->email, 'fa-solid fa-user-plus', 'violet');
            $this->notifications?->record(
                type: 'subscriber',
                title: 'New subscriber: '.$record->email,
                subtitle: 'Source: '.($record->source ?? 'Footer'),
                url: route('admin.subscribers.index'),
                iconClass: 'fa-solid fa-user-plus',
                tone: 'violet',
            );

            return $record;
        });

        event(new NewsletterSubscribed($subscriber));

        return $subscriber;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Subscriber $subscriber, array $data): Subscriber
    {
        return DB::transaction(function () use ($subscriber, $data): Subscriber {
            if (array_key_exists('status', $data)) {
                $data['is_active'] = $data['status'] === 'active';
            } elseif (array_key_exists('is_active', $data)) {
                $data['status'] = $data['is_active'] ? 'active' : 'unsub';
            }

            $subscriber->update($data);

            return $subscriber->refresh();
        });
    }

    public function importCsv(UploadedFile $file): int
    {
        return DB::transaction(function () use ($file): int {
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                return 0;
            }

            $imported = 0;
            $rowIndex = 0;
            while (($row = fgetcsv($handle)) !== false) {
                $rowIndex++;
                $email = strtolower(trim((string) ($row[0] ?? '')));
                $name = isset($row[1]) ? trim((string) $row[1]) : null;

                if ($rowIndex === 1 && $email === 'email') {
                    continue;
                }
                if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                Subscriber::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name ?: null,
                        'source' => 'Import',
                        'is_active' => true,
                        'status' => 'active',
                        'subscribed_at' => now(),
                    ]
                );
                $imported++;
            }

            fclose($handle);
            $this->activityLogs->record('Imported subscribers', "{$imported} subscribers from CSV", 'fa-solid fa-file-import', 'sky');

            return $imported;
        });
    }

    /**
     * @param  array{subject: string, post_id?: ?int, body: string, scheduled_at?: ?string}  $data
     */
    public function createCampaign(array $data): NewsletterCampaign
    {
        return DB::transaction(function () use ($data): NewsletterCampaign {
            $activeCount = Subscriber::query()->where('is_active', true)->count();
            $isScheduled = ! empty($data['scheduled_at']);

            $campaign = NewsletterCampaign::create([
                'subject' => $data['subject'],
                'post_id' => $data['post_id'] ?? null,
                'body' => $data['body'],
                'status' => $isScheduled ? 'scheduled' : 'sent',
                'recipients_count' => $activeCount,
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'sent_at' => $isScheduled ? null : now(),
            ]);

            $this->activityLogs->record('Newsletter campaign', $campaign->subject, 'fa-regular fa-paper-plane', 'lime');

            return $campaign;
        });
    }

    /**
     * Send a branded newsletter email to a single subscriber and update tracking fields.
     *
     * @param  array{subject: string, body: string, cta_text?: ?string, cta_url?: ?string}  $data
     * @return array{sent: int, failed: int, last_sent_at: string, subscriber_id: int}
     */
    public function sendToIndividual(Subscriber $subscriber, array $data, ?int $userId = null): array
    {
        $this->mailConfig?->apply();
        $token = $subscriber->ensureUnsubscribeToken();
        $unsubscribeUrl = route('newsletter.unsubscribe', $token);
        $now = now();

        $record = OutboundEmail::create([
            'user_id' => $userId,
            'recipient_name' => $subscriber->name,
            'recipient_email' => $subscriber->email,
            'subject' => (string) $data['subject'],
            'body' => (string) $data['body'],
            'delivery_status' => 'sent',
            'sent_at' => $now,
        ]);

        try {
            Mail::to($subscriber->email, $subscriber->name ?: null)->send(
                new NewsletterCampaignMail(
                    emailSubject: (string) $data['subject'],
                    bodyText: (string) $data['body'],
                    subscriberName: $subscriber->name,
                    ctaText: $data['cta_text'] ?? null,
                    ctaUrl: $data['cta_url'] ?? null,
                    unsubscribeUrl: $unsubscribeUrl,
                )
            );

            $subscriber->update([
                'last_sent_at' => $now,
                'emails_sent_count' => (int) ($subscriber->emails_sent_count ?? 0) + 1,
            ]);

            $this->activityLogs->record(
                'Sent newsletter',
                $subscriber->email.' — '.$data['subject'],
                'fa-regular fa-paper-plane',
                'lime'
            );

            return [
                'sent' => 1,
                'failed' => 0,
                'last_sent_at' => $now->format('Y-m-d H:i'),
                'subscriber_id' => $subscriber->id,
            ];
        } catch (\Throwable $e) {
            $record->update([
                'delivery_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return [
                'sent' => 0,
                'failed' => 1,
                'last_sent_at' => $subscriber->last_sent_at?->format('Y-m-d H:i') ?? '—',
                'subscriber_id' => $subscriber->id,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Broadcast a branded newsletter email to all active subscribers.
     *
     * @param  array{subject: string, body: string, cta_text?: ?string, cta_url?: ?string}  $data
     * @return array{sent: int, failed: int, total: int}
     */
    public function sendToAllActive(array $data, ?int $userId = null): array
    {
        $subscribers = Subscriber::query()
            ->where('is_active', true)
            ->get();

        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            $result = $this->sendToIndividual($subscriber, $data, $userId);
            $sent += $result['sent'];
            $failed += $result['failed'];
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'total' => $subscribers->count(),
        ];
    }

    /**
     * @return array{total: int, active: int, unsub: int, bounced: int, this_month: int, avg_open_rate: int}
     */
    public function stats(): array
    {
        return [
            'total' => Subscriber::query()->count(),
            'active' => Subscriber::query()->where('status', 'active')->count(),
            'unsub' => Subscriber::query()->where('status', 'unsub')->count(),
            'bounced' => Subscriber::query()->where('status', 'bounced')->count(),
            'this_month' => Subscriber::query()->where('created_at', '>=', now()->startOfMonth())->count(),
            'avg_open_rate' => (int) round((float) (Subscriber::query()->where('status', 'active')->avg('open_rate') ?? 0)),
        ];
    }

    public function delete(Subscriber $subscriber): void
    {
        DB::transaction(function () use ($subscriber): void {
            $email = $subscriber->email;
            $subscriber->delete();

            $this->activityLogs->record('Removed subscriber', $email, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
