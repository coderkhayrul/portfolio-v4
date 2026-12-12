<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'slug',
        'short_desc',
        'full_desc',
        'icon',
        'cover_image',
        'features',
        'deliverables_json',
        'tech_json',
        'price',
        'price_unit',
        'price_label',
        'hide_price',
        'sort_order',
        'is_active',
        'show_home',
        'meta_title',
        'meta_description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'deliverables_json' => 'array',
            'tech_json' => 'array',
            'price' => 'decimal:2',
            'hide_price' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'show_home' => 'boolean',
        ];
    }
}
