<?php

declare(strict_types=1);

namespace App\Services\Engagement;

use App\Models\Comment;
use App\Models\DigitalProduct;
use App\Models\Experience;
use App\Models\GithubRepo;
use App\Models\Media;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Subscriber;
use App\Services\System\ActivityLogService;
use App\Services\System\SettingService;
use Illuminate\Support\Facades\Cache;

class AnalyticsService
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * Build the cached public home payload for API and web rendering.
     *
     * @return array<string, mixed>
     */
    public function homePortfolioPayload(): array
    {
        return Cache::remember('portfolio_home_cache', now()->addHours(2), function (): array {
            return [
                'settings' => $this->settings->keyValueMap(),
                'pages' => Page::query()->where('is_published', true)->get()->keyBy('slug'),
                'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get(),
                'skills' => Skill::query()->orderBy('sort_order')->get(),
                'experiences' => Experience::query()->orderByDesc('is_current')->orderBy('sort_order')->get(),
                'flagship_project' => Project::query()->with(['category', 'tags'])->where('status', 'published')->where('is_flagship', true)->first(),
                'projects' => Project::query()->with(['category', 'tags'])->where('status', 'published')->where('is_flagship', false)->orderBy('sort_order')->limit(6)->get(),
                'project_categories' => \App\Models\Category::query()->where('type', 'project')->orderBy('id')->get(),
                'repositories' => GithubRepo::query()->where('is_featured', true)->orderBy('sort_order')->get(),
                'products' => DigitalProduct::query()->orderBy('sort_order')->get(),
                'posts' => Post::query()->with(['category', 'tags'])->where('status', 'published')->latest('published_at')->limit(3)->get(),
            ];
        });
    }

    /**
     * Build admin dashboard KPIs, recent lists, content counts, and activity timeline.
     *
     * @return array<string, mixed>
     */
    public function adminDashboard(): array
    {
        $settings = $this->settings->keyValueMap();

        $totalPostViews = (int) Post::query()->sum('views_count');
        $unreadMessages = Message::query()->where('is_read', false)->count();
        $totalMessages = Message::query()->count();
        $publishedPosts = Post::query()->where('status', 'published')->count();
        $draftPosts = Post::query()->where('status', '!=', 'published')->count();
        $totalPosts = Post::query()->count();
        $totalProjects = Project::query()->count();
        $pendingComments = Comment::query()->where('is_approved', false)->count();

        $hasCv = ! empty($settings['cv_path']);
        $hasGithub = ! empty($settings['github_username']);
        $completedChecklist = 3 + ($hasCv ? 1 : 0) + ($hasGithub ? 1 : 0);

        return [
            'kpis' => [
                'total_visits' => max(24580, $totalPostViews),
                'unread_messages' => $unreadMessages,
                'total_messages' => $totalMessages,
                'published_posts' => $publishedPosts,
                'draft_posts' => $draftPosts,
                'total_posts' => $totalPosts,
                'total_projects' => $totalProjects,
                'pending_comments' => $pendingComments,
                'active_subscribers' => Subscriber::query()->where('is_active', true)->count(),
            ],
            'counts' => [
                'services' => Service::query()->count(),
                'projects' => $totalProjects,
                'posts' => $totalPosts,
                'experiences' => Experience::query()->count(),
                'skills' => Skill::query()->count(),
                'repositories' => GithubRepo::query()->count(),
                'products' => DigitalProduct::query()->count(),
                'media' => Media::query()->count(),
            ],
            'checklist' => [
                'percentage' => (int) round(($completedChecklist / 5) * 100),
                'has_cv' => $hasCv,
                'has_github' => $hasGithub,
            ],
            'recent_messages' => Message::query()->latest()->limit(5)->get(),
            'recent_posts' => Post::query()->with('category')->latest()->limit(5)->get(),
            'recent_activity' => $this->activityLogs->latest(6),
        ];
    }

    /**
     * Lightweight badge counts for the admin sidebar and notifications.
     *
     * @return array{unread_messages: int, pending_comments: int}
     */
    public function sidebarBadges(): array
    {
        return [
            'unread_messages' => Message::query()->where('is_read', false)->count(),
            'pending_comments' => Comment::query()->where('is_approved', false)->count(),
        ];
    }
}
