<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveCategoryRequest;
use App\Http\Resources\V1\CategoryResource;
use App\Models\Category;
use App\Services\Portfolio\CategoryTagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryTagService $categoryTags,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return CategoryResource::collection($this->categoryTags->listCategories($request->query('type')));
    }

    public function store(SaveCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryTags->createCategory($request->validated());

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category);
    }

    public function update(SaveCategoryRequest $request, Category $category): CategoryResource
    {
        return new CategoryResource($this->categoryTags->updateCategory($category, $request->validated()));
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->categoryTags->deleteCategory($category);

        return response()->json(['message' => 'Category deleted.']);
    }
}
