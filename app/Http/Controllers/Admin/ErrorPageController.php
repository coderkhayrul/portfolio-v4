<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ErrorPageService;
use Illuminate\View\View;

class ErrorPageController extends Controller
{
    public function __construct(
        private readonly ErrorPageService $errorPages,
    ) {}

    public function index(): View
    {
        $rows = $this->errorPages->all()->keyBy('code');
        $defaults = ErrorPageService::defaults();

        $pages = collect(ErrorPageService::CODES)->map(function (int $code) use ($rows, $defaults): array {
            $row = $rows->get($code);

            return $row ? [
                'code' => (int) $row->code,
                'badge_text' => (string) $row->badge_text,
                'title' => (string) $row->title,
                'description' => (string) $row->description,
                'primary_btn_text' => (string) $row->primary_btn_text,
                'primary_btn_url' => (string) $row->primary_btn_url,
                'secondary_btn_text' => $row->secondary_btn_text,
                'secondary_btn_url' => $row->secondary_btn_url,
                'show_search' => (bool) $row->show_search,
                'is_active' => (bool) $row->is_active,
            ] : $defaults[$code];
        });

        return view('admin.error-pages.index', [
            'errorPages' => $pages,
        ]);
    }

    public function preview(int $code): View
    {
        abort_unless(in_array($code, ErrorPageService::CODES, true), 404);

        return view('errors.'.$code, [
            'errorPage' => $this->errorPages->forCode($code),
            'isPreview' => true,
        ]);
    }
}
