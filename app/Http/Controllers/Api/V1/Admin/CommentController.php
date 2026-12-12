<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\ReplyCommentRequest;
use App\Http\Requests\V1\Admin\UpdateCommentRequest;
use App\Http\Resources\V1\CommentResource;
use App\Models\Comment;
use App\Services\Blog\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService $comments,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $approved = $request->has('approved') ? $request->boolean('approved') : null;

        return CommentResource::collection(
            $this->comments->paginate(
                $approved,
                $request->integer('per_page', 15),
                $request->only(['status', 'post_id', 'search'])
            )
        );
    }

    public function show(Comment $comment): CommentResource
    {
        return new CommentResource($comment->load(['post:id,title,slug', 'replies']));
    }

    public function update(UpdateCommentRequest $request, Comment $comment): CommentResource
    {
        return new CommentResource($this->comments->update($comment, $request->validated()));
    }

    public function reply(ReplyCommentRequest $request, Comment $comment): JsonResponse
    {
        $user = $request->user();
        $reply = $this->comments->reply(
            $comment,
            (string) $request->validated('body'),
            $user?->name ?? 'Khayrul Islam Shanto',
            $user?->email ?? 'hello@khayrul.dev'
        );

        return (new CommentResource($reply))->response()->setStatusCode(201);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->comments->delete($comment);

        return response()->json(['message' => 'Comment deleted.']);
    }
}
