<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Blog\PostService;
use App\Services\Engagement\AnalyticsService;
use App\Services\Engagement\MessageService;
use App\Services\System\ActivityLogService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
        private readonly MessageService $messages,
        private readonly PostService $posts,
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * Render the Admin Dashboard backed by real database metrics.
     */
    public function index(): View
    {
        $dashboard = $this->analytics->adminDashboard();
        $recentMessages = $this->messages->paginate(null, 5)->items();
        $recentPosts = $this->posts->paginate([], 5)->items();
        $recentActivity = $this->activityLogs->latest(6);

        return view('admin.dashboard', [
            'kpis' => $dashboard['kpis'],
            'counts' => $dashboard['counts'],
            'checklist' => $dashboard['checklist'],
            'visitSeries' => $dashboard['visit_series'],
            'categoryBreakdown' => $dashboard['category_breakdown'],
            'trafficSources' => $dashboard['traffic_sources'] ?? [],
            'deviceBreakdown' => $dashboard['device_breakdown'] ?? [],
            'topPages' => $dashboard['top_pages'] ?? [],
            'topPosts' => $dashboard['top_posts'],
            'recentEvents' => $dashboard['recent_events'] ?? collect(),
            'hasLiveTracking' => $dashboard['has_live_tracking'] ?? false,
            'recentMessages' => $recentMessages,
            'recentPosts' => $recentPosts,
            'recentActivity' => $recentActivity,
        ]);
    }
}
