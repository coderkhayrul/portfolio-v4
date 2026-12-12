<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\Experience;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ExperienceService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function list(): Collection
    {
        return Experience::query()
            ->orderByDesc('is_current')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Experience
    {
        return DB::transaction(function () use ($data): Experience {
            $experience = Experience::create($data);

            $this->activityLogs->record('Added experience', $experience->company, 'fa-solid fa-briefcase', 'lime');
            $this->invalidatePortfolioCache();

            return $experience;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Experience $experience, array $data): Experience
    {
        return DB::transaction(function () use ($experience, $data): Experience {
            $experience->update($data);

            $this->activityLogs->record('Updated experience', $experience->company, 'fa-solid fa-briefcase', 'amber');
            $this->invalidatePortfolioCache();

            return $experience->refresh();
        });
    }

    public function delete(Experience $experience): void
    {
        DB::transaction(function () use ($experience): void {
            $company = $experience->company;
            $experience->delete();

            $this->activityLogs->record('Deleted experience', $company, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
