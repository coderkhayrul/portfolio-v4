<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Project extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'summary',
        'overview',
        'challenge',
        'constraints_json',
        'approach',
        'approach_json',
        'outcome',
        'architecture_json',
        'tech_stack_json',
        'highlights_json',
        'metrics_json',
        'learnings',
        'client',
        'role',
        'timeline',
        'team_size',
        'year',
        'live_url',
        'github_url',
        'thumbnail',
        'thumb_tint',
        'gallery_json',
        'is_flagship',
        'is_featured',
        'show_home',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'canonical_url',
        'allow_indexing',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'constraints_json' => 'array',
            'approach_json' => 'array',
            'architecture_json' => 'array',
            'tech_stack_json' => 'array',
            'highlights_json' => 'array',
            'metrics_json' => 'array',
            'gallery_json' => 'array',
            'is_flagship' => 'boolean',
            'is_featured' => 'boolean',
            'show_home' => 'boolean',
            'allow_indexing' => 'boolean',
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
