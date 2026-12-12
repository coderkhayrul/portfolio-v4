<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ActivityLogResource;
use App\Http\Resources\V1\MessageResource;
use App\Http\Resources\V1\PostResource;
use App\Services\Engagement\AnalyticsService;
use App\Services\System\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function index(): JsonResponse
    {
        $dashboard = $this->analytics->adminDashboard();

        return response()->json([
            'kpis' => $dashboard['kpis'],
            'counts' => $dashboard['counts'],
            'checklist' => $dashboard['checklist'],
            'visit_series' => $dashboard['visit_series'],
            'category_breakdown' => $dashboard['category_breakdown'],
            'top_posts' => $dashboard['top_posts'],
            'recent_messages' => MessageResource::collection($dashboard['recent_messages']),
            'recent_posts' => PostResource::collection($dashboard['recent_posts']),
            'recent_activity' => ActivityLogResource::collection($dashboard['recent_activity']),
        ]);
    }

    public function activityLogs(Request $request): AnonymousResourceCollection
    {
        return ActivityLogResource::collection(
            $this->activityLogs->paginate($request->integer('per_page', 20))
        );
    }
}
