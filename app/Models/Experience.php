<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'role',
        'company',
        'employment_type',
        'period',
        'start_date',
        'end_date',
        'location',
        'description',
        'highlights_json',
        'tags_json',
        'is_current',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'highlights_json' => 'array',
            'tags_json' => 'array',
            'is_current' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
