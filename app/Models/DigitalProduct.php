<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'title',
        'slug',
        'short_desc',
        'price',
        'old_price',
        'thumbnail',
        'thumb_tint',
        'badge_text',
        'demo_url',
        'tags_json',
        'status',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'tags_json' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
