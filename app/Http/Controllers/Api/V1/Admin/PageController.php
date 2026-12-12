<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\StorePageRequest;
use App\Http\Requests\V1\Admin\UpdatePageRequest;
use App\Http\Resources\V1\PageResource;
use App\Models\Page;
use App\Services\System\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PageController extends Controller
{
    public function __construct(
        private readonly PageService $pages,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return PageResource::collection($this->pages->all());
    }

    public function store(StorePageRequest $request): JsonResponse
    {
        $page = $this->pages->create($request->validated());

        return (new PageResource($page))->response()->setStatusCode(201);
    }

    public function show(Page $page): PageResource
    {
        return new PageResource($page);
    }

    public function update(UpdatePageRequest $request, Page $page): PageResource
    {
        return new PageResource($this->pages->update($page, $request->validated()));
    }

    public function destroy(Page $page): JsonResponse
    {
        $this->pages->delete($page);

        return response()->json(['message' => 'Page deleted.']);
    }
}
