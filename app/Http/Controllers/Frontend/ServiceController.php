<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Career\ServiceOfferingService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly PageService $pages,
        private readonly ServiceOfferingService $services,
    ) {}

    public function index(): View
    {
        return view('frontend.services', [
            'settings' => $this->settings->keyValueMap(),
            'page' => $this->pages->findBySlug('services'),
            'services' => $this->services->list(activeOnly: true),
        ]);
    }
}
