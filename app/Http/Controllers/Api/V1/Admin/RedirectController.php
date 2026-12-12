<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\SaveRedirectRequest;
use App\Http\Resources\V1\RedirectResource;
use App\Models\Redirect;
use App\Services\System\SeoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RedirectController extends Controller
{
    public function __construct(
        private readonly SeoService $seo,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return RedirectResource::collection($this->seo->listRedirects());
    }

    public function store(SaveRedirectRequest $request): JsonResponse
    {
        $redirect = $this->seo->createRedirect($request->validated());

        return (new RedirectResource($redirect))->response()->setStatusCode(201);
    }

    public function show(Redirect $redirect): RedirectResource
    {
        return new RedirectResource($redirect);
    }

    public function update(SaveRedirectRequest $request, Redirect $redirect): RedirectResource
    {
        return new RedirectResource($this->seo->updateRedirect($redirect, $request->validated()));
    }

    public function destroy(Redirect $redirect): JsonResponse
    {
        $this->seo->deleteRedirect($redirect);

        return response()->json(['message' => 'Redirect deleted.']);
    }
}
