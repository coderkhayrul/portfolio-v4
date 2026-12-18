<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SitemapService
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    /**
     * Generate and cache the dynamic XML sitemap.
     */
    public function generateXml(): string
    {
        return Cache::remember('sitemap_xml_cache', now()->addHours(6), function (): string {
            $settings = $this->settings->keyValueMap();
            $includePages = ($settings['seo_sitemap_pages'] ?? '1') !== '0';
            $includeProjects = ($settings['seo_sitemap_projects'] ?? '1') !== '0';
            $includePosts = ($settings['seo_sitemap_posts'] ?? '1') !== '0';
            $includeProducts = ($settings['seo_sitemap_products'] ?? '0') === '1';

            $urls = [];

            if ($includePages) {
                $pagesBySlug = Page::query()
                    ->where('is_published', true)
                    ->where(function ($query): void {
                        $query->where('allow_indexing', true)->orWhereNull('allow_indexing');
                    })
                    ->get()
                    ->keyBy('slug');

                $staticRoutes = [
                    ['slug' => 'home', 'url' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
                    ['slug' => 'about', 'url' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                    ['slug' => 'services', 'url' => route('services'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                    ['slug' => 'projects', 'url' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                    ['slug' => 'blog', 'url' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                    ['slug' => 'shop', 'url' => route('shop'), 'priority' => '0.7', 'changefreq' => 'weekly'],
                    ['slug' => 'hire-me', 'url' => route('hire-me'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ];

                foreach ($staticRoutes as $entry) {
                    $page = $pagesBySlug->get($entry['slug']);
                    $loc = ! empty($page?->canonical_url) ? (string) $page->canonical_url : $entry['url'];

                    if ($entry['slug'] === 'shop' && ! $includeProducts && $page === null) {
                        continue;
                    }

                    $urls[] = [
                        'loc' => $loc,
                        'lastmod' => ($page?->updated_at ?? Carbon::now())->toAtomString(),
                        'changefreq' => $entry['changefreq'],
                        'priority' => $entry['priority'],
                    ];
                }
            }

            // Active services anchor URLs (canonical service section on /services)
            $services = Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'updated_at']);

            if ($services->isNotEmpty() && ! collect($urls)->contains(fn (array $u): bool => $u['loc'] === route('services'))) {
                $urls[] = [
                    'loc' => route('services'),
                    'lastmod' => ($services->max('updated_at') ?? Carbon::now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];
            }

            if ($includeProjects) {
                Project::query()
                    ->where('status', 'published')
                    ->where(function ($query): void {
                        $query->where('allow_indexing', true)->orWhereNull('allow_indexing');
                    })
                    ->orderBy('sort_order')
                    ->get(['slug', 'canonical_url', 'updated_at'])
                    ->each(function (Project $project) use (&$urls): void {
                        $urls[] = [
                            'loc' => ! empty($project->canonical_url) ? $project->canonical_url : route('projects.show', $project->slug),
                            'lastmod' => ($project->updated_at ?? Carbon::now())->toAtomString(),
                            'changefreq' => 'monthly',
                            'priority' => '0.8',
                        ];
                    });
            }

            if ($includePosts) {
                Post::query()
                    ->where('status', 'published')
                    ->where(function ($query): void {
                        $query->where('allow_indexing', true)->orWhereNull('allow_indexing');
                    })
                    ->orderByDesc('published_at')
                    ->get(['slug', 'canonical_url', 'updated_at', 'published_at'])
                    ->each(function (Post $post) use (&$urls): void {
                        $lastmod = $post->updated_at ?? $post->published_at ?? Carbon::now();
                        $urls[] = [
                            'loc' => ! empty($post->canonical_url) ? $post->canonical_url : route('blog.show', $post->slug),
                            'lastmod' => $lastmod->toAtomString(),
                            'changefreq' => 'monthly',
                            'priority' => '0.7',
                        ];
                    });
            }

            return $this->renderXml($urls);
        });
    }

    /**
     * Build the dynamic robots.txt content ensuring protected paths stay disallowed.
     */
    public function robotsTxt(): string
    {
        $settings = $this->settings->keyValueMap();
        $sitemapUrl = url('/sitemap.xml');
        $custom = trim((string) ($settings['seo_robots_txt'] ?? ''));

        if ($custom === '') {
            return implode("\n", [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                'Disallow: /login',
                'Disallow: /api',
                'Disallow: /storage/private',
                '',
                'Sitemap: '.$sitemapUrl,
            ])."\n";
        }

        $lines = preg_split('/\r?\n/', $custom) ?: [];
        $requiredDisallows = ['/admin', '/login', '/api', '/storage/private'];

        foreach ($requiredDisallows as $path) {
            $alreadyCovered = collect($lines)->contains(function (string $line) use ($path): bool {
                $normalized = strtolower(trim($line));

                return str_starts_with($normalized, 'disallow:')
                    && str_contains($normalized, strtolower($path));
            });

            if (! $alreadyCovered) {
                $lines[] = 'Disallow: '.$path;
            }
        }

        $hasSitemap = collect($lines)->contains(
            fn (string $line): bool => str_starts_with(strtolower(trim($line)), 'sitemap:')
        );

        if (! $hasSitemap) {
            $lines[] = '';
            $lines[] = 'Sitemap: '.$sitemapUrl;
        }

        return implode("\n", $lines)."\n";
    }

    /**
     * @param  array<int, array{loc: string, lastmod: string, changefreq: string, priority: string}>  $urls
     */
    private function renderXml(array $urls): string
    {
        $escape = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $item) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>'.$escape($item['loc']).'</loc>';
            $xml[] = '    <lastmod>'.$escape($item['lastmod']).'</lastmod>';
            $xml[] = '    <changefreq>'.$escape($item['changefreq']).'</changefreq>';
            $xml[] = '    <priority>'.$escape($item['priority']).'</priority>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml)."\n";
    }
}
