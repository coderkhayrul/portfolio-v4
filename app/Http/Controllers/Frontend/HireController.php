<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\Hire\HireService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class HireController extends Controller
{
    public function __construct(
        private readonly HireService $hire,
        private readonly SettingService $settings,
    ) {}

    public function index(): View
    {
        $payload = $this->hire->publicPayload();
        $siteSettings = $this->settings->keyValueMap();

        $page = new Page([
            'slug' => 'hire-me',
            'title' => 'Hire Me',
            'meta_title' => 'Hire Me — '.($siteSettings['owner_name'] ?? 'Khayrul Islam Shanto').' | Web Engineer & Laravel Team Lead',
            'meta_description' => $payload['settings']['hire_hero_subtitle'] ?? 'Hire Khayrul Islam Shanto for Laravel web applications, e-commerce platforms, custom software, or technical team leadership.',
            'allow_indexing' => true,
        ]);

        return view('frontend.pages.hire-me', [
            'page' => $page,
            'hireSettings' => $payload['settings'],
            'packages' => $payload['packages'],
            'faqs' => $payload['faqs'],
            'services' => $payload['services'],
            'siteSettings' => $siteSettings,
        ]);
    }
}
