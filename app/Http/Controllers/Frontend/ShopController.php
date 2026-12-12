<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Portfolio\ProductService;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly PageService $pages,
        private readonly ProductService $products,
    ) {}

    public function index(): View
    {
        return view('frontend.shop', [
            'settings' => $this->settings->keyValueMap(),
            'page' => $this->pages->findBySlug('shop'),
            'products' => $this->products->list(publicOnly: true),
        ]);
    }
}
