<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'post_id' => $this->post_id,
            'parent_id' => $this->parent_id,
            'post' => $this->whenLoaded('post', fn (): array => [
                'id' => $this->post->id,
                'title' => $this->post->title,
                'slug' => $this->post->slug,
            ]),
            'replies' => CommentResource::collection($this->whenLoaded('replies')),
            'name' => $this->name,
            'email' => $this->when((bool) $request->user(), $this->email),
            'website' => $this->website,
            'body' => $this->body,
            'is_approved' => $this->is_approved,
            'status' => $this->status ?? ($this->is_approved ? 'approved' : 'pending'),
            'ip_address' => $this->when((bool) $request->user(), $this->ip_address),
            'is_admin_reply' => (bool) $this->is_admin_reply,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
