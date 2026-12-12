<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GithubRepoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'language' => $this->language,
            'language_color' => $this->language_color,
            'stars' => $this->stars,
            'forks' => $this->forks,
            'repo_url' => $this->repo_url,
            'is_featured' => $this->is_featured,
            'is_visible' => (bool) ($this->is_visible ?? true),
            'sort_order' => $this->sort_order,
            'repo_updated_at' => $this->repo_updated_at?->toIso8601String(),
        ];
    }
}
