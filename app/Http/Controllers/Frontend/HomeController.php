<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Engagement\AnalyticsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function index(): View
    {
        $payload = $this->analytics->homePortfolioPayload();

        return view('frontend.home', [
            'settings' => $payload['settings'],
            'page' => $payload['pages']->get('home'),
            'services' => $payload['services'],
            'skills' => $payload['skills'],
            'experiences' => $payload['experiences'],
            'flagshipProject' => $payload['flagship_project'],
            'projects' => $payload['projects'],
            'projectCategories' => $payload['project_categories'] ?? collect(),
            'repositories' => $payload['repositories'],
            'products' => $payload['products'],
            'posts' => $payload['posts'],
        ]);
    }
}
