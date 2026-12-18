<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\TrackEventRequest;
use App\Services\Engagement\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function store(TrackEventRequest $request): JsonResponse
    {
        if (Auth::check()) {
            return response()->json(['tracked' => false, 'reason' => 'admin_ignored']);
        }

        $validated = $request->validated();

        $this->analytics->recordEvent(
            eventName: $validated['event'],
            request: $request,
            path: $validated['path'] ?? null,
            label: $validated['label'] ?? null,
            meta: $validated['meta'] ?? [],
        );

        return response()->json(['tracked' => true], 201);
    }
}
