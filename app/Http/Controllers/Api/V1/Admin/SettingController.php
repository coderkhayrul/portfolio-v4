<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\UpdateSettingsRequest;
use App\Http\Resources\V1\SettingResource;
use App\Services\System\SettingService;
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
        return SettingResource::collection(
            $this->settings->updateMany($request->validated('settings'))
        );
    }
}
