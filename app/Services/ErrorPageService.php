<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ErrorPage;
use App\Services\System\ActivityLogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class ErrorPageService
{
    public const string CACHE_KEY = 'error_pages_cache';

    /**
     * Supported HTTP status codes.
     *
     * @var list<int>
     */
    public const array CODES = [401, 403, 404, 419, 429, 500, 502, 503];

    public function __construct(
        private readonly ?ActivityLogService $activityLogs = null,
    ) {}

    /**
     * Hardcoded fail-safe defaults used if the database or cache is unavailable.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaults(): array
    {
        return [
            401 => [
                'code' => 401,
                'badge_text' => '// HTTP 401 · UNAUTHORIZED',
                'title' => 'Authentication required.',
                'description' => 'You need valid credentials to access this route. Sign in and retry your request.',
                'primary_btn_text' => 'Sign In',
                'primary_btn_url' => '/login',
                'secondary_btn_text' => 'Back to Home',
                'secondary_btn_url' => '/',
                'show_search' => false,
                'is_active' => true,
            ],
            403 => [
                'code' => 403,
                'badge_text' => '// HTTP 403 · FORBIDDEN',
                'title' => 'Access denied.',
                'description' => 'You do not have permission to view this resource. If you believe this is a mistake, reach out.',
                'primary_btn_text' => 'Back to Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Contact',
                'secondary_btn_url' => '/#contact',
                'show_search' => false,
                'is_active' => true,
            ],
            404 => [
                'code' => 404,
                'badge_text' => '// HTTP 404 · NOT FOUND',
                'title' => 'Lost in the codebase.',
                'description' => 'The page you are looking for was moved, renamed, or never existed. Try jumping back home or exploring projects.',
                'primary_btn_text' => 'Back to Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'View Projects',
                'secondary_btn_url' => '/projects',
                'show_search' => true,
                'is_active' => true,
            ],
            419 => [
                'code' => 419,
                'badge_text' => '// HTTP 419 · PAGE EXPIRED',
                'title' => 'Session expired.',
                'description' => 'Your security token timed out after being idle. Refresh the page and submit your request again.',
                'primary_btn_text' => 'Back to Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Sign In',
                'secondary_btn_url' => '/login',
                'show_search' => false,
                'is_active' => true,
            ],
            429 => [
                'code' => 429,
                'badge_text' => '// HTTP 429 · TOO MANY REQUESTS',
                'title' => 'Whoa, slow down.',
                'description' => 'Rate limiting kicked in to protect the server. Wait a minute and try your request again.',
                'primary_btn_text' => 'Back to Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Contact',
                'secondary_btn_url' => '/#contact',
                'show_search' => false,
                'is_active' => true,
            ],
            500 => [
                'code' => 500,
                'badge_text' => '// HTTP 500 · SERVER ERROR',
                'title' => 'Something broke in production.',
                'description' => 'An unexpected error occurred on the server. It has been logged and will be investigated shortly.',
                'primary_btn_text' => 'Back to Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Contact Me',
                'secondary_btn_url' => '/#contact',
                'show_search' => false,
                'is_active' => true,
            ],
            502 => [
                'code' => 502,
                'badge_text' => '// HTTP 502 · BAD GATEWAY',
                'title' => 'Upstream gateway hiccup.',
                'description' => 'The server received an invalid response from an upstream service. Please try again in a few moments.',
                'primary_btn_text' => 'Retry Home',
                'primary_btn_url' => '/',
                'secondary_btn_text' => 'Contact',
                'secondary_btn_url' => '/#contact',
                'show_search' => false,
                'is_active' => true,
            ],
            503 => [
                'code' => 503,
                'badge_text' => '// HTTP 503 · MAINTENANCE',
                'title' => 'Deploying something better.',
                'description' => 'The site is briefly offline for maintenance or updates. Please check back in a couple of minutes.',
                'primary_btn_text' => 'Refresh Page',
                'primary_btn_url' => '/',
                'secondary_btn_text' => null,
                'secondary_btn_url' => null,
                'show_search' => false,
                'is_active' => true,
            ],
        ];
    }

    /**
     * Fetch all configured error pages for admin management.
     */
    public function all(): Collection
    {
        return ErrorPage::query()->orderBy('code')->get();
    }

    /**
     * Fail-safe resolver returning cached plain array attributes for a status code.
     * Never throws even when the database connection is unavailable.
     *
     * @return array<string, mixed>
     */
    public function forCode(int $code): array
    {
        $defaults = self::defaults();
        $fallback = $defaults[$code] ?? $defaults[500];

        try {
            $map = Cache::remember(self::CACHE_KEY, now()->addHours(12), function () use ($defaults): array {
                $rows = ErrorPage::query()->get()->keyBy('code');
                $result = [];

                foreach (self::CODES as $statusCode) {
                    $row = $rows->get($statusCode);
                    $result[$statusCode] = $row ? [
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
                    ] : $defaults[$statusCode];
                }

                return $result;
            });

            $entry = $map[$code] ?? $fallback;

            return (! empty($entry['is_active'])) ? $entry : $fallback;
        } catch (\Throwable) {
            return $fallback;
        }
    }

    /**
     * Update an error page configuration and invalidate cache.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateByCode(int $code, array $data): ErrorPage
    {
        $defaults = self::defaults()[$code] ?? self::defaults()[404];

        $page = ErrorPage::updateOrCreate(
            ['code' => $code],
            array_merge($defaults, $data, ['code' => $code])
        );

        Cache::forget(self::CACHE_KEY);

        $this->activityLogs?->record(
            'Updated error page',
            'HTTP '.$code.' — '.$page->title,
            'fa-solid fa-triangle-exclamation',
            'amber'
        );

        return $page;
    }
}
