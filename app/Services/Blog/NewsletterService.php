<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Events\NewsletterSubscribed;
use App\Models\Subscriber;
use App\Services\System\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class NewsletterService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Subscriber::query()->latest()->paginate($perPage);
    }

    public function subscribe(string $email): Subscriber
    {
        $subscriber = DB::transaction(function () use ($email): Subscriber {
            $record = Subscriber::updateOrCreate(
                ['email' => strtolower(trim($email))],
                ['is_active' => true]
            );

            $this->activityLogs->record('Subscribed', $record->email, 'fa-solid fa-user-plus', 'violet');

            return $record;
        });

        event(new NewsletterSubscribed($subscriber));

        return $subscriber;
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
