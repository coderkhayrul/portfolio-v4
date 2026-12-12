<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DigitalProductResource extends JsonResource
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
            'short_desc' => $this->short_desc,
            'price' => $this->price,
            'old_price' => $this->old_price,
            'thumbnail' => $this->thumbnail,
            'thumb_tint' => $this->thumb_tint,
            'badge_text' => $this->badge_text,
            'demo_url' => $this->demo_url,
            'tags' => $this->tags_json ?? [],
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];
    }
}
