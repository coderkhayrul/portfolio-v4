<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Post extends Model
{
    /** @var list<string> */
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
        'comments_enabled',
        'status',
        'published_at',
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
            'read_time' => 'integer',
            'views_count' => 'integer',
            'is_featured' => 'boolean',
            'comments_enabled' => 'boolean',
            'allow_indexing' => 'boolean',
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

    public function newsletterCampaigns(): HasMany
    {
        return $this->hasMany(NewsletterCampaign::class);
    }

    /**
     * Return sanitized HTML for rich-text blog post rendering.
     */
    public function safeContent(): string
    {
        $allowedTags = '<p><br><h2><h3><h4><h5><ul><ol><li><strong><em><b><i><code><pre><blockquote><a><table><thead><tbody><tr><th><td><div><span><figure><img>';
        $cleaned = strip_tags((string) $this->content, $allowedTags);

        $cleaned = (string) preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned);
        $cleaned = (string) preg_replace('/\b(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $cleaned);

        return $cleaned;
    }
}
