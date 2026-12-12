<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Models\Post;
use App\Services\Portfolio\CategoryTagService;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use App\Services\System\MediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
        private readonly CategoryTagService $categoryTags,
    ) {}

    /**
     * @param  array{category?: ?string, tag?: ?string, search?: ?string, status?: ?string}  $filters
     */
    public function paginate(array $filters = [], int $perPage = 10, bool $publicOnly = false): LengthAwarePaginator
    {
        return Post::query()
            ->with(['category', 'tags'])
            ->withCount(['comments' => fn ($q) => $q->where('is_approved', true)])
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
                $term = '%'.trim((string) $filters['search']).'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('excerpt', 'like', $term));
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug, bool $publicOnly = true): Post
    {
        return Post::query()
            ->with([
                'category',
                'tags',
                'comments' => fn ($query) => $query
                    ->whereNull('parent_id')
                    ->where('is_approved', true)
                    ->with(['replies' => fn ($rq) => $rq->where('is_approved', true)->oldest()])
                    ->latest(),
            ])
            ->when($publicOnly, fn ($query) => $query->where('status', 'published'))
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function featured(): ?Post
    {
        return Post::query()
            ->with(['category', 'tags'])
            ->where('status', 'published')
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->first();
    }

    public function popular(int $limit = 3, ?int $excludeId = null): Collection
    {
        return Post::query()
            ->with('category')
            ->where('status', 'published')
            ->when($excludeId !== null, fn ($query) => $query->where('id', '!=', $excludeId))
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get();
    }

    public function incrementViews(Post $post): void
    {
        $post->increment('views_count');
    }

    /**
     * @return array{total: int, published: int, draft: int, scheduled: int, total_views: int}
     */
    public function stats(): array
    {
        return [
            'total' => Post::query()->count(),
            'published' => Post::query()->where('status', 'published')->count(),
            'draft' => Post::query()->where('status', 'draft')->count(),
            'scheduled' => Post::query()->where('status', 'scheduled')->count(),
            'total_views' => (int) Post::query()->sum('views_count'),
        ];
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function bulkAction(array $ids, string $action): int
    {
        return DB::transaction(function () use ($ids, $action): int {
            if ($action === 'delete') {
                $posts = Post::query()->whereIn('id', $ids)->get();
                foreach ($posts as $post) {
                    $post->categories()->detach();
                    $post->tags()->detach();
                    $post->delete();
                }

                $this->activityLogs->record('Bulk deleted posts', count($ids).' posts removed', 'fa-regular fa-trash-can', 'rose');
                $this->invalidatePortfolioCache();

                return $posts->count();
            }

            $payload = ['status' => $action];
            if ($action === 'published') {
                $payload['published_at'] = now();
            }

            $affected = Post::query()->whereIn('id', $ids)->update($payload);

            $this->activityLogs->record('Bulk updated posts', count($ids)." posts set to {$action}", 'fa-solid fa-pen-nib', 'sky');
            $this->invalidatePortfolioCache();

            return $affected;
        });
    }

    /**
     * @return array{previous: ?Post, next: ?Post, related: Collection}
     */
    public function relatedAndAdjacent(Post $post): array
    {
        $previous = Post::query()
            ->where('status', 'published')
            ->where('id', '<', $post->id)
            ->orderByDesc('id')
            ->first();

        $next = Post::query()
            ->where('status', 'published')
            ->where('id', '>', $post->id)
            ->orderBy('id')
            ->first();

        $related = Post::query()
            ->with('category')
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return [
            'previous' => $previous,
            'next' => $next,
            'related' => $related,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $coverFile = null): Post
    {
        return DB::transaction(function () use ($data, $coverFile): Post {
            [$data, $categoryIds, $tagIds] = $this->prepareAttributes($data, $coverFile);
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['title']);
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
    public function update(Post $post, array $data, ?UploadedFile $coverFile = null): Post
    {
        return DB::transaction(function () use ($post, $data, $coverFile): Post {
            [$data, $categoryIds, $tagIds] = $this->prepareAttributes($data, $coverFile, $post);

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

    /**
     * @param  array<string, mixed>  $data
     * @return array{0: array<string, mixed>, 1: ?array<int, int>, 2: ?array<int, int>}
     */
    private function prepareAttributes(array $data, ?UploadedFile $coverFile, ?Post $existing = null): array
    {
        $categoryIds = $data['category_ids'] ?? (! empty($data['category_id']) ? [(int) $data['category_id']] : null);
        $tagIds = $data['tag_ids'] ?? null;

        if (! empty($data['tag_names']) && is_array($data['tag_names'])) {
            $tagIds = array_values(array_unique(array_merge(
                is_array($tagIds) ? $tagIds : [],
                $this->categoryTags->resolveTagIdsFromNames($data['tag_names'])
            )));
        }

        unset($data['category_ids'], $data['tag_ids'], $data['tag_names'], $data['cover']);

        if ($coverFile !== null) {
            $uploaded = $this->media->upload($coverFile, (string) ($data['title'] ?? $existing?->title ?? 'Post cover'), 'blog', 'Blog');
            $data['cover_image'] = $uploaded->file_path;
        }

        return [$data, $categoryIds, $tagIds];
    }
}
