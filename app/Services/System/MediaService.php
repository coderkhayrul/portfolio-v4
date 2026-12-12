<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    public function paginate(int $perPage = 24): LengthAwarePaginator
    {
        return Media::query()->latest()->paginate($perPage);
    }

    public function upload(UploadedFile $file, ?string $altText = null, string $directory = 'media'): Media
    {
        return DB::transaction(function () use ($file, $altText, $directory): Media {
            $hashedName = $file->hashName();
            $storedPath = $file->storeAs($directory, $hashedName, 'public');

            $media = Media::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => 'storage/' . ltrim((string) $storedPath, '/'),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => (int) ($file->getSize() ?: 0),
                'alt_text' => $altText,
            ]);

            $this->activityLogs->record('Uploaded media', $media->file_name, 'fa-solid fa-image', 'violet');

            return $media;
        });
    }

    public function delete(Media $media): void
    {
        DB::transaction(function () use ($media): void {
            $relativePath = str_starts_with($media->file_path, 'storage/')
                ? substr($media->file_path, strlen('storage/'))
                : null;

            if ($relativePath !== null && Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }

            $fileName = $media->file_name;
            $media->delete();

            $this->activityLogs->record('Deleted media', $fileName, 'fa-regular fa-trash-can', 'rose');
        });
    }
}
