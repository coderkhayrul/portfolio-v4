<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveRepositoryRequest;
use App\Http\Requests\V1\Admin\SyncRepositoriesRequest;
use App\Http\Resources\V1\GithubRepoResource;
use App\Models\GithubRepo;
use App\Services\Portfolio\RepositoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;

class RepositoryController extends Controller
{
    public function __construct(
        private readonly RepositoryService $repositories,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return GithubRepoResource::collection($this->repositories->list());
    }

    public function store(SaveRepositoryRequest $request): JsonResponse
    {
        $repo = $this->repositories->create($request->validated());

        return (new GithubRepoResource($repo))->response()->setStatusCode(201);
    }

    public function show(GithubRepo $repository): GithubRepoResource
    {
        return new GithubRepoResource($repository);
    }

    public function update(SaveRepositoryRequest $request, GithubRepo $repository): GithubRepoResource
    {
        return new GithubRepoResource($this->repositories->update($repository, $request->validated()));
    }

    public function destroy(GithubRepo $repository): JsonResponse
    {
        $this->repositories->delete($repository);

        return response()->json(['message' => 'Repository deleted.']);
    }

    public function sync(SyncRepositoriesRequest $request): JsonResponse|AnonymousResourceCollection
    {
        try {
            $repos = $this->repositories->syncFromGithub((string) $request->validated('username'));

            return GithubRepoResource::collection($repos)->additional([
                'message' => 'Repositories synced from GitHub.',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}
