<?php

namespace App\Providers;

use App\Services\Engagement\AnalyticsService;
use Illuminate\Pagination\Paginator;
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

        View::composer('layouts.admin', function (BladeView $view): void {
            $badges = app(AnalyticsService::class)->sidebarBadges();
            $view->with($badges);
        });
    }
}
