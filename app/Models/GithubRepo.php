<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GithubRepo extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'description',
        'language',
        'language_color',
        'stars',
        'forks',
        'repo_url',
        'is_featured',
        'sort_order',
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
            'sort_order' => 'integer',
        ];
    }
}
