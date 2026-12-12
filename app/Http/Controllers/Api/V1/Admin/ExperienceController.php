<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveExperienceRequest;
use App\Http\Resources\V1\ExperienceResource;
use App\Models\Experience;
use App\Services\Career\ExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExperienceController extends Controller
{
    public function __construct(
        private readonly ExperienceService $experiences,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ExperienceResource::collection($this->experiences->list());
    }

    public function store(SaveExperienceRequest $request): JsonResponse
    {
        $experience = $this->experiences->create($request->validated());

        return (new ExperienceResource($experience))->response()->setStatusCode(201);
    }

    public function show(Experience $experience): ExperienceResource
    {
        return new ExperienceResource($experience);
    }

    public function update(SaveExperienceRequest $request, Experience $experience): ExperienceResource
    {
        return new ExperienceResource($this->experiences->update($experience, $request->validated()));
    }

    public function destroy(Experience $experience): JsonResponse
    {
        $this->experiences->delete($experience);

        return response()->json(['message' => 'Experience deleted.']);
    }
}
