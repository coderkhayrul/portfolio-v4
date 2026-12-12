<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Redirect;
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
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        return [
            'defaults' => Setting::query()->where('group', 'seo')->orderBy('key')->get(),
            'pages' => Page::query()->orderBy('sort_order')->orderBy('id')->get(),
            'posts' => Post::query()->select(['id', 'title', 'slug', 'meta_title', 'meta_description', 'focus_keyword', 'canonical_url', 'allow_indexing', 'status'])->orderByDesc('published_at')->get(),
            'projects' => Project::query()->select(['id', 'title', 'slug', 'meta_title', 'meta_description', 'focus_keyword', 'canonical_url', 'allow_indexing', 'status'])->orderBy('sort_order')->get(),
            'redirects' => Redirect::query()->orderByDesc('id')->get(),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function update(array $payload): array
    {
        return DB::transaction(function () use ($payload): array {
            $seoKeys = [
                'seo_default_title',
                'seo_default_description',
                'seo_title_template',
                'seo_site_name',
                'seo_twitter_card',
                'seo_twitter_user',
                'seo_og_image',
                'seo_google_verify',
                'seo_bing_verify',
                'seo_ga4',
                'seo_fb_pixel',
                'seo_schema_name',
                'seo_schema_job',
                'seo_schema_same',
                'seo_robots_txt',
                'seo_sitemap_pages',
                'seo_sitemap_projects',
                'seo_sitemap_posts',
                'seo_sitemap_categories',
                'seo_sitemap_products',
            ];

            foreach ($seoKeys as $key) {
                if (array_key_exists($key, $payload)) {
                    $val = $payload[$key];
                    Setting::updateOrCreate(
                        ['key' => $key],
                        [
                            'value' => is_bool($val) ? ($val ? '1' : '0') : ($val === null ? null : (string) $val),
                            'group' => 'seo',
                            'type' => is_bool($val) ? 'boolean' : 'string',
                        ]
                    );
                }
            }

            foreach ($payload['pages'] ?? [] as $pageData) {
                $updateFields = array_filter([
                    'meta_title' => $pageData['meta_title'] ?? null,
                    'meta_description' => $pageData['meta_description'] ?? null,
                    'focus_keyword' => $pageData['focus_keyword'] ?? null,
                    'canonical_url' => $pageData['canonical_url'] ?? null,
                ], static fn ($v) => $v !== null);

                if (array_key_exists('allow_indexing', $pageData)) {
                    $updateFields['allow_indexing'] = (bool) $pageData['allow_indexing'];
                }

                if ($updateFields !== []) {
                    Page::where('slug', $pageData['slug'])->update($updateFields);
                }
            }

            $this->activityLogs->record('Updated SEO', 'SEO meta defaults, schema & page tags', 'fa-solid fa-magnifying-glass-chart', 'amber');
            $this->invalidatePortfolioCache(includeSettings: true);

            return $this->overview();
        });
    }

    public function listRedirects(): Collection
    {
        return Redirect::query()->orderByDesc('id')->get();
    }

    /**
     * @param  array{from_path: string, to_path: string, status_code?: int, is_active?: bool}  $data
     */
    public function createRedirect(array $data): Redirect
    {
        return DB::transaction(function () use ($data): Redirect {
            $redirect = Redirect::create([
                'from_path' => '/'.ltrim((string) $data['from_path'], '/'),
                'to_path' => (string) $data['to_path'],
                'status_code' => (int) ($data['status_code'] ?? 301),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $this->activityLogs->record('Added redirect', $redirect->from_path.' → '.$redirect->to_path, 'fa-solid fa-route', 'lime');

            return $redirect;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateRedirect(Redirect $redirect, array $data): Redirect
    {
        return DB::transaction(function () use ($redirect, $data): Redirect {
            $redirect->update($data);
            $this->activityLogs->record('Updated redirect', $redirect->from_path, 'fa-solid fa-route', 'sky');

            return $redirect->refresh();
        });
    }

    public function deleteRedirect(Redirect $redirect): void
    {
        DB::transaction(function () use ($redirect): void {
            $from = $redirect->from_path;
            $redirect->delete();
            $this->activityLogs->record('Deleted redirect', $from, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
