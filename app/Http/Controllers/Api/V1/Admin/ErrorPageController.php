<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\UpdateErrorPageRequest;
use App\Http\Resources\V1\ErrorPageResource;
use App\Services\ErrorPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ErrorPageController extends Controller
{
    public function __construct(
        private readonly ErrorPageService $errorPages,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ErrorPageResource::collection($this->errorPages->all());
    }

    public function update(UpdateErrorPageRequest $request, int $code): JsonResponse
    {
        abort_unless(in_array($code, ErrorPageService::CODES, true), 404, 'Unsupported HTTP error status code.');

        $page = $this->errorPages->updateByCode($code, $request->validated());

        return response()->json([
            'message' => "HTTP {$code} error page updated successfully.",
            'data' => new ErrorPageResource($page),
        ]);
    }
}
