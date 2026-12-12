<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\NewsletterSubscribed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendNewsletterWelcomeNotification implements ShouldQueue
{
    public function handle(NewsletterSubscribed $event): void
    {
        Log::info('Newsletter subscriber joined', [
            'subscriber_id' => $event->subscriber->id,
            'email' => $event->subscriber->email,
        ]);
    }
}
