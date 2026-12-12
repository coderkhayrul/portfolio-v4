<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function all(): Collection
    {
        return Setting::query()->orderBy('group')->orderBy('key')->get();
    }

    /**
     * @return array<string, string|null>
     */
    public function keyValueMap(): array
    {
        return Cache::remember('site_settings_cache', now()->addHours(6), function (): array {
            return Setting::query()->pluck('value', 'key')->all();
        });
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    public function updateMany(array $settings): Collection
    {
        return DB::transaction(function () use ($settings): Collection {
            foreach ($settings as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => (string) $key],
                    ['value' => $value === null ? null : (string) $value]
                );
            }

            $this->activityLogs->record('Updated settings', 'Site configuration updated', 'fa-solid fa-gear', 'rose');
            $this->invalidatePortfolioCache(includeSettings: true);

            return $this->all();
        });
    }
}
