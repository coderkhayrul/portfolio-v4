<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteEvent extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_name',
        'path',
        'label',
        'visitor_hash',
        'device_type',
        'meta_json',
        'event_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meta_json' => 'array',
            'event_date' => 'date',
        ];
    }
}
