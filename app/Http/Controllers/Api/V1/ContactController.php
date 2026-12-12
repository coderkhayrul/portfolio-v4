<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreContactMessageRequest;
use App\Http\Resources\V1\MessageResource;
use App\Services\Engagement\MessageService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(
        private readonly MessageService $messages,
    ) {}

    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $file = $request->file('attachment') ?? $request->file('brief');

        $message = $this->messages->submit(
            $request->validated(),
            $request->ip(),
            $request->userAgent(),
            $file
        );

        return response()->json([
            'message' => 'Thanks! Your message has been sent. I\'ll reply within 24 hours.',
            'data' => new MessageResource($message),
        ], 201);
    }
}
