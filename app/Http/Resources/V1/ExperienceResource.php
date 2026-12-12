<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role,
            'company' => $this->company,
            'period' => $this->period,
            'location' => $this->location,
            'description' => $this->description,
            'highlights' => $this->highlights_json ?? [],
            'tags' => $this->tags_json ?? [],
            'is_current' => $this->is_current,
            'sort_order' => $this->sort_order,
        ];
    }
}
