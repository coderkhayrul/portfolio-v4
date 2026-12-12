<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\ContactMessageReceived;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendContactMessageNotification implements ShouldQueue
{
    public function handle(ContactMessageReceived $event): void
    {
        Log::info('Contact message received', [
            'message_id' => $event->message->id,
            'email' => $event->message->email,
            'service' => $event->message->service,
        ]);
    }
}
