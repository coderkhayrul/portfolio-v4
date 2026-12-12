<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveTagRequest;
use App\Http\Resources\V1\TagResource;
use App\Models\Tag;
use App\Services\Portfolio\CategoryTagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagController extends Controller
{
    public function __construct(
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return TagResource::collection($this->categoryTags->listTags());
    }

    public function store(SaveTagRequest $request): JsonResponse
    {
        $tag = $this->categoryTags->createTag($request->validated());

        return (new TagResource($tag))->response()->setStatusCode(201);
    }

    public function show(Tag $tag): TagResource
    {
        return new TagResource($tag);
    }

    public function update(SaveTagRequest $request, Tag $tag): TagResource
    {
        return new TagResource($this->categoryTags->updateTag($tag, $request->validated()));
    }

    public function destroy(Tag $tag): JsonResponse
    {
        $this->categoryTags->deleteTag($tag);

        return response()->json(['message' => 'Tag deleted.']);
    }
}
