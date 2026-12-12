<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MediaService $media,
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
     * @param  array<string, UploadedFile>  $uploads
     */
    public function updateMany(array $settings, array $uploads = []): Collection
    {
        return DB::transaction(function () use ($settings, $uploads): Collection {
            foreach ($uploads as $key => $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $directory = $key === 'cv_path' ? 'cv' : 'media';
                $folder = $key === 'cv_path' ? 'Documents' : 'Profile';
                $uploaded = $this->media->upload($file, ucfirst(str_replace('_', ' ', (string) $key)), $directory, $folder);
                $settings[$key] = $uploaded->file_path;
            }

            foreach ($settings as $key => $value) {
                $stringValue = match (true) {
                    is_bool($value) => $value ? '1' : '0',
                    is_array($value) => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]',
                    $value === null => null,
                    default => (string) $value,
                };

                Setting::updateOrCreate(
                    ['key' => (string) $key],
                    ['value' => $stringValue]
                );
            }

            $this->activityLogs->record('Updated settings', 'Site configuration updated', 'fa-solid fa-gear', 'rose');
            $this->invalidatePortfolioCache(includeSettings: true);

            return $this->all();
        });
    }

    public function clearApplicationCache(): void
    {
        $this->invalidatePortfolioCache(includeSettings: true);
        Artisan::call('view:clear');
        $this->activityLogs->record('Cleared cache', 'Application & view caches flushed', 'fa-solid fa-broom', 'sky');
    }
}
