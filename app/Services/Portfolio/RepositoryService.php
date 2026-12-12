<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\GithubRepo;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RepositoryService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function list(bool $featuredOnly = false, bool $visibleOnly = false): Collection
    {
        return GithubRepo::query()
            ->when($featuredOnly, fn ($query) => $query->where('is_visible', true)->where('is_featured', true))
            ->when(! $featuredOnly && $visibleOnly, fn ($query) => $query->where('is_visible', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): GithubRepo
    {
        return DB::transaction(function () use ($data): GithubRepo {
            $repo = GithubRepo::create($data);

            $this->activityLogs->record('Added repo', $repo->name, 'fa-brands fa-github', 'lime');
            $this->invalidatePortfolioCache();

            return $repo;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(GithubRepo $repository, array $data): GithubRepo
    {
        return DB::transaction(function () use ($repository, $data): GithubRepo {
            $repository->update($data);

            $this->activityLogs->record('Updated repo', $repository->name, 'fa-brands fa-github', 'sky');
            $this->invalidatePortfolioCache();

            return $repository->refresh();
        });
    }

    public function delete(GithubRepo $repository): void
    {
        DB::transaction(function () use ($repository): void {
            $name = $repository->name;
            $repository->delete();

            $this->activityLogs->record('Deleted repo', $name, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
