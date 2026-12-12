<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\StoreMediaRequest;
use App\Http\Requests\V1\Admin\UpdateMediaRequest;
use App\Http\Resources\V1\MediaResource;
use App\Models\Media;
use App\Services\System\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $media,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return MediaResource::collection(
            $this->media->paginate(
                $request->integer('per_page', 24),
                $request->only(['folder', 'type', 'search', 'sort'])
            )
        );
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $uploaded = $this->media->upload(
            $request->file('file'),
            $request->validated('alt_text'),
            $request->validated('directory', 'media'),
            $request->validated('folder')
        );

        return (new MediaResource($uploaded))->response()->setStatusCode(201);
    }

    public function show(Media $medium): MediaResource
    {
        return new MediaResource($medium);
    }

    public function update(UpdateMediaRequest $request, Media $medium): MediaResource
    {
        return new MediaResource($this->media->update($medium, $request->validated()));
    }

    public function destroy(Media $medium): JsonResponse
    {
        $this->media->delete($medium);

        return response()->json(['message' => 'Media deleted.']);
    }
}
