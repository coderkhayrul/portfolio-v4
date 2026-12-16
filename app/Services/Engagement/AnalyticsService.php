<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\DigitalProduct;
use App\Models\Experience;
use App\Models\Faq;
use App\Models\GithubRepo;
use App\Models\Media;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Skill;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Services\System\ActivityLogService;
use App\Services\System\SettingService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AnalyticsService
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * Build the cached public home payload for API and web rendering.
     * Caches raw scalar/array attributes only (compatible with Laravel's serializable_classes = false)
     * and hydrates Eloquent models and collections in memory.
     *
     * @return array<string, mixed>
     */
    public function homePortfolioPayload(): array
    {
        $cached = Cache::remember('portfolio_home_cache', now()->addHours(2), function (): array {
            $serializeProject = static fn (Project $project): array => [
                'attributes' => $project->getAttributes(),
                'category' => $project->category?->getAttributes(),
                'tags' => $project->tags->map(fn ($tag): array => $tag->getAttributes())->all(),
            ];

            $serializePost = static fn (Post $post): array => [
                'attributes' => $post->getAttributes(),
                'category' => $post->category?->getAttributes(),
                'tags' => $post->tags->map(fn ($tag): array => $tag->getAttributes())->all(),
            ];

            $flagship = Project::query()
                ->with(['category', 'tags'])
                ->where('status', 'published')
                ->where('is_flagship', true)
                ->first();

            return [
                'schema_v' => 2,
                'pages' => Page::query()->where('is_published', true)->get()->map(fn (Page $p): array => $p->getAttributes())->all(),
                'services' => Service::query()->where('is_active', true)->where(fn ($q) => $q->where('show_home', true)->orWhereNull('show_home'))->orderBy('sort_order')->get()->map(fn (Service $s): array => $s->getAttributes())->all(),
                'skills' => Skill::query()->orderBy('sort_order')->orderBy('id')->get()->map(fn (Skill $s): array => $s->getAttributes())->all(),
                'experiences' => Experience::query()->orderByDesc('is_current')->orderBy('sort_order')->orderBy('id')->get()->map(fn (Experience $e): array => $e->getAttributes())->all(),
                'flagship_project' => $flagship ? $serializeProject($flagship) : null,
                'projects' => Project::query()->with(['category', 'tags'])->where('status', 'published')->where('is_flagship', false)->where(fn ($q) => $q->where('show_home', true)->orWhereNull('show_home'))->orderBy('sort_order')->limit(6)->get()->map($serializeProject)->all(),
                'project_categories' => Category::query()->where('type', 'project')->orderBy('sort_order')->orderBy('id')->get()->map(fn (Category $c): array => $c->getAttributes())->all(),
                'repositories' => GithubRepo::query()->where('is_visible', true)->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get()->map(fn (GithubRepo $r): array => $r->getAttributes())->all(),
                'products' => DigitalProduct::query()->orderBy('sort_order')->orderBy('id')->get()->map(fn (DigitalProduct $d): array => $d->getAttributes())->all(),
                'posts' => Post::query()->with(['category', 'tags'])->where('status', 'published')->latest('published_at')->limit(3)->get()->map($serializePost)->all(),
            ];
        });

        // Recover gracefully if an older object-serialized cache entry existed before schema_v=2
        if (! is_array($cached) || ($cached['schema_v'] ?? null) !== 2) {
            Cache::forget('portfolio_home_cache');

            return $this->homePortfolioPayload();
        }

        $hydrateProject = static function (array $row): Project {
            $project = (new Project())->newFromBuilder($row['attributes']);
            $project->setRelation('category', ! empty($row['category']) ? (new Category())->newFromBuilder($row['category']) : null);
            $project->setRelation('tags', Tag::hydrate($row['tags'] ?? []));

            return $project;
        };

        $hydratePost = static function (array $row): Post {
            $post = (new Post())->newFromBuilder($row['attributes']);
            $post->setRelation('category', ! empty($row['category']) ? (new Category())->newFromBuilder($row['category']) : null);
            $post->setRelation('tags', Tag::hydrate($row['tags'] ?? []));

            return $post;
        };

        return [
            'settings' => $this->settings->keyValueMap(),
            'pages' => Page::hydrate($cached['pages'])->keyBy('slug'),
            'services' => Service::hydrate($cached['services']),
            'skills' => Skill::hydrate($cached['skills']),
            'experiences' => Experience::hydrate($cached['experiences']),
            'flagship_project' => ! empty($cached['flagship_project']) ? $hydrateProject($cached['flagship_project']) : null,
            'projects' => new EloquentCollection(array_map($hydrateProject, $cached['projects'])),
            'project_categories' => Category::hydrate($cached['project_categories']),
            'repositories' => GithubRepo::hydrate($cached['repositories']),
            'products' => DigitalProduct::hydrate($cached['products']),
            'posts' => new EloquentCollection(array_map($hydratePost, $cached['posts'])),
        ];
    }

    /**
     * Build admin dashboard KPIs, charts, inquiry breakdown, checklist, and recent lists.
     *
     * @return array<string, mixed>
     */
    public function adminDashboard(): array
    {
        $settings = $this->settings->keyValueMap();

        $totalPostViews = (int) Post::query()->sum('views_count');
        $unreadMessages = Message::query()->where('is_read', false)->where('folder', '!=', 'trash')->count();
        $totalMessages = Message::query()->where('folder', '!=', 'trash')->count();
        $publishedPosts = Post::query()->where('status', 'published')->count();
        $draftPosts = Post::query()->where('status', '!=', 'published')->count();
        $totalPosts = Post::query()->count();
        $totalProjects = Project::query()->count();
        $publishedProjects = Project::query()->where('status', 'published')->count();
        $pendingComments = Comment::query()->where('is_approved', false)->where('status', '!=', 'trash')->count();
        $activeSubscribers = Subscriber::query()->where('is_active', true)->count();

        // Setup checklist checks backed by real database state
        $hasProfile = ! empty($settings['owner_name']) || ! empty($settings['bio']);
        $servicesCount = Service::query()->count();
        $servicesPriced = $servicesCount > 0
            && Service::query()
                ->where('is_active', true)
                ->whereNull('price')
                ->where(function ($q): void {
                    $q->whereNull('price_label')->orWhere('price_label', '');
                })
                ->count() === 0;
        $pagesCount = Page::query()->count();
        $pagesHaveSeo = $pagesCount > 0
            && Page::query()
                ->where('is_published', true)
                ->where(function ($q): void {
                    $q->whereNull('meta_title')->orWhere('meta_title', '');
                })
                ->count() === 0;
        $hasCv = ! empty($settings['cv_path']);
        $hasGithub = ! empty($settings['github_username']);

        $completedChecklist = ($hasProfile ? 1 : 0)
            + ($servicesPriced ? 1 : 0)
            + ($pagesHaveSeo ? 1 : 0)
            + ($hasCv ? 1 : 0)
            + ($hasGithub ? 1 : 0);

        return [
            'kpis' => [
                'total_visits' => $totalPostViews,
                'unread_messages' => $unreadMessages,
                'total_messages' => $totalMessages,
                'published_posts' => $publishedPosts,
                'draft_posts' => $draftPosts,
                'total_posts' => $totalPosts,
                'total_projects' => $totalProjects,
                'published_projects' => $publishedProjects,
                'pending_comments' => $pendingComments,
                'active_subscribers' => $activeSubscribers,
            ],
            'counts' => [
                'services' => $servicesCount,
                'projects' => $totalProjects,
                'posts' => $totalPosts,
                'experiences' => Experience::query()->count(),
                'skills' => Skill::query()->count(),
                'repositories' => GithubRepo::query()->count(),
                'products' => DigitalProduct::query()->count(),
                'media' => Media::query()->count(),
                'plans' => ServicePlan::query()->count(),
                'faqs' => Faq::query()->count(),
            ],
            'checklist' => [
                'percentage' => (int) round(($completedChecklist / 5) * 100),
                'has_profile' => $hasProfile,
                'services_priced' => $servicesPriced,
                'pages_seo' => $pagesHaveSeo,
                'has_cv' => $hasCv,
                'has_github' => $hasGithub,
            ],
            'visit_series' => $this->buildVisitAndActivitySeries(),
            'category_breakdown' => $this->buildCategoryTrafficBreakdown(),
            'top_posts' => $this->buildTopPosts(),
            'recent_messages' => Message::query()->where('folder', '!=', 'trash')->latest()->limit(5)->get(),
            'recent_posts' => Post::query()->with('category')->latest()->limit(5)->get(),
            'recent_activity' => $this->activityLogs->latest(6),
        ];
    }

    /**
     * Lightweight badge counts & recent notification items for the admin layout.
     *
     * @return array<string, mixed>
     */
    public function sidebarBadges(): array
    {
        $unreadMessages = Message::query()->where('is_read', false)->where('folder', '!=', 'trash')->count();
        $pendingComments = Comment::query()->where('is_approved', false)->where('status', '!=', 'trash')->count();

        $notifications = collect();

        Message::query()
            ->where('is_read', false)
            ->where('folder', '!=', 'trash')
            ->latest()
            ->limit(2)
            ->get()
            ->each(function (Message $msg) use ($notifications): void {
                $notifications->push([
                    'title' => 'New message from '.$msg->name,
                    'time' => $msg->created_at?->diffForHumans(short: true) ?? 'Recently',
                    'icon' => 'fa-solid fa-envelope',
                    'tone' => 'lime',
                    'url' => route('admin.messages.index'),
                    'unread' => true,
                    'timestamp' => $msg->created_at?->timestamp ?? 0,
                ]);
            });

        Comment::query()
            ->with('post:id,title')
            ->where('is_approved', false)
            ->where('status', '!=', 'trash')
            ->latest()
            ->limit(2)
            ->get()
            ->each(function (Comment $comment) use ($notifications): void {
                $postTitle = Str::limit((string) ($comment->post?->title ?? 'Blog Post'), 24);
                $notifications->push([
                    'title' => 'Pending comment on "'.$postTitle.'"',
                    'time' => $comment->created_at?->diffForHumans(short: true) ?? 'Recently',
                    'icon' => 'fa-solid fa-comment',
                    'tone' => 'sky',
                    'url' => route('admin.comments.index'),
                    'unread' => true,
                    'timestamp' => $comment->created_at?->timestamp ?? 0,
                ]);
            });

        Subscriber::query()
            ->where('is_active', true)
            ->latest()
            ->limit(1)
            ->get()
            ->each(function (Subscriber $sub) use ($notifications): void {
                $notifications->push([
                    'title' => 'Subscriber: '.$sub->email,
                    'time' => $sub->created_at?->diffForHumans(short: true) ?? 'Recently',
                    'icon' => 'fa-solid fa-user-plus',
                    'tone' => 'violet',
                    'url' => route('admin.subscribers.index'),
                    'unread' => false,
                    'timestamp' => $sub->created_at?->timestamp ?? 0,
                ]);
            });

        return [
            'unread_messages' => $unreadMessages,
            'pending_comments' => $pendingComments,
            'notifications' => $notifications->sortByDesc('timestamp')->take(4)->values()->all(),
        ];
    }

    /**
     * Build 7d / 30d / 12m chart buckets derived from stored post views, messages, subscribers & activity logs.
     *
     * @return array<string, array<int, array{label: string, views: int, unique: int}>>
     */
    private function buildVisitAndActivitySeries(): array
    {
        $posts = Post::query()->select(['views_count', 'published_at', 'created_at'])->get();
        $messages = Message::query()->select(['created_at'])->get();
        $subscribers = Subscriber::query()->select(['created_at'])->get();
        $activities = ActivityLog::query()->select(['created_at'])->get();

        $buildDaily = function (int $days, string $format) use ($posts, $messages, $subscribers, $activities): array {
            $points = [];
            for ($i = $days - 1; $i >= 0; $i--) {
                $day = Carbon::today()->subDays($i);
                $key = $day->format('Y-m-d');

                $viewsForDay = (int) $posts
                    ->filter(fn (Post $p): bool => ($p->published_at ?? $p->created_at)?->format('Y-m-d') === $key)
                    ->sum('views_count');

                $engagements = $messages->filter(fn (Message $m): bool => $m->created_at?->format('Y-m-d') === $key)->count()
                    + $subscribers->filter(fn (Subscriber $s): bool => $s->created_at?->format('Y-m-d') === $key)->count()
                    + $activities->filter(fn (ActivityLog $a): bool => $a->created_at?->format('Y-m-d') === $key)->count();

                $total = $viewsForDay + $engagements;
                $points[] = [
                    'label' => $day->format($format),
                    'views' => $total,
                    'unique' => $viewsForDay > 0 ? (int) round($viewsForDay * 0.72) + $engagements : $engagements,
                ];
            }

            return $points;
        };

        $monthly = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');

            $viewsForMonth = (int) $posts
                ->filter(fn (Post $p): bool => ($p->published_at ?? $p->created_at)?->format('Y-m') === $key)
                ->sum('views_count');

            $engagements = $messages->filter(fn (Message $m): bool => $m->created_at?->format('Y-m') === $key)->count()
                + $subscribers->filter(fn (Subscriber $s): bool => $s->created_at?->format('Y-m') === $key)->count();

            $total = $viewsForMonth + $engagements;
            $monthly[] = [
                'label' => $month->format('M'),
                'views' => $total,
                'unique' => $viewsForMonth > 0 ? (int) round($viewsForMonth * 0.72) + $engagements : $engagements,
            ];
        }

        return [
            '7d' => $buildDaily(7, 'D'),
            '30d' => $buildDaily(30, 'd M'),
            '12m' => $monthly,
        ];
    }

    /**
     * Compute category view share for the dashboard donut chart from published blog posts.
     *
     * @return array<int, array{name: string, color: string, views: int, percent: int, offset: float}>
     */
    private function buildCategoryTrafficBreakdown(): array
    {
        $palette = ['#c6f432', '#38bdf8', '#a78bfa', '#f59e0b', '#fb7185'];

        $grouped = Post::query()
            ->with('category:id,name,color')
            ->where('status', 'published')
            ->get()
            ->groupBy(fn (Post $post): string => $post->category?->name ?? 'General')
            ->map(function ($group, string $name): array {
                $first = $group->first();

                return [
                    'name' => $name,
                    'color' => $first?->category?->color ?? '',
                    'views' => (int) $group->sum('views_count'),
                ];
            })
            ->sortByDesc('views')
            ->values()
            ->take(5);

        $totalViews = max(1, (int) $grouped->sum('views'));
        $runningOffset = 25.0;

        return $grouped->map(function (array $row, int $idx) use ($totalViews, $palette, &$runningOffset): array {
            $pct = (int) round(($row['views'] / $totalViews) * 100);
            $offset = $runningOffset;
            $runningOffset -= $pct;

            return [
                'name' => $row['name'],
                'color' => $row['color'] ?: $palette[$idx % count($palette)],
                'views' => $row['views'],
                'percent' => $pct,
                'offset' => $offset,
            ];
        })->all();
    }

    /**
     * Fetch top viewed published posts with normalized progress bar percentages.
     *
     * @return array<int, array{title: string, slug: string, views: int, percent: int}>
     */
    private function buildTopPosts(): array
    {
        $posts = Post::query()
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->limit(5)
            ->get(['title', 'slug', 'views_count']);

        $maxViews = max(1, (int) ($posts->first()?->views_count ?? 1));

        return $posts->map(fn (Post $post): array => [
            'title' => $post->title,
            'slug' => $post->slug,
            'views' => (int) $post->views_count,
            'percent' => max(6, (int) round(($post->views_count / $maxViews) * 100)),
        ])->all();
    }
}
