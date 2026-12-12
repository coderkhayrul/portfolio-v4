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
            'post' => $this->whenLoaded('post', fn (): array => [
                'id' => $this->post->id,
                'title' => $this->post->title,
                'slug' => $this->post->slug,
            ]),
            'name' => $this->name,
            'email' => $this->when((bool) $request->user(), $this->email),
            'body' => $this->body,
            'is_approved' => $this->is_approved,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
