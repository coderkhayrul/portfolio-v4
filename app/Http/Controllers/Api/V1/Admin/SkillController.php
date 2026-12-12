<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveSkillRequest;
use App\Http\Resources\V1\SkillResource;
use App\Models\Skill;
use App\Services\Career\SkillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SkillController extends Controller
{
    public function __construct(
        private readonly SkillService $skills,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return SkillResource::collection($this->skills->list($request->query('group')));
    }

    public function store(SaveSkillRequest $request): JsonResponse
    {
        $skill = $this->skills->create($request->validated());

        return (new SkillResource($skill))->response()->setStatusCode(201);
    }

    public function show(Skill $skill): SkillResource
    {
        return new SkillResource($skill);
    }

    public function update(SaveSkillRequest $request, Skill $skill): SkillResource
    {
        return new SkillResource($this->skills->update($skill, $request->validated()));
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $this->skills->delete($skill);

        return response()->json(['message' => 'Skill deleted.']);
    }
}
