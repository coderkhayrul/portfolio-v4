<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Events\ContactMessageReceived;
use App\Models\Message;
use App\Services\System\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MessageService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function paginate(?bool $unreadOnly = null, int $perPage = 15): LengthAwarePaginator
    {
        return Message::query()
            ->when($unreadOnly === true, fn ($query) => $query->where('is_read', false))
            ->when($unreadOnly === false, fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @param  array{name: string, email: string, phone?: ?string, service?: ?string, budget?: ?string, message: string}  $data
     */
    public function submit(array $data, ?string $ipAddress = null): Message
    {
        $message = DB::transaction(function () use ($data, $ipAddress): Message {
            $created = Message::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'service' => $data['service'] ?? null,
                'budget' => $data['budget'] ?? null,
                'message' => $data['message'],
                'is_read' => false,
                'ip_address' => $ipAddress,
            ]);

            $this->activityLogs->record('New message', $created->name . ' (' . ($created->service ?? 'General') . ')', 'fa-solid fa-envelope', 'sky');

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

    public function delete(Message $message): void
    {
        DB::transaction(function () use ($message): void {
            $sender = $message->name;
            $message->delete();

            $this->activityLogs->record('Deleted message', $sender, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
