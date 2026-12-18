<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\Engagement\AnalyticsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteActivity
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->analytics->recordPageVisit($request);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if (Auth::check()) {
            return false;
        }

        if ($request->is(
            'admin',
            'admin/*',
            'dashboard',
            'profile',
            'profile/*',
            'login',
            'logout',
            'forgot-password',
            'reset-password/*',
            'verify-email*',
            'confirm-password',
            'api/*',
            'sitemap.xml',
            'robots.txt',
            'resume/download',
            'up',
            'assets/*',
            'storage/*',
        )) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html')) {
            return false;
        }

        $userAgent = strtolower((string) $request->userAgent());
        if ($userAgent === '') {
            return false;
        }

        $botPatterns = [
            'bot', 'crawl', 'spider', 'slurp', 'mediapartners',
            'google-inspectiontool', 'lighthouse', 'pagespeed',
            'curl', 'wget', 'python-requests', 'postman', 'uptimerobot',
            'bingpreview', 'facebookexternalhit', 'twitterbot', 'linkedinbot',
            'whatsapp', 'telegrambot', 'duckduckbot', 'yandex', 'baiduspider',
        ];

        foreach ($botPatterns as $pattern) {
            if (str_contains($userAgent, $pattern)) {
                return false;
            }
        }

        return true;
    }
}
