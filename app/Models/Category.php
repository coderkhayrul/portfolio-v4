<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Category extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function morphedProjects(): MorphToMany
    {
        return $this->morphedByMany(Project::class, 'categorizable');
    }

    public function morphedPosts(): MorphToMany
    {
        return $this->morphedByMany(Post::class, 'categorizable');
    }
}
