<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreHireInquiryRequest;
use App\Http\Resources\V1\HireInquiryResource;
use App\Services\Hire\HireInquiryService;
use App\Services\Hire\HireService;
use Illuminate\Http\JsonResponse;

class HireMeController extends Controller
{
    public function __construct(
        private readonly HireService $hire,
        private readonly HireInquiryService $inquiries,
    ) {}

    public function show(): JsonResponse
    {
        return response()->json([
            'data' => $this->hire->publicPayload(),
        ]);
    }

    public function store(StoreHireInquiryRequest $request): JsonResponse
    {
        $inquiry = $this->inquiries->submit(
            $request->validated(),
            $request,
            $request->file('attachment')
        );

        return response()->json([
            'message' => 'Thanks! Your project brief has been received. I will respond within 24 hours.',
            'data' => new HireInquiryResource($inquiry),
        ], 201);
    }
}
