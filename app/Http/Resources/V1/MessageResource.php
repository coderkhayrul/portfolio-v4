<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'source' => $this->source ?? 'contact',
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'service' => $this->service,
            'subject' => $this->subject,
            'label' => $this->label,
            'budget' => $this->budget,
            'message' => $this->message,
            'attachment_path' => $this->attachment_path,
            'replies' => $this->relationLoaded('replies') && $this->replies->isNotEmpty()
                ? $this->replies->map(fn ($r): array => [
                    'id' => $r->id,
                    'subject' => $r->subject,
                    'body' => $r->body,
                    'attachment_path' => $r->attachment_path,
                    'delivery_status' => $r->delivery_status,
                    'error_message' => $r->error_message,
                    'sent_at' => $r->sent_at?->toIso8601String() ?? $r->created_at?->toIso8601String(),
                ])->values()->all()
                : ($this->replies_json ?? []),
            'meta' => $this->meta_json ?? [],
            'is_read' => $this->is_read,
            'status' => $this->status ?? ($this->replied_at ? 'replied' : ($this->is_read ? 'read' : 'unread')),
            'replied_at' => $this->replied_at?->toIso8601String(),
            'folder' => $this->folder ?? 'inbox',
            'is_starred' => (bool) $this->is_starred,
            'lead_status' => $this->lead_status ?? 'New',
            'ip_address' => $this->when((bool) $request->user(), $this->ip_address),
            'user_agent' => $this->when((bool) $request->user(), $this->user_agent),
            'source_page' => $this->source_page,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
