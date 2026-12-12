<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PageService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function all(): Collection
    {
        return Page::query()->orderBy('id')->get();
    }

    public function findBySlug(string $slug): Page
    {
        return Page::query()->where('slug', $slug)->firstOrFail();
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
}
