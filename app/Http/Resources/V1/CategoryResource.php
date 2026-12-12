<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'color' => $this->color ?? '#c6f432',
            'description' => $this->description,
            'sort_order' => $this->sort_order ?? 0,
            'projects_count' => $this->whenCounted('projects'),
            'posts_count' => $this->whenCounted('posts'),
        ];
    }
}
