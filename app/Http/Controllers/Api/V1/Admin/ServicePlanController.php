<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveServicePlanRequest;
use App\Http\Resources\V1\ServicePlanResource;
use App\Models\ServicePlan;
use App\Services\Career\ServiceOfferingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServicePlanController extends Controller
{
    public function __construct(
        private readonly ServiceOfferingService $services,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ServicePlanResource::collection($this->services->listPlans());
    }

    public function store(SaveServicePlanRequest $request): JsonResponse
    {
        $plan = $this->services->createPlan($request->validated());

        return (new ServicePlanResource($plan))->response()->setStatusCode(201);
    }

    public function show(ServicePlan $plan): ServicePlanResource
    {
        return new ServicePlanResource($plan);
    }

    public function update(SaveServicePlanRequest $request, ServicePlan $plan): ServicePlanResource
    {
        return new ServicePlanResource($this->services->updatePlan($plan, $request->validated()));
    }

    public function destroy(ServicePlan $plan): JsonResponse
    {
        $this->services->deletePlan($plan);

        return response()->json(['message' => 'Plan deleted.']);
    }
}
