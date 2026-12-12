<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'summary' => $this->summary,
            'challenge' => $this->challenge,
            'approach' => $this->approach,
            'outcome' => $this->outcome,
            'architecture' => $this->architecture_json ?? [],
            'tech_stack' => $this->tech_stack_json ?? [],
            'highlights' => $this->highlights_json ?? [],
            'metrics' => $this->metrics_json ?? [],
            'client' => $this->client,
            'role' => $this->role,
            'timeline' => $this->timeline,
            'year' => $this->year,
            'live_url' => $this->live_url,
            'github_url' => $this->github_url,
            'thumbnail' => $this->thumbnail,
            'thumb_tint' => $this->thumb_tint,
            'gallery' => $this->gallery_json ?? [],
            'is_flagship' => $this->is_flagship,
            'is_featured' => $this->is_featured,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];
    }
}
