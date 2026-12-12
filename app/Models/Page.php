<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'slug',
        'title',
        'template',
        'icon',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'canonical_url',
        'allow_indexing',
        'content_json',
        'is_published',
        'is_front_page',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'allow_indexing' => 'boolean',
            'is_published' => 'boolean',
            'is_front_page' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
