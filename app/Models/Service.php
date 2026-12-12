<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'title',
        'slug',
        'short_desc',
        'full_desc',
        'icon',
        'features',
        'deliverables_json',
        'tech_json',
        'price_label',
        'sort_order',
        'is_active',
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
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
