<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\Project;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use App\Services\System\MediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
        private readonly CategoryTagService $categoryTags,
    ) {}

    /**
     * @param  array{category?: ?string, search?: ?string, sort?: ?string, status?: ?string}  $filters
     */
    public function paginate(array $filters = [], int $perPage = 12, bool $publicOnly = false): LengthAwarePaginator
    {
        $sort = $filters['sort'] ?? 'latest';

        return Project::query()
            ->with(['category', 'tags'])
            ->when($publicOnly, fn ($query) => $query->where('status', 'published'))
            ->when(! empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(! empty($filters['category']), function ($query) use ($filters): void {
                $slug = (string) $filters['category'];
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)
                    ->orWhere('summary', 'like', $term)
                    ->orWhere('client', 'like', $term));
            })
            ->when($sort === 'az', fn ($query) => $query->orderBy('title'))
            ->when($sort === 'oldest', fn ($query) => $query->orderBy('year')->orderBy('sort_order'))
            ->when(! in_array($sort, ['az', 'oldest'], true), fn ($query) => $query->orderBy('sort_order')->orderByDesc('year'))
            ->paginate($perPage);
    }

    public function findBySlug(string $slug, bool $publicOnly = true): Project
    {
        return Project::query()
            ->with(['category', 'tags'])
            ->when($publicOnly, fn ($query) => $query->where('status', 'published'))
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function flagship(): ?Project
    {
        return Project::query()
            ->with(['category', 'tags'])
            ->where('status', 'published')
            ->where('is_flagship', true)
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * @return array{total: int, published: int, on_home: int, featured: int}
     */
    public function stats(): array
    {
        return [
            'total' => Project::query()->count(),
            'published' => Project::query()->where('status', 'published')->count(),
            'on_home' => Project::query()->where('show_home', true)->count(),
            'featured' => Project::query()->where(fn ($q) => $q->where('is_flagship', true)->orWhere('is_featured', true))->count(),
        ];
    }

    /**
     * @return array{previous: ?Project, next: ?Project, related: Collection}
     */
    public function relatedAndAdjacent(Project $project): array
    {
        $previous = Project::query()
            ->where('status', 'published')
            ->where('id', '<', $project->id)
            ->orderByDesc('id')
            ->first();

        $next = Project::query()
            ->where('status', 'published')
            ->where('id', '>', $project->id)
            ->orderBy('id')
            ->first();

        $related = Project::query()
            ->with('category')
            ->where('status', 'published')
            ->where('id', '!=', $project->id)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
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
     * @param  array<int, UploadedFile>  $galleryFiles
     */
    public function create(array $data, ?UploadedFile $coverFile = null, array $galleryFiles = []): Project
    {
        return DB::transaction(function () use ($data, $coverFile, $galleryFiles): Project {
            [$data, $categoryIds, $tagIds] = $this->prepareAttributes($data, $coverFile, $galleryFiles);
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['title']);

            $project = Project::create($data);

            if ($categoryIds !== []) {
                $project->categories()->sync($categoryIds);
            }
            if ($tagIds !== []) {
                $project->tags()->sync($tagIds);
            }

            $this->activityLogs->record('Added project', $project->title, 'fa-solid fa-folder-plus', 'sky');
            $this->invalidatePortfolioCache();

            return $project->load(['category', 'tags']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $galleryFiles
     */
    public function update(Project $project, array $data, ?UploadedFile $coverFile = null, array $galleryFiles = []): Project
    {
        return DB::transaction(function () use ($project, $data, $coverFile, $galleryFiles): Project {
            [$data, $categoryIds, $tagIds] = $this->prepareAttributes($data, $coverFile, $galleryFiles, $project);

            $project->update($data);

            if (is_array($categoryIds)) {
                $project->categories()->sync($categoryIds);
            } elseif (array_key_exists('category_id', $data) && $data['category_id'] !== null) {
                $project->categories()->sync([$data['category_id']]);
            }

            if (is_array($tagIds)) {
                $project->tags()->sync($tagIds);
            }

            $this->activityLogs->record('Updated project', $project->title, 'fa-solid fa-folder-open', 'amber');
            $this->invalidatePortfolioCache();

            return $project->refresh()->load(['category', 'tags']);
        });
    }

    public function delete(Project $project): void
    {
        DB::transaction(function () use ($project): void {
            $title = $project->title;
            $project->categories()->detach();
            $project->tags()->detach();
            $project->delete();

            $this->activityLogs->record('Deleted project', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $galleryFiles
     * @return array{0: array<string, mixed>, 1: ?array<int, int>, 2: ?array<int, int>}
     */
    private function prepareAttributes(array $data, ?UploadedFile $coverFile, array $galleryFiles, ?Project $existing = null): array
    {
        $categoryIds = $data['category_ids'] ?? (! empty($data['category_id']) ? [(int) $data['category_id']] : null);
        $tagIds = $data['tag_ids'] ?? null;

        if (! empty($data['tag_names']) && is_array($data['tag_names'])) {
            $tagIds = array_values(array_unique(array_merge(
                is_array($tagIds) ? $tagIds : [],
                $this->categoryTags->resolveTagIdsFromNames($data['tag_names'])
            )));
        }

        unset($data['category_ids'], $data['tag_ids'], $data['tag_names'], $data['cover'], $data['gallery_uploads']);

        if ($coverFile !== null) {
            $uploaded = $this->media->upload($coverFile, (string) ($data['title'] ?? $existing?->title ?? 'Project cover'), 'projects', 'Projects');
            $data['thumbnail'] = $uploaded->file_path;
        }

        if ($galleryFiles !== []) {
            $gallery = is_array($data['gallery_json'] ?? null)
                ? $data['gallery_json']
                : ($existing?->gallery_json ?? []);

            foreach ($galleryFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $uploaded = $this->media->upload($file, (string) ($data['title'] ?? $existing?->title ?? 'Project gallery'), 'projects', 'Projects');
                    $gallery[] = $uploaded->file_path;
                }
            }

            $data['gallery_json'] = array_values(array_unique($gallery));
        }

        return [$data, $categoryIds, $tagIds];
    }
}
