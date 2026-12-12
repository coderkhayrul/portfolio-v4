<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\ImportSubscribersRequest;
use App\Http\Requests\V1\Admin\SendNewsletterCampaignRequest;
use App\Http\Requests\V1\Admin\StoreSubscriberRequest;
use App\Http\Requests\V1\Admin\UpdateSubscriberRequest;
use App\Http\Resources\V1\NewsletterCampaignResource;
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
        return SubscriberResource::collection(
            $this->newsletter->paginate(
                $request->integer('per_page', 20),
                $request->only(['status', 'search'])
            )
        );
    }

    public function store(StoreSubscriberRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $subscriber = $this->newsletter->subscribe(
            (string) $validated['email'],
            [
                'name' => $validated['name'] ?? null,
                'source' => $validated['source'] ?? 'Manual',
            ]
        );

        return (new SubscriberResource($subscriber))->response()->setStatusCode(201);
    }

    public function show(Subscriber $subscriber): SubscriberResource
    {
        return new SubscriberResource($subscriber);
    }

    public function update(UpdateSubscriberRequest $request, Subscriber $subscriber): SubscriberResource
    {
        return new SubscriberResource($this->newsletter->update($subscriber, $request->validated()));
    }

    public function import(ImportSubscribersRequest $request): JsonResponse
    {
        $count = $this->newsletter->importCsv($request->file('file'));

        return response()->json(['message' => "{$count} subscribers imported."]);
    }

    public function sendCampaign(SendNewsletterCampaignRequest $request): JsonResponse
    {
        $campaign = $this->newsletter->createCampaign($request->validated());

        return (new NewsletterCampaignResource($campaign))->response()->setStatusCode(201);
    }

    public function destroy(Subscriber $subscriber): JsonResponse
    {
        $this->newsletter->delete($subscriber);

        return response()->json(['message' => 'Subscriber removed.']);
    }
}
