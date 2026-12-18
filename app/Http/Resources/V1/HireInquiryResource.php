<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\HireInquiry
 */
class HireInquiryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company_name' => $this->company_name,
            'engagement_type' => $this->engagement_type,
            'service_needed' => $this->service_needed,
            'budget_range' => $this->budget_range,
            'timeline' => $this->timeline,
            'project_brief' => $this->project_brief,
            'has_attachment' => ! empty($this->attachment_path),
            'attachment_url' => ! empty($this->attachment_path) ? route('api.v1.admin.hire.inquiries.attachment', $this->id) : null,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'created_human' => $this->created_at?->diffForHumans(),
        ];
    }
}
