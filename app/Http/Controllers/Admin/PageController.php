<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\System\PageService;
use App\Services\System\SettingService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly PageService $pages,
        private readonly SettingService $settings,
    ) {}

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => $this->pages->all(),
            'settings' => $this->settings->keyValueMap(),
        ]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'settings' => $this->settings->keyValueMap(),
        ]);
    }
}
