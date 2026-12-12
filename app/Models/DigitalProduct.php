<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'slug',
        'type',
        'short_desc',
        'price',
        'old_price',
        'thumbnail',
        'thumb_tint',
        'badge_text',
        'version',
        'sales_count',
        'demo_url',
        'file_path',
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
            'sales_count' => 'integer',
            'tags_json' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
