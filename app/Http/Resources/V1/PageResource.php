<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'template' => $this->template ?? 'landing',
            'icon' => $this->icon,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'focus_keyword' => $this->focus_keyword,
            'canonical_url' => $this->canonical_url,
            'allow_indexing' => (bool) ($this->allow_indexing ?? true),
            'content' => $this->content_json ?? [],
            'is_published' => $this->is_published,
            'is_front_page' => (bool) $this->is_front_page,
            'sort_order' => $this->sort_order ?? 0,
        ];
    }
}
