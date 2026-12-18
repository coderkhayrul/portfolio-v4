<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Subscriber extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'email',
        'unsubscribe_token',
        'name',
        'source',
        'is_active',
        'status',
        'open_rate',
        'subscribed_at',
        'emails_sent_count',
        'last_sent_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'open_rate' => 'integer',
            'emails_sent_count' => 'integer',
            'subscribed_at' => 'datetime',
            'last_sent_at' => 'datetime',
        ];
    }

    public function ensureUnsubscribeToken(): string
    {
        if (empty($this->unsubscribe_token)) {
            $this->unsubscribe_token = Str::random(40);
            $this->saveQuietly();
        }

        return (string) $this->unsubscribe_token;
    }
}
