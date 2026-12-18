<?php

declare(strict_types=1);

namespace App\Services\Blog;

use App\Models\Comment;
use App\Models\Post;
use App\Services\System\ActivityLogService;
use App\Services\System\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CommentService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly ?NotificationService $notifications = null,
    ) {}

    /**
     * @param  array{status?: ?string, post_id?: ?int, search?: ?string}  $filters
     */
    public function paginate(?bool $approvedOnly = null, int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return Comment::query()
            ->with(['post:id,title,slug', 'replies'])
            ->whereNull('parent_id')
            ->when($approvedOnly !== null, fn ($query) => $query->where('is_approved', $approvedOnly))
            ->when(! empty($filters['status']) && $filters['status'] !== 'all', function ($query) use ($filters): void {
                $status = (string) $filters['status'];
                $query->where('status', $status);
            })
            ->when(! empty($filters['post_id']), fn ($query) => $query->where('post_id', (int) $filters['post_id']))
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('body', 'like', $term));
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * @return array<string, int>
     */
    public function statusCounts(): array
    {
        return [
            'all' => Comment::query()->whereNull('parent_id')->count(),
            'pending' => Comment::query()->whereNull('parent_id')->where('status', 'pending')->count(),
            'approved' => Comment::query()->whereNull('parent_id')->where('status', 'approved')->count(),
            'spam' => Comment::query()->whereNull('parent_id')->where('status', 'spam')->count(),
            'trash' => Comment::query()->whereNull('parent_id')->where('status', 'trash')->count(),
        ];
    }

    /**
     * @param  array{name: string, email: string, website?: ?string, body: string}  $data
     */
    public function submitForPost(string $postSlug, array $data, ?string $ipAddress = null): Comment
    {
        return DB::transaction(function () use ($postSlug, $data, $ipAddress): Comment {
            $post = Post::query()->where('slug', $postSlug)->where('status', 'published')->firstOrFail();

            $comment = Comment::create([
                'post_id' => $post->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'website' => $data['website'] ?? null,
                'body' => $data['body'],
                'is_approved' => false,
                'status' => 'pending',
                'ip_address' => $ipAddress,
            ]);

            $this->activityLogs->record('New comment', $comment->name.' on '.$post->title, 'fa-solid fa-comments', 'sky');
            $this->notifications?->record(
                type: 'comment',
                title: 'Pending comment from '.$comment->name,
                subtitle: $post->title,
                url: route('admin.comments.index'),
                iconClass: 'fa-solid fa-comments',
                tone: 'sky',
            );

            return $comment;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Comment $comment, array $data): Comment
    {
        return DB::transaction(function () use ($comment, $data): Comment {
            if (array_key_exists('status', $data)) {
                $data['is_approved'] = $data['status'] === 'approved';
            } elseif (array_key_exists('is_approved', $data)) {
                $data['status'] = $data['is_approved'] ? 'approved' : 'pending';
            }

            $comment->update($data);

            $label = $comment->status === 'approved' ? 'Approved comment' : 'Updated comment ('.$comment->status.')';
            $this->activityLogs->record($label, $comment->name, 'fa-solid fa-comments', 'lime');

            return $comment->refresh()->load(['post:id,title,slug', 'replies']);
        });
    }

    public function reply(Comment $parent, string $body, string $adminName = 'Khayrul Islam Shanto', string $adminEmail = 'hello@khayrul.dev'): Comment
    {
        return DB::transaction(function () use ($parent, $body, $adminName, $adminEmail): Comment {
            $reply = Comment::create([
                'post_id' => $parent->post_id,
                'parent_id' => $parent->id,
                'name' => $adminName,
                'email' => $adminEmail,
                'body' => $body,
                'is_approved' => true,
                'status' => 'approved',
                'is_admin_reply' => true,
            ]);

            if (! $parent->is_approved) {
                $parent->update(['is_approved' => true, 'status' => 'approved']);
            }

            $this->activityLogs->record('Replied to comment', $parent->name, 'fa-solid fa-reply', 'sky');

            return $reply;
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
