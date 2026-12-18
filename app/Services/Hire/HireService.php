<?php

declare(strict_types=1);

namespace App\Services\Hire;

use App\Models\HirePackage;
use App\Models\Service;
use App\Models\Setting;
use App\Services\System\ActivityLogService;
use App\Services\System\InvalidatesPortfolioCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HireService
{
    use InvalidatesPortfolioCache;

    public const string CACHE_KEY = 'hire_me_page_cache';

    /**
     * @var list<string>
     */
    public const array SETTING_KEYS = [
        'hire_status_text',
        'hire_is_available',
        'hire_hero_title',
        'hire_hero_subtitle',
        'hire_response_time',
        'hire_booking_url',
        'hire_faqs_json',
    ];

    public function __construct(
        private readonly ActivityLogService $activityLogs,
    ) {}

    /**
     * Cached public Hire Me page payload (raw scalar/array attributes for serializable_classes safety).
     *
     * @return array<string, mixed>
     */
    public function publicPayload(): array
    {
        $cached = Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
            $settingsMap = Setting::query()
                ->whereIn('key', self::SETTING_KEYS)
                ->pluck('value', 'key')
                ->all();

            $faqs = [];
            if (! empty($settingsMap['hire_faqs_json'])) {
                $decoded = json_decode((string) $settingsMap['hire_faqs_json'], true);
                if (is_array($decoded)) {
                    $faqs = $decoded;
                }
            }

            return [
                'settings' => [
                    'hire_status_text' => (string) ($settingsMap['hire_status_text'] ?? 'Available for Q1/Q2 Projects & Team Lead Roles'),
                    'hire_is_available' => ($settingsMap['hire_is_available'] ?? '1') !== '0',
                    'hire_hero_title' => (string) ($settingsMap['hire_hero_title'] ?? "Let's build something reliable & scalable."),
                    'hire_hero_subtitle' => (string) ($settingsMap['hire_hero_subtitle'] ?? 'Share your project scope, retainer needs, or architecture challenge. I reply within 24 hours with a clear plan.'),
                    'hire_response_time' => (string) ($settingsMap['hire_response_time'] ?? '< 24 Hours'),
                    'hire_booking_url' => (string) ($settingsMap['hire_booking_url'] ?? ''),
                ],
                'faqs' => $faqs,
                'packages' => HirePackage::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(fn (HirePackage $p): array => [
                        'id' => $p->id,
                        'title' => $p->title,
                        'subtitle' => $p->subtitle,
                        'badge_text' => $p->badge_text,
                        'price_label' => $p->price_label,
                        'billing_cycle' => $p->billing_cycle,
                        'features_json' => $p->features_json ?? [],
                        'icon_class' => $p->icon_class ?: 'fa-solid fa-rocket',
                        'is_featured' => (bool) $p->is_featured,
                        'sort_order' => (int) $p->sort_order,
                        'is_active' => (bool) $p->is_active,
                    ])
                    ->all(),
                'services' => Service::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->pluck('title')
                    ->all(),
            ];
        });

        return is_array($cached) ? $cached : ['settings' => [], 'faqs' => [], 'packages' => [], 'services' => []];
    }

    public function listPackages(): Collection
    {
        return HirePackage::query()->orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPackage(array $data): HirePackage
    {
        return DB::transaction(function () use ($data): HirePackage {
            $package = HirePackage::create($data);
            $this->activityLogs->record('Added hire package', $package->title, 'fa-solid fa-handshake', 'lime');
            $this->flushCache();

            return $package;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePackage(HirePackage $package, array $data): HirePackage
    {
        return DB::transaction(function () use ($package, $data): HirePackage {
            $package->update($data);
            $this->activityLogs->record('Updated hire package', $package->title, 'fa-solid fa-handshake', 'sky');
            $this->flushCache();

            return $package->refresh();
        });
    }

    public function deletePackage(HirePackage $package): void
    {
        DB::transaction(function () use ($package): void {
            $title = $package->title;
            $package->delete();
            $this->activityLogs->record('Deleted hire package', $title, 'fa-regular fa-trash-can', 'rose');
            $this->flushCache();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function updateSettings(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            foreach (self::SETTING_KEYS as $key) {
                if (! array_key_exists($key, $data)) {
                    continue;
                }

                $val = $data[$key];
                $stringVal = match (true) {
                    is_bool($val) => $val ? '1' : '0',
                    is_array($val) => json_encode(array_values($val), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]',
                    $val === null => null,
                    default => (string) $val,
                };

                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $stringVal,
                        'group' => 'hire',
                        'type' => $key === 'hire_is_available' ? 'boolean' : ($key === 'hire_faqs_json' ? 'json' : 'string'),
                    ]
                );
            }

            $this->activityLogs->record('Updated Hire Me page', 'Availability status, copy & FAQs updated', 'fa-solid fa-handshake', 'amber');
            $this->flushCache();

            return $this->publicPayload();
        });
    }

    public function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->invalidatePortfolioCache(includeSettings: true);
    }
}
