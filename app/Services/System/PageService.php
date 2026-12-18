<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PageService
{
    use InvalidatesPortfolioCache;

    public const string HEADER_CACHE_KEY = 'header_menu_cache';

    public const string FOOTER_CACHE_KEY = 'footer_menu_cache';

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly ?MediaService $media = null,
    ) {}

    public function all(): Collection
    {
        return Page::query()
            ->orderBy('header_order')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Cached header navigation items ordered by header_order ASC.
     *
     * @return Collection<int, Page>
     */
    public function getHeaderMenu(): Collection
    {
        $rows = Cache::remember(self::HEADER_CACHE_KEY, now()->addHours(6), function (): array {
            return Page::query()
                ->where('is_active', true)
                ->where('show_in_header', true)
                ->orderBy('header_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Page $p): array => $p->getAttributes())
                ->all();
        });

        return Page::hydrate(is_array($rows) ? $rows : []);
    }

    /**
     * Cached footer navigation items ordered by header_order ASC.
     *
     * @return Collection<int, Page>
     */
    public function getFooterMenu(): Collection
    {
        $rows = Cache::remember(self::FOOTER_CACHE_KEY, now()->addHours(6), function (): array {
            return Page::query()
                ->where('is_active', true)
                ->where('show_in_footer', true)
                ->orderBy('header_order')
                ->orderBy('id')
                ->get()
                ->map(fn (Page $p): array => $p->getAttributes())
                ->all();
        });

        return Page::hydrate(is_array($rows) ? $rows : []);
    }

    public function findBySlug(string $slug): Page
    {
        return Page::query()->where('slug', $slug)->firstOrFail();
    }

    public function getBySlug(string $slug): Page
    {
        try {
            if (! Schema::hasTable('pages')) {
                return new Page(['slug' => $slug, 'title' => ucfirst($slug), 'is_active' => true]);
            }

            $attrs = Cache::remember("page_slug_{$slug}", now()->addHours(6), function () use ($slug): ?array {
                $page = Page::query()->where('slug', $slug)->first();

                return $page?->getAttributes();
            });

            if (is_array($attrs)) {
                return (new Page())->newFromBuilder($attrs);
            }
        } catch (\Throwable) {
            // Fall through to safe fallback
        }

        return new Page([
            'slug' => $slug,
            'title' => ucfirst($slug),
            'is_active' => true,
            'allow_indexing' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $ogImage = null): Page
    {
        return $this->createCustomPage($data, $ogImage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCustomPage(array $data, ?UploadedFile $ogImage = null): Page
    {
        return DB::transaction(function () use ($data, $ogImage): Page {
            $slug = ! empty($data['slug']) ? Str::slug((string) $data['slug']) : Str::slug((string) $data['title']);
            $data['slug'] = $slug;
            $data['menu_label'] = ! empty($data['menu_label']) ? (string) $data['menu_label'] : (string) $data['title'];
            $data['route_url'] = ! empty($data['route_url']) ? (string) $data['route_url'] : '/page/'.$slug;
            $data['template'] ??= 'custom';
            $data['icon'] ??= 'fa-solid fa-file-lines';
            $data['is_system_page'] = false;
            $data['is_active'] = (bool) ($data['is_active'] ?? true);
            $data['is_published'] = $data['is_active'];
            $data['show_in_header'] = (bool) ($data['show_in_header'] ?? false);
            $data['show_in_footer'] = (bool) ($data['show_in_footer'] ?? true);
            $data['header_order'] = (int) ($data['header_order'] ?? ((int) Page::query()->max('header_order') + 1));

            if ($ogImage instanceof UploadedFile && $this->media !== null) {
                $uploaded = $this->media->upload($ogImage, $data['title'].' OG image', 'pages', 'SEO');
                $data['og_image'] = $uploaded->file_path;
            }

            $page = Page::create($data);

            $this->activityLogs->record('Created page', $page->title, 'fa-solid fa-file-circle-plus', 'lime');
            $this->flushPageCaches($page->slug);

            return $page;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Page $page, array $data, ?UploadedFile $ogImage = null): Page
    {
        return $this->updatePage($page, $data, $ogImage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePage(Page $page, array $data, ?UploadedFile $ogImage = null): Page
    {
        return DB::transaction(function () use ($page, $data, $ogImage): Page {
            $oldSlug = $page->slug;

            if ($ogImage instanceof UploadedFile && $this->media !== null) {
                $uploaded = $this->media->upload($ogImage, $page->title.' OG image', 'pages', 'SEO');
                $data['og_image'] = $uploaded->file_path;
            }

            if (array_key_exists('is_active', $data)) {
                $data['is_published'] = (bool) $data['is_active'];
            }

            if ($page->is_system_page) {
                unset($data['slug'], $data['is_system_page']);
            }

            $page->update($data);

            $this->activityLogs->record('Updated page', $page->title, 'fa-solid fa-file-lines', 'sky');
            $this->flushPageCaches($oldSlug);
            $this->flushPageCaches($page->slug);

            return $page->refresh();
        });
    }

    public function toggleField(Page $page, string $field): Page
    {
        abort_unless(in_array($field, ['is_active', 'show_in_header', 'show_in_footer'], true), 422, 'Invalid toggle field.');

        return DB::transaction(function () use ($page, $field): Page {
            $next = ! (bool) $page->{$field};
            $updates = [$field => $next];

            if ($field === 'is_active') {
                $updates['is_published'] = $next;
            }

            $page->update($updates);

            $this->activityLogs->record('Toggled page setting', "{$page->title} ({$field})", 'fa-solid fa-toggle-on', 'amber');
            $this->flushPageCaches($page->slug);

            return $page->refresh();
        });
    }

    /**
     * @param  array<int, int|string>  $orderedIds
     */
    public function reorderHeaderMenu(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds): void {
            foreach (array_values($orderedIds) as $index => $id) {
                Page::query()->whereKey((int) $id)->update([
                    'header_order' => $index + 1,
                    'sort_order' => $index + 1,
                ]);
            }

            $this->activityLogs->record('Reordered header menu', count($orderedIds).' items updated', 'fa-solid fa-grip-vertical', 'lime');
            $this->flushPageCaches();
        });
    }

    public function delete(Page $page): void
    {
        abort_if($page->is_system_page, 403, 'System pages cannot be deleted.');

        DB::transaction(function () use ($page): void {
            $title = $page->title;
            $slug = $page->slug;
            $page->delete();

            $this->activityLogs->record('Deleted page', $title, 'fa-regular fa-trash-can', 'rose');
            $this->flushPageCaches($slug);
        });
    }

    public function flushPageCaches(?string $slug = null): void
    {
        $this->invalidatePortfolioCache();
        Cache::forget(self::HEADER_CACHE_KEY);
        Cache::forget(self::FOOTER_CACHE_KEY);

        if ($slug !== null && $slug !== '') {
            Cache::forget("page_slug_{$slug}");
        }
    }
}
