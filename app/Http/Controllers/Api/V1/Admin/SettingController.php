<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\UpdateSettingsRequest;
use App\Http\Resources\V1\SettingResource;
use App\Services\System\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return SettingResource::collection($this->settings->all());
    }

    public function update(UpdateSettingsRequest $request): AnonymousResourceCollection
    {
        $uploads = array_filter([
            'site_logo' => $request->file('logo'),
            'site_favicon' => $request->file('favicon'),
            'profile_photo' => $request->file('profile_photo'),
            'cv_path' => $request->file('cv_file'),
            'seo_og_image' => $request->file('og_image'),
        ]);

        return SettingResource::collection(
            $this->settings->updateMany($request->validated('settings', []), $uploads)
        );
    }

    public function clearCache(): JsonResponse
    {
        $this->settings->clearApplicationCache();

        return response()->json(['message' => 'Application cache cleared.']);
    }
}
