<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'path',
        'route_name',
        'visitor_hash',
        'referrer_host',
        'traffic_source',
        'device_type',
        'visited_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visited_date' => 'date',
        ];
    }
}
