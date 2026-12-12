<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\BulkPostStatusRequest;
use App\Http\Requests\V1\Admin\SavePostRequest;
use App\Http\Resources\V1\PostResource;
use App\Models\Post;
use App\Services\Blog\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $posts,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return PostResource::collection(
            $this->posts->paginate($request->only(['category', 'tag', 'search', 'status']), $request->integer('per_page', 15))
        );
    }

    public function store(SavePostRequest $request): JsonResponse
    {
        $post = $this->posts->create($request->validated(), $request->file('cover'));

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    public function show(Post $post): PostResource
    {
        return new PostResource($post->load(['category', 'tags', 'comments']));
    }

    public function update(SavePostRequest $request, Post $post): PostResource
    {
        return new PostResource($this->posts->update($post, $request->validated(), $request->file('cover')));
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->posts->delete($post);

        return response()->json(['message' => 'Post deleted.']);
    }

    public function bulk(BulkPostStatusRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $count = $this->posts->bulkAction(
            array_map('intval', $validated['ids']),
            (string) $validated['action'],
        );

        return response()->json([
            'message' => "{$count} post(s) updated.",
            'affected' => $count,
        ]);
    }
}
