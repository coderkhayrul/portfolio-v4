<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IssueTokenRequest;
use App\Services\System\ApiTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthTokenController extends Controller
{
    public function __construct(
        private readonly ApiTokenService $apiTokenService,
    ) {}

    /**
     * Issue a Sanctum Bearer token for Mobile/Vue API clients.
     */
    public function store(IssueTokenRequest $request): JsonResponse
    {
        $payload = $this->apiTokenService->issueToken($request->validated());

        return response()->json($payload);
    }

    /**
     * Revoke the authenticated client's current Sanctum token.
     */
    public function destroy(Request $request): JsonResponse
    {
        $this->apiTokenService->revokeCurrentToken($request->user());

        return response()->json([
            'message' => 'Token revoked.',
        ]);
    }
}
