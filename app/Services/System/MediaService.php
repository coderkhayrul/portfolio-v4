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

    /**
     * @param  array{folder?: ?string, type?: ?string, search?: ?string, sort?: ?string}  $filters
     */
    public function paginate(int $perPage = 24, array $filters = []): LengthAwarePaginator
    {
        $sort = $filters['sort'] ?? 'new';
        $type = $filters['type'] ?? 'all';

        return Media::query()
            ->when(! empty($filters['folder']) && $filters['folder'] !== 'all', function ($q) use ($filters): void {
                $q->where('folder', (string) $filters['folder']);
            })
            ->when(! empty($filters['search']), function ($q) use ($filters): void {
                $term = '%'.trim((string) $filters['search']).'%';
                $q->where(fn ($sub) => $sub->where('file_name', 'like', $term)->orWhere('alt_text', 'like', $term));
            })
            ->when($type === 'image', fn ($q) => $q->where('mime_type', 'like', 'image/%'))
            ->when($type === 'doc', fn ($q) => $q->where(function ($sub): void {
                $sub->where('mime_type', 'like', 'application/%')->orWhere('mime_type', 'like', 'text/%');
            }))
            ->when($type === 'video', fn ($q) => $q->where('mime_type', 'like', 'video/%'))
            ->when($type === 'noalt', fn ($q) => $q->where(fn ($sub) => $sub->whereNull('alt_text')->orWhere('alt_text', '')))
            ->when($sort === 'old', fn ($q) => $q->oldest())
            ->when($sort === 'name', fn ($q) => $q->orderBy('file_name'))
            ->when($sort === 'size', fn ($q) => $q->orderByDesc('file_size'))
            ->when(! in_array($sort, ['old', 'name', 'size'], true), fn ($q) => $q->latest())
            ->paginate($perPage);
    }

    public function upload(
        UploadedFile $file,
        ?string $altText = null,
        string $directory = 'media',
        ?string $folder = null,
        string $disk = 'public',
    ): Media {
        return DB::transaction(function () use ($file, $altText, $directory, $folder, $disk): Media {
            $hashedName = $file->hashName();
            $storedPath = $file->storeAs($directory, $hashedName, $disk);

            $resolvedFolder = $folder ?: match ($directory) {
                'projects' => 'Projects',
                'blog' => 'Blog',
                'products' => 'Products',
                'profile' => 'Profile',
                'cv', 'documents', 'attachments' => 'Documents',
                default => 'Uploads',
            };

            $filePath = $disk === 'public'
                ? 'storage/'.ltrim((string) $storedPath, '/')
                : ltrim((string) $storedPath, '/');

            $media = Media::create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'folder' => $resolvedFolder,
                'disk' => $disk,
                'mime_type' => $file->getClientMimeType(),
                'file_size' => (int) ($file->getSize() ?: 0),
                'alt_text' => $altText,
            ]);

            $this->activityLogs->record('Uploaded media', $media->file_name, 'fa-solid fa-image', 'violet');

            return $media;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Media $media, array $data): Media
    {
        return DB::transaction(function () use ($media, $data): Media {
            $media->update($data);
            $this->activityLogs->record('Updated media', $media->file_name, 'fa-solid fa-image', 'sky');

            return $media->refresh();
        });
    }

    public function delete(Media $media): void
    {
        DB::transaction(function () use ($media): void {
            $disk = $media->disk ?: 'public';
            $relativePath = $disk === 'public' && str_starts_with($media->file_path, 'storage/')
                ? substr($media->file_path, strlen('storage/'))
                : $media->file_path;

            if ($relativePath !== '' && Storage::disk($disk)->exists($relativePath)) {
                Storage::disk($disk)->delete($relativePath);
            }

            $fileName = $media->file_name;
            $media->delete();

            $this->activityLogs->record('Deleted media', $fileName, 'fa-regular fa-trash-can', 'rose');
        });
    }

    /**
     * @return array{total_count: int, total_bytes: int, image_bytes: int, doc_bytes: int, video_bytes: int, missing_alt: int, folders: array<string, int>}
     */
    public function stats(): array
    {
        $items = Media::query()->select(['folder', 'mime_type', 'file_size', 'alt_text'])->get();
        $folders = [];
        $imageBytes = 0;
        $docBytes = 0;
        $videoBytes = 0;
        $missingAlt = 0;

        foreach ($items as $item) {
            $folder = $item->folder ?: 'Uploads';
            $folders[$folder] = ($folders[$folder] ?? 0) + 1;
            $mime = (string) $item->mime_type;
            $size = (int) $item->file_size;

            if (str_starts_with($mime, 'image/')) {
                $imageBytes += $size;
                if (trim((string) $item->alt_text) === '') {
                    $missingAlt++;
                }
            } elseif (str_starts_with($mime, 'video/')) {
                $videoBytes += $size;
            } else {
                $docBytes += $size;
            }
        }

        return [
            'total_count' => $items->count(),
            'total_bytes' => $imageBytes + $docBytes + $videoBytes,
            'image_bytes' => $imageBytes,
            'doc_bytes' => $docBytes,
            'video_bytes' => $videoBytes,
            'missing_alt' => $missingAlt,
            'folders' => $folders,
        ];
    }
}
