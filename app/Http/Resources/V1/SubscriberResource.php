<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriberResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'source' => $this->source ?? 'Footer',
            'is_active' => $this->is_active,
            'status' => $this->status ?? ($this->is_active ? 'active' : 'unsub'),
            'open_rate' => $this->open_rate ?? 0,
            'subscribed_at' => ($this->subscribed_at ?? $this->created_at)?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
