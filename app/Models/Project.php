<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Project extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'summary',
        'challenge',
        'approach',
        'outcome',
        'architecture_json',
        'tech_stack_json',
        'highlights_json',
        'metrics_json',
        'client',
        'role',
        'timeline',
        'year',
        'live_url',
        'github_url',
        'thumbnail',
        'thumb_tint',
        'gallery_json',
        'is_flagship',
        'is_featured',
        'status',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'architecture_json' => 'array',
            'tech_stack_json' => 'array',
            'highlights_json' => 'array',
            'metrics_json' => 'array',
            'gallery_json' => 'array',
            'is_flagship' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
