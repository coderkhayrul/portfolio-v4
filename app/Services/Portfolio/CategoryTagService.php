<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\Category;
use App\Models\Tag;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryTagService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function listCategories(?string $type = null): Collection
    {
        return Category::query()
            ->withCount(['projects', 'posts'])
            ->when($type !== null && $type !== '', fn ($query) => $query->where('type', $type))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): Category
    {
        return DB::transaction(function () use ($data): Category {
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['name']);
            $data['color'] ??= '#c6f432';
            $category = Category::create($data);

            $this->activityLogs->record('Added category', $category->name, 'fa-solid fa-tags', 'lime');
            $this->invalidatePortfolioCache();

            return $category->loadCount(['projects', 'posts']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $category->update($data);

            $this->activityLogs->record('Updated category', $category->name, 'fa-solid fa-tags', 'sky');
            $this->invalidatePortfolioCache();

            return $category->refresh()->loadCount(['projects', 'posts']);
        });
    }

    public function deleteCategory(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $name = $category->name;
            $category->delete();

            $this->activityLogs->record('Deleted category', $name, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }

    public function listTags(): Collection
    {
        return Tag::query()->withCount(['projects', 'posts'])->orderBy('name')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createTag(array $data): Tag
    {
        return DB::transaction(function () use ($data): Tag {
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['name']);
            $tag = Tag::firstOrCreate(['slug' => $data['slug']], ['name' => $data['name']]);

            $this->activityLogs->record('Added tag', $tag->name, 'fa-solid fa-tag', 'lime');
            $this->invalidatePortfolioCache();

            return $tag->loadCount(['projects', 'posts']);
        });
    }

    /**
     * @param  array<int, string>  $names
     */
    public function resolveTagIdsFromNames(array $names): array
    {
        return collect($names)
            ->map(fn (string $n): string => trim($n))
            ->filter()
            ->map(function (string $name): int {
                $slug = Str::slug($name);
                $tag = Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);

                return $tag->id;
            })
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateTag(Tag $tag, array $data): Tag
    {
        return DB::transaction(function () use ($tag, $data): Tag {
            $tag->update($data);

            $this->activityLogs->record('Updated tag', $tag->name, 'fa-solid fa-tag', 'sky');
            $this->invalidatePortfolioCache();

            return $tag->refresh()->loadCount(['projects', 'posts']);
        });
    }

    public function deleteTag(Tag $tag): void
    {
        DB::transaction(function () use ($tag): void {
            $name = $tag->name;
            $tag->delete();

            $this->activityLogs->record('Deleted tag', $name, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
