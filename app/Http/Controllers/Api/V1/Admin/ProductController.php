<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveProductRequest;
use App\Http\Resources\V1\DigitalProductResource;
use App\Models\DigitalProduct;
use App\Services\Portfolio\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $products,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return DigitalProductResource::collection($this->products->list());
    }

    public function store(SaveProductRequest $request): JsonResponse
    {
        $product = $this->products->create(
            $request->validated(),
            $request->file('thumbnail_file'),
            $request->file('product_file')
        );

        return (new DigitalProductResource($product))->response()->setStatusCode(201);
    }

    public function show(DigitalProduct $product): DigitalProductResource
    {
        return new DigitalProductResource($product);
    }

    public function update(SaveProductRequest $request, DigitalProduct $product): DigitalProductResource
    {
        return new DigitalProductResource(
            $this->products->update(
                $product,
                $request->validated(),
                $request->file('thumbnail_file'),
                $request->file('product_file')
            )
        );
    }

    public function destroy(DigitalProduct $product): JsonResponse
    {
        $this->products->delete($product);

        return response()->json(['message' => 'Product deleted.']);
    }
}
