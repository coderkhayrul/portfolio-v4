<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\UpdateSeoRequest;
use App\Http\Resources\V1\PageResource;
use App\Http\Resources\V1\PostResource;
use App\Http\Resources\V1\ProjectResource;
use App\Http\Resources\V1\RedirectResource;
use App\Http\Resources\V1\SettingResource;
use App\Services\System\SeoService;
use Illuminate\Http\JsonResponse;

class SeoController extends Controller
{
    public function __construct(
        private readonly SeoService $seo,
    ) {}

    public function index(): JsonResponse
    {
        $overview = $this->seo->overview();

        return response()->json([
            'defaults' => SettingResource::collection($overview['defaults']),
            'pages' => PageResource::collection($overview['pages']),
            'posts' => PostResource::collection($overview['posts']),
            'projects' => ProjectResource::collection($overview['projects']),
            'redirects' => RedirectResource::collection($overview['redirects']),
        ]);
    }

    public function update(UpdateSeoRequest $request): JsonResponse
    {
        $overview = $this->seo->update($request->validated());

        return response()->json([
            'message' => 'SEO settings updated.',
            'defaults' => SettingResource::collection($overview['defaults']),
            'pages' => PageResource::collection($overview['pages']),
            'posts' => PostResource::collection($overview['posts']),
            'projects' => ProjectResource::collection($overview['projects']),
            'redirects' => RedirectResource::collection($overview['redirects']),
        ]);
    }
}
