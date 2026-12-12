<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreNewsletterRequest;
use App\Http\Resources\V1\SubscriberResource;
use App\Services\Blog\NewsletterService;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function __construct(
        private readonly NewsletterService $newsletter,
    ) {}

    public function store(StoreNewsletterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $subscriber = $this->newsletter->subscribe(
            (string) $validated['email'],
            [
                'name' => $validated['name'] ?? null,
                'source' => $validated['source'] ?? 'Footer',
            ]
        );

        return response()->json([
            'message' => 'Subscribed! Thanks for joining.',
            'data' => new SubscriberResource($subscriber),
        ], 201);
    }
}
