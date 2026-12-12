<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GithubRepo extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
        'language',
        'language_color',
        'stars',
        'forks',
        'repo_url',
        'is_featured',
        'is_visible',
        'sort_order',
        'repo_updated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'forks' => 'integer',
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
            'repo_updated_at' => 'datetime',
        ];
    }
}
