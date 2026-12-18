<?php

declare(strict_types=1);

namespace App\Services\System;

use Illuminate\Support\Facades\Cache;

trait InvalidatesPortfolioCache
{
    protected function invalidatePortfolioCache(bool $includeSettings = false): void
    {
        Cache::forget('portfolio_home_cache');
        Cache::forget('sitemap_xml_cache');
        Cache::forget('header_menu_cache');
        Cache::forget('footer_menu_cache');

        if ($includeSettings) {
            Cache::forget('site_settings_cache');
        }
    }
}
