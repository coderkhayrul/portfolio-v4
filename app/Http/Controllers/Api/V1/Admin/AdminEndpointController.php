<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminEndpointController extends Controller
{
    /**
     * Handle authenticated admin API v1 endpoints until domain CRUD services are wired.
     */
    public function handle(Request $request, string $resource = 'dashboard'): JsonResponse
    {
        return response()->json([
            'status' => 'pending',
            'resource' => $resource,
            'message' => 'Authenticated admin endpoint registered.',
        ]);
    }
}
