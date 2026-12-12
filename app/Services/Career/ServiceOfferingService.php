<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\Service;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceOfferingService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function list(bool $activeOnly = false): Collection
    {
        return Service::query()
            ->when($activeOnly, fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Service
    {
        return DB::transaction(function () use ($data): Service {
            $data['slug'] = $data['slug'] ?? Str::slug((string) $data['title']);
            $service = Service::create($data);

            $this->activityLogs->record('Added service', $service->title, 'fa-solid fa-layer-group', 'lime');
            $this->invalidatePortfolioCache();

            return $service;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Service $service, array $data): Service
    {
        return DB::transaction(function () use ($service, $data): Service {
            $service->update($data);

            $this->activityLogs->record('Updated service', $service->title, 'fa-solid fa-layer-group', 'sky');
            $this->invalidatePortfolioCache();

            return $service->refresh();
        });
    }

    public function delete(Service $service): void
    {
        DB::transaction(function () use ($service): void {
            $title = $service->title;
            $service->delete();

            $this->activityLogs->record('Deleted service', $title, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
