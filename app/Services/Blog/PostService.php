<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Models\Post;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * @param  array{category?: ?string, tag?: ?string, search?: ?string, status?: ?string}  $filters
     */
    public function paginate(array $filters = [], int $perPage = 10, bool $publicOnly = false): LengthAwarePaginator
    {
        return Post::query()
            ->with(['category', 'tags'])
            ->when($publicOnly, fn ($query) => $query->where('status', 'published'))
            ->when(! empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(! empty($filters['category']), function ($query) use ($filters): void {
                $slug = (string) $filters['category'];
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when(! empty($filters['tag']), function ($query) use ($filters): void {
                $slug = (string) $filters['tag'];
                $query->whereHas('tags', fn ($q) => $q->where('slug', $slug));
            })
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%' . trim((string) $filters['search']) . '%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('excerpt', 'like', $term));
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug, bool $publicOnly = true): Post
    {
        return Post::query()
            ->with(['category', 'tags', 'comments' => fn ($query) => $query->where('is_approved', true)->latest()])
            ->when($publicOnly, fn ($query) => $query->where('status', 'published'))
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Post
    {
        return DB::transaction(function () use ($data): Post {
            $tagIds = $data['tag_ids'] ?? [];
            $categoryIds = $data['category_ids'] ?? (! empty($data['category_id']) ? [$data['category_id']] : []);
            unset($data['tag_ids'], $data['category_ids']);

            $data['slug'] = $data['slug'] ?? Str::slug((string) $data['title']);
            if (($data['status'] ?? 'published') === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }

            $post = Post::create($data);
            if ($categoryIds !== []) {
                $post->categories()->sync($categoryIds);
            }
            if ($tagIds !== []) {
                $post->tags()->sync($tagIds);
            }

            $this->activityLogs->record('Published post', $post->title, 'fa-solid fa-pen-nib', 'lime');
            $this->invalidatePortfolioCache();

            return $post->load(['category', 'tags']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data): Post {
            $tagIds = $data['tag_ids'] ?? null;
            $categoryIds = $data['category_ids'] ?? null;
            unset($data['tag_ids'], $data['category_ids']);

            $post->update($data);

            if (is_array($categoryIds)) {
                $post->categories()->sync($categoryIds);
            } elseif (array_key_exists('category_id', $data) && $data['category_id'] !== null) {
                $post->categories()->sync([$data['category_id']]);
            }

            if (is_array($tagIds)) {
                $post->tags()->sync($tagIds);
            }

            $this->activityLogs->record('Updated post', $post->title, 'fa-solid fa-pen-nib', 'sky');
            $this->invalidatePortfolioCache();

            return $post->refresh()->load(['category', 'tags']);
        });
    }

    public function delete(Post $post): void
    {
        DB::transaction(function () use ($post): void {
            $title = $post->title;
            $post->categories()->detach();
            $post->tags()->detach();
            $post->delete();

            $this->activityLogs->record('Deleted post', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
