<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'budget',
        'message',
        'is_read',
        'ip_address',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
