<?php

declare(strict_types=1);

namespace App\Services\Career;

use App\Models\Skill;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SkillService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function list(?string $group = null): Collection
    {
        return Skill::query()
            ->when($group !== null && $group !== '', fn ($query) => $query->where('group', $group))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Skill
    {
        return DB::transaction(function () use ($data): Skill {
            $skill = Skill::create($data);

            $this->activityLogs->record('Added skill', $skill->name, 'fa-solid fa-code', 'lime');
            $this->invalidatePortfolioCache();

            return $skill;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Skill $skill, array $data): Skill
    {
        return DB::transaction(function () use ($skill, $data): Skill {
            $skill->update($data);

            $this->activityLogs->record('Updated skill', $skill->name, 'fa-solid fa-code', 'sky');
            $this->invalidatePortfolioCache();

            return $skill->refresh();
        });
    }

    public function delete(Skill $skill): void
    {
        DB::transaction(function () use ($skill): void {
            $name = $skill->name;
            $skill->delete();

            $this->activityLogs->record('Deleted skill', $name, 'fa-regular fa-trash-can', 'rose');
            $this->invalidatePortfolioCache();
        });
    }
}
