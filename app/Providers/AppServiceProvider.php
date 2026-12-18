<?php

namespace App\Providers;

use App\Services\Engagement\AnalyticsService;
use App\Services\System\DynamicMailConfigService;
use App\Services\System\NotificationService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        app(DynamicMailConfigService::class)->apply();

        RateLimiter::for('admin', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('layouts.admin', function (BladeView $view): void {
            $badges = app(AnalyticsService::class)->sidebarBadges();
            $notifPayload = app(NotificationService::class)->topbarPayload(10);
            $view->with(array_merge($badges, $notifPayload));
        });

        View::composer(['layouts.app', 'frontend.*'], function (BladeView $view): void {
            try {
                $siteSettings = app(SettingService::class)->keyValueMap();
            } catch (\Throwable) {
                $siteSettings = [];
            }

            try {
                $pageService = app(PageService::class);
                $headerMenuPages = \Illuminate\Support\Facades\Schema::hasTable('pages') ? $pageService->getHeaderMenu() : collect();
                $footerMenuPages = \Illuminate\Support\Facades\Schema::hasTable('pages') ? $pageService->getFooterMenu() : collect();
            } catch (\Throwable) {
                $headerMenuPages = collect();
                $footerMenuPages = collect();
            }

            $view->with([
                'siteSettings' => $siteSettings,
                'headerMenuPages' => $headerMenuPages,
                'footerMenuPages' => $footerMenuPages,
            ]);
        });
    }
}
