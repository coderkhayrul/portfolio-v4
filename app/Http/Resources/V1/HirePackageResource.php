<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\HirePackage
 */
class HirePackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'badge_text' => $this->badge_text,
            'price_label' => $this->price_label,
            'billing_cycle' => $this->billing_cycle,
            'features_json' => $this->features_json ?? [],
            'icon_class' => $this->icon_class ?: 'fa-solid fa-rocket',
            'is_featured' => (bool) $this->is_featured,
            'sort_order' => (int) $this->sort_order,
            'is_active' => (bool) $this->is_active,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
