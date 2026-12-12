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
            'overview' => $this->overview,
            'challenge' => $this->challenge,
            'constraints' => $this->constraints_json ?? [],
            'approach' => $this->approach,
            'approach_steps' => $this->approach_json ?? [],
            'outcome' => $this->outcome,
            'architecture' => $this->architecture_json ?? [],
            'tech_stack' => $this->tech_stack_json ?? [],
            'highlights' => $this->highlights_json ?? [],
            'metrics' => $this->metrics_json ?? [],
            'learnings' => $this->learnings,
            'client' => $this->client,
            'role' => $this->role,
            'timeline' => $this->timeline,
            'team_size' => $this->team_size,
            'year' => $this->year,
            'live_url' => $this->live_url,
            'github_url' => $this->github_url,
            'thumbnail' => $this->thumbnail,
            'thumb_tint' => $this->thumb_tint,
            'gallery' => $this->gallery_json ?? [],
            'is_flagship' => $this->is_flagship,
            'is_featured' => $this->is_featured,
            'show_home' => (bool) ($this->show_home ?? true),
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'focus_keyword' => $this->focus_keyword,
            'canonical_url' => $this->canonical_url,
            'allow_indexing' => (bool) ($this->allow_indexing ?? true),
        ];
    }
}
