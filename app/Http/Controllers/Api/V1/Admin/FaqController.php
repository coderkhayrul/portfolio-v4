<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveFaqRequest;
use App\Http\Resources\V1\FaqResource;
use App\Models\Faq;
use App\Services\Career\ServiceOfferingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FaqController extends Controller
{
    public function __construct(
        private readonly ServiceOfferingService $services,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return FaqResource::collection($this->services->listFaqs($request->query('group')));
    }

    public function store(SaveFaqRequest $request): JsonResponse
    {
        $faq = $this->services->createFaq($request->validated());

        return (new FaqResource($faq))->response()->setStatusCode(201);
    }

    public function show(Faq $faq): FaqResource
    {
        return new FaqResource($faq);
    }

    public function update(SaveFaqRequest $request, Faq $faq): FaqResource
    {
        return new FaqResource($this->services->updateFaq($faq, $request->validated()));
    }

    public function destroy(Faq $faq): JsonResponse
    {
        $this->services->deleteFaq($faq);

        return response()->json(['message' => 'FAQ deleted.']);
    }
}
