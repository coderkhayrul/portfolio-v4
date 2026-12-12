<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Career\ExperienceService;
use App\Services\Career\SkillService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly PageService $pages,
        private readonly ExperienceService $experiences,
        private readonly SkillService $skills,
    ) {}

    public function index(): View
    {
        return view('frontend.about', [
            'settings' => $this->settings->keyValueMap(),
            'page' => $this->pages->findBySlug('about'),
            'experiences' => $this->experiences->list(),
            'skills' => $this->skills->list(),
        ]);
    }
}
