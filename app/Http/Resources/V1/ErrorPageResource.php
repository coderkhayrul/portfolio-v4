<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\ErrorPage
 */
class ErrorPageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'badge_text' => $this->badge_text,
            'title' => $this->title,
            'description' => $this->description,
            'primary_btn_text' => $this->primary_btn_text,
            'primary_btn_url' => $this->primary_btn_url,
            'secondary_btn_text' => $this->secondary_btn_text,
            'secondary_btn_url' => $this->secondary_btn_url,
            'show_search' => (bool) $this->show_search,
            'is_active' => (bool) $this->is_active,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
