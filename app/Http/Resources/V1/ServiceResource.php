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
            'features' => $this->features ?? [],
            'deliverables' => $this->deliverables_json ?? [],
            'tech' => $this->tech_json ?? [],
            'price_label' => $this->price_label,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}
