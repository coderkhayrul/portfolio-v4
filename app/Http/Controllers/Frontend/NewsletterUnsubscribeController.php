<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Response;

class NewsletterUnsubscribeController extends Controller
{
    public function __invoke(string $token): Response
    {
        $subscriber = Subscriber::query()->where('unsubscribe_token', $token)->first();

        if (! $subscriber) {
            return response(
                '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Invalid Link</title></head><body style="font-family:sans-serif;background:#060b16;color:#e7edf7;text-align:center;padding:80px 20px;"><h2>Invalid or expired unsubscribe link.</h2><p><a href="'.url('/').'" style="color:#c6f432;">Return to khayrul.dev</a></p></body></html>',
                404
            );
        }

        $subscriber->update([
            'is_active' => false,
            'status' => 'unsub',
        ]);

        return response(
            '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Unsubscribed</title></head><body style="font-family:sans-serif;background:#060b16;color:#e7edf7;text-align:center;padding:80px 20px;"><h2>You have been unsubscribed</h2><p>'.e($subscriber->email).' will no longer receive newsletter updates.</p><p><a href="'.url('/').'" style="color:#c6f432;">Return to khayrul.dev</a></p></body></html>',
            200
        );
    }
}
