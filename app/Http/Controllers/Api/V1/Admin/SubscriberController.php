<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\SubscriberResource;
use App\Models\Subscriber;
use App\Services\Blog\NewsletterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubscriberController extends Controller
{
    public function __construct(
        private readonly NewsletterService $newsletter,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return SubscriberResource::collection($this->newsletter->paginate($request->integer('per_page', 20)));
    }

    public function show(Subscriber $subscriber): SubscriberResource
    {
        return new SubscriberResource($subscriber);
    }

    public function destroy(Subscriber $subscriber): JsonResponse
    {
        $this->newsletter->delete($subscriber);

        return response()->json(['message' => 'Subscriber removed.']);
    }
}
