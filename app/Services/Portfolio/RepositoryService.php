<?php

declare(strict_types=1);

namespace App\Services\Portfolio;

use App\Models\GithubRepo;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use App\Services\System\SettingService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RepositoryService
{
    use InvalidatesPortfolioCache;

    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly SettingService $settings,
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

    public function syncFromGithub(string $username): Collection
    {
        $response = Http::timeout(10)
            ->withHeaders([
                'Accept' => 'application/vnd.github+json',
                'User-Agent' => 'khayrul-portfolio-admin',
            ])
            ->get("https://api.github.com/users/{$username}/repos", [
                'sort' => 'updated',
                'per_page' => 12,
                'type' => 'owner',
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Unable to fetch repositories from GitHub for @'.$username.'.');
        }

        $items = $response->json();
        if (! is_array($items)) {
            return $this->list();
        }

        $colors = [
            'PHP' => '#777bb4',
            'JavaScript' => '#f1e05a',
            'TypeScript' => '#3178c6',
            'Vue' => '#42b883',
            'Shell' => '#89e051',
            'HTML' => '#e34c26',
            'CSS' => '#563d7c',
            'Blade' => '#ff2d20',
            'Python' => '#3572A5',
        ];

        return DB::transaction(function () use ($items, $username, $colors): Collection {
            $this->settings->updateMany(['github_username' => $username]);

            foreach ($items as $idx => $item) {
                if (! is_array($item) || empty($item['name']) || ! empty($item['fork'])) {
                    continue;
                }

                $lang = $item['language'] ?? null;
                $existing = GithubRepo::query()->where('name', (string) $item['name'])->first();

                GithubRepo::updateOrCreate(
                    ['name' => (string) $item['name']],
                    [
                        'description' => $item['description'] ?? ($existing?->description ?? ''),
                        'language' => $lang,
                        'language_color' => $lang ? ($colors[$lang] ?? ($existing?->language_color ?? '#c6f432')) : '#c6f432',
                        'stars' => (int) ($item['stargazers_count'] ?? 0),
                        'forks' => (int) ($item['forks_count'] ?? 0),
                        'repo_url' => (string) ($item['html_url'] ?? ''),
                        'is_featured' => $existing ? $existing->is_featured : ($idx < 6),
                        'is_visible' => $existing ? $existing->is_visible : ($idx < 6),
                        'sort_order' => $existing?->sort_order ?? ($idx + 1),
                        'repo_updated_at' => ! empty($item['pushed_at']) ? Carbon::parse((string) $item['pushed_at']) : now(),
                    ]
                );
            }

            $this->activityLogs->record('Synced GitHub repos', "@{$username}", 'fa-brands fa-github', 'lime');
            $this->invalidatePortfolioCache();

            return $this->list();
        });
    }
}
