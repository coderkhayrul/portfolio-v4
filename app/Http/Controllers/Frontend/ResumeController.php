<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Engagement\AnalyticsService;
use App\Services\System\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ResumeController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly AnalyticsService $analytics,
    ) {}

    public function download(Request $request): Response
    {
        $settings = $this->settings->keyValueMap();
        $cvPath = trim((string) ($settings['cv_path'] ?? ''));

        if ($cvPath === '') {
            abort(404, 'CV PDF has not been uploaded yet.');
        }

        $owner = Str::slug((string) ($settings['owner_name'] ?? 'Khayrul Islam Shanto'));
        $downloadName = "{$owner}-cv.pdf";

        if (! Auth::check()) {
            $this->analytics->recordEvent(
                eventName: 'cv_download',
                request: $request,
                path: '/resume/download',
                label: $downloadName,
            );
        }

        if (str_starts_with($cvPath, 'storage/')) {
            $relative = substr($cvPath, strlen('storage/'));
            if (Storage::disk('public')->exists($relative)) {
                return Storage::disk('public')->download($relative, $downloadName);
            }
        }

        if (Storage::disk('public')->exists($cvPath)) {
            return Storage::disk('public')->download($cvPath, $downloadName);
        }

        $publicFile = public_path(ltrim($cvPath, '/'));
        if (is_file($publicFile)) {
            return response()->download($publicFile, $downloadName);
        }

        abort(404, 'CV PDF file not found.');
    }
}
