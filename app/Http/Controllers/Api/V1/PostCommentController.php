<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreCommentRequest;
use App\Http\Resources\V1\CommentResource;
use App\Services\Blog\CommentService;
use Illuminate\Http\JsonResponse;

class PostCommentController extends Controller
{
    public function __construct(
        private readonly CommentService $comments,
    ) {}

    public function store(StoreCommentRequest $request, string $slug): JsonResponse
    {
        $validated = $request->validated();

        $comment = $this->comments->submitForPost(
            $slug,
            [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'website' => $validated['website_url'] ?? null,
                'body' => $validated['body'],
            ],
            $request->ip()
        );

        return response()->json([
            'message' => 'Thanks! Your comment is awaiting moderation.',
            'data' => new CommentResource($comment),
        ], 201);
    }
}
