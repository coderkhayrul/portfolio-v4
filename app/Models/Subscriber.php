<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'email',
        'name',
        'source',
        'is_active',
        'status',
        'open_rate',
        'subscribed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'open_rate' => 'integer',
            'subscribed_at' => 'datetime',
        ];
    }
}
