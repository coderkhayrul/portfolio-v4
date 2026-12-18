<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Message extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'source',
        'name',
        'email',
        'phone',
        'service',
        'subject',
        'label',
        'budget',
        'message',
        'attachment_path',
        'replies_json',
        'meta_json',
        'is_read',
        'status',
        'replied_at',
        'folder',
        'is_starred',
        'lead_status',
        'ip_address',
        'user_agent',
        'source_page',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'replies_json' => 'array',
            'meta_json' => 'array',
            'is_read' => 'boolean',
            'is_starred' => 'boolean',
            'replied_at' => 'datetime',
        ];
    }

    public function replies(): MorphMany
    {
        return $this->morphMany(MessageReply::class, 'repliable')->latest();
    }
}
