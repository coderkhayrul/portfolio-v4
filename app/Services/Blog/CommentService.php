<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Models\Comment;
use App\Models\Post;
use App\Services\System\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CommentService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function paginate(?bool $approvedOnly = null, int $perPage = 15): LengthAwarePaginator
    {
        return Comment::query()
            ->with('post:id,title,slug')
            ->when($approvedOnly !== null, fn ($query) => $query->where('is_approved', $approvedOnly))
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @param  array{name: string, email: string, body: string}  $data
     */
    public function submitForPost(string $postSlug, array $data): Comment
    {
        return DB::transaction(function () use ($postSlug, $data): Comment {
            $post = Post::query()->where('slug', $postSlug)->where('status', 'published')->firstOrFail();

            $comment = Comment::create([
                'post_id' => $post->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'body' => $data['body'],
                'is_approved' => false,
            ]);

            $this->activityLogs->record('New comment', $comment->name . ' on ' . $post->title, 'fa-solid fa-comments', 'sky');

            return $comment;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Comment $comment, array $data): Comment
    {
        return DB::transaction(function () use ($comment, $data): Comment {
            $comment->update($data);

            $status = $comment->is_approved ? 'Approved comment' : 'Updated comment';
            $this->activityLogs->record($status, $comment->name, 'fa-solid fa-comments', 'lime');

            return $comment->refresh()->load('post:id,title,slug');
        });
    }

    public function delete(Comment $comment): void
    {
        DB::transaction(function () use ($comment): void {
            $author = $comment->name;
            $comment->delete();

            $this->activityLogs->record('Deleted comment', $author, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
