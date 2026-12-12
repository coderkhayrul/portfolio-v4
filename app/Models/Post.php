<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Post extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'excerpt',
        'content',
        'cover_image',
        'cover_tint',
        'read_time',
        'views_count',
        'is_featured',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_time' => 'integer',
            'views_count' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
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

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Return sanitized HTML for rich-text blog post rendering.
     */
    public function safeContent(): string
    {
        $allowedTags = '<p><br><h2><h3><h4><h5><ul><ol><li><strong><em><b><i><code><pre><blockquote><a><table><thead><tbody><tr><th><td><div><span><figure><img>';
        $cleaned = strip_tags($this->content, $allowedTags);

        // Strip inline event handlers and javascript: URIs
        $cleaned = (string) preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned);
        $cleaned = (string) preg_replace('/\b(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $cleaned);

        return $cleaned;
    }
}
