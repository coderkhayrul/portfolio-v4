<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveProjectRequest;
use App\Http\Resources\V1\ProjectResource;
use App\Models\Project;
use App\Services\Portfolio\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projects,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return ProjectResource::collection(
            $this->projects->paginate($request->only(['category', 'search', 'sort', 'status']), $request->integer('per_page', 15))
        );
    }

    public function store(SaveProjectRequest $request): JsonResponse
    {
        $project = $this->projects->create(
            $request->validated(),
            $request->file('cover'),
            $request->file('gallery_uploads', [])
        );

        return (new ProjectResource($project))->response()->setStatusCode(201);
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project->load(['category', 'tags']));
    }

    public function update(SaveProjectRequest $request, Project $project): ProjectResource
    {
        return new ProjectResource(
            $this->projects->update(
                $project,
                $request->validated(),
                $request->file('cover'),
                $request->file('gallery_uploads', [])
            )
        );
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->projects->delete($project);

        return response()->json(['message' => 'Project deleted.']);
    }
}
