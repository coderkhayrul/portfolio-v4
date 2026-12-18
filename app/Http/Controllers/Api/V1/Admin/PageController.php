<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\ReorderHeaderMenuRequest;
use App\Http\Requests\V1\Admin\StorePageRequest;
use App\Http\Requests\V1\Admin\UpdatePageRequest;
use App\Http\Resources\V1\PageResource;
use App\Models\Page;
use App\Services\System\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
        $page = $this->pages->createCustomPage(
            $request->safe()->except(['og_image']),
            $request->file('og_image')
        );

        return response()->json([
            'message' => 'Custom page created successfully.',
            'data' => new PageResource($page),
        ], 201);
    }

    public function show(Page $page): PageResource
    {
        return new PageResource($page);
    }

    public function update(UpdatePageRequest $request, Page $page): JsonResponse
    {
        $updated = $this->pages->updatePage(
            $page,
            $request->safe()->except(['og_image']),
            $request->file('og_image')
        );

        return response()->json([
            'message' => 'Page saved successfully.',
            'data' => new PageResource($updated),
        ]);
    }

    public function reorderHeader(ReorderHeaderMenuRequest $request): JsonResponse
    {
        $this->pages->reorderHeaderMenu($request->validated('ordered_ids'));

        return response()->json([
            'message' => 'Header menu order updated!',
        ]);
    }

    public function toggle(Request $request, Page $page): JsonResponse
    {
        $field = (string) $request->input('field', 'is_active');
        $updated = $this->pages->toggleField($page, $field);

        return response()->json([
            'message' => 'Page setting updated.',
            'data' => new PageResource($updated),
        ]);
    }

    public function destroy(Page $page): JsonResponse
    {
        $this->pages->delete($page);

        return response()->json(['message' => 'Page deleted.']);
    }
}
