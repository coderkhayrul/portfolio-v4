<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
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
            'full_desc' => $this->full_desc,
            'icon' => $this->icon,
            'cover_image' => $this->cover_image,
            'features' => $this->features ?? [],
            'deliverables' => $this->deliverables_json ?? [],
            'tech' => $this->tech_json ?? [],
            'price' => $this->price,
            'price_unit' => $this->price_unit ?? 'one-time',
            'price_label' => $this->price_label,
            'hide_price' => (bool) $this->hide_price,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'show_home' => (bool) ($this->show_home ?? true),
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];
    }
}
