<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'content_json',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
