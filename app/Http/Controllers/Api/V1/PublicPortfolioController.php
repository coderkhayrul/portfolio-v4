<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicPortfolioController extends Controller
{
    /**
     * Health check for API v1.
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'version' => 'v1',
        ]);
    }

    /**
     * Return placeholder response for public endpoints until domain services are wired.
     */
    public function endpoint(Request $request, string $resource = 'portfolio'): JsonResponse
    {
        return response()->json([
            'status' => 'pending',
            'resource' => $resource,
            'message' => 'Endpoint registered; domain service pending.',
        ]);
    }
}
