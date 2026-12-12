<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SeoService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * @return array{defaults: Collection, pages: Collection}
     */
    public function overview(): array
    {
        return [
            'defaults' => Setting::query()->where('group', 'seo')->orderBy('key')->get(),
            'pages' => Page::query()->orderBy('id')->get(),
        ];
    }

    /**
     * @param  array{seo_default_title?: ?string, seo_default_description?: ?string, pages?: array<int, array{slug: string, meta_title?: ?string, meta_description?: ?string}>}  $payload
     * @return array{defaults: Collection, pages: Collection}
     */
    public function update(array $payload): array
    {
        return DB::transaction(function () use ($payload): array {
            foreach (['seo_default_title', 'seo_default_description'] as $key) {
                if (array_key_exists($key, $payload)) {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $payload[$key], 'group' => 'seo', 'type' => 'string']
                    );
                }
            }

            foreach ($payload['pages'] ?? [] as $pageData) {
                Page::where('slug', $pageData['slug'])->update([
                    'meta_title' => $pageData['meta_title'] ?? null,
                    'meta_description' => $pageData['meta_description'] ?? null,
                ]);
            }

            $this->activityLogs->record('Updated SEO', 'SEO meta defaults and page tags', 'fa-solid fa-magnifying-glass-chart', 'amber');
            $this->invalidatePortfolioCache(includeSettings: true);

            return $this->overview();
        });
    }
}
