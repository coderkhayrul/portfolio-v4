<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'file_name' => $this->file_name,
            'file_path' => $this->file_path,
            'folder' => $this->folder ?? 'Uploads',
            'disk' => $this->disk ?? 'public',
            'url' => asset($this->file_path),
            'mime_type' => $this->mime_type,
            'file_size' => $this->file_size,
            'alt_text' => $this->alt_text,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
