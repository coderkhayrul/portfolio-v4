<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function all(): Collection
    {
        return Page::query()->orderBy('sort_order')->orderBy('id')->get();
    }

    public function findBySlug(string $slug): Page
    {
        return Page::query()->where('slug', $slug)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Page
    {
        return DB::transaction(function () use ($data): Page {
            $data['slug'] = ! empty($data['slug']) ? (string) $data['slug'] : Str::slug((string) $data['title']);
            $data['template'] ??= 'text';
            $data['icon'] ??= 'fa-solid fa-file-lines';

            $page = Page::create($data);

            $this->activityLogs->record('Created page', $page->title, 'fa-solid fa-file-lines', 'lime');
            $this->invalidatePortfolioCache();

            return $page;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Page $page, array $data): Page
    {
        return DB::transaction(function () use ($page, $data): Page {
            $page->update($data);

            $this->activityLogs->record('Updated page', $page->title, 'fa-solid fa-file-lines', 'sky');
            $this->invalidatePortfolioCache();

            return $page->refresh();
        });
    }

    public function delete(Page $page): void
    {
        DB::transaction(function () use ($page): void {
            $title = $page->title;
            $page->delete();

            $this->activityLogs->record('Deleted page', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
