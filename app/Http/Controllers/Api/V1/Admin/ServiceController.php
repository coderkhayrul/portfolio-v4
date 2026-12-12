<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveServiceRequest;
use App\Http\Resources\V1\ServiceResource;
use App\Models\Service;
use App\Services\Career\ServiceOfferingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceOfferingService $services,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ServiceResource::collection($this->services->list());
    }

    public function store(SaveServiceRequest $request): JsonResponse
    {
        $service = $this->services->create($request->validated(), $request->file('cover'));

        return (new ServiceResource($service))->response()->setStatusCode(201);
    }

    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service);
    }

    public function update(SaveServiceRequest $request, Service $service): ServiceResource
    {
        return new ServiceResource($this->services->update($service, $request->validated(), $request->file('cover')));
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->services->delete($service);

        return response()->json(['message' => 'Service deleted.']);
    }
}
