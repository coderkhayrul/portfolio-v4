<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DynamicMailConfigService
{
    public const string CACHE_KEY = 'dynamic_mail_settings_cache';

    /** @var list<string> */
    public const array KEYS = [
        'mail_driver',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'mail_reply_to',
        'mail_is_active',
    ];

    public function __construct(
        private readonly ?ActivityLogService $activityLogs = null,
    ) {}

    /**
     * Safely read cached mail settings from DB and apply to Laravel's runtime mail config.
     */
    public function apply(bool $force = false): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            if ($force) {
                Cache::forget(self::CACHE_KEY);
            }

            $settings = Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
                return Setting::query()
                    ->whereIn('key', self::KEYS)
                    ->pluck('value', 'key')
                    ->all();
            });

            if (($settings['mail_is_active'] ?? '0') !== '1') {
                return;
            }

            $driver = (string) ($settings['mail_driver'] ?? config('mail.default', 'smtp'));
            $host = (string) ($settings['mail_host'] ?? config('mail.mailers.smtp.host', ''));
            $port = ! empty($settings['mail_port']) ? (int) $settings['mail_port'] : (int) config('mail.mailers.smtp.port', 587);
            $encryption = (string) ($settings['mail_encryption'] ?? 'tls');
            $username = $settings['mail_username'] ?? null;
            $password = $this->decryptPassword($settings['mail_password'] ?? null);
            $fromAddress = (string) ($settings['mail_from_address'] ?? config('mail.from.address', 'hello@khayrul.dev'));
            $fromName = (string) ($settings['mail_from_name'] ?? config('mail.from.name', 'Khayrul Islam Shanto'));

            config([
                'mail.default' => $driver,
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => $port,
                'mail.mailers.smtp.username' => $username,
                'mail.mailers.smtp.password' => $password,
                'mail.mailers.smtp.scheme' => match (strtolower($encryption)) {
                    'ssl', 'smtps' => 'smtps',
                    'none', '' => null,
                    default => null,
                },
                'mail.mailers.smtp.encryption' => ($encryption === 'none' || $encryption === '') ? null : $encryption,
                'mail.from.address' => $fromAddress,
                'mail.from.name' => $fromName,
            ]);

            if (app()->resolved('mail.manager')) {
                app('mail.manager')->forgetMailers();
            }
        } catch (\Throwable) {
            // Gracefully fall back to .env mail configuration
        }
    }

    /**
     * Save mail configuration inside a transaction, encrypting password and clearing cache.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function save(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            foreach (self::KEYS as $key) {
                if (! array_key_exists($key, $data)) {
                    continue;
                }

                if ($key === 'mail_password') {
                    $rawPassword = (string) ($data[$key] ?? '');
                    if ($rawPassword === '') {
                        continue; // Keep existing encrypted password when left blank
                    }
                    $value = Crypt::encryptString($rawPassword);
                } elseif ($key === 'mail_is_active') {
                    $value = filter_var($data[$key], FILTER_VALIDATE_BOOL) ? '1' : '0';
                } else {
                    $value = $data[$key] !== null ? (string) $data[$key] : null;
                }

                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
                        'group' => 'mail',
                        'type' => $key === 'mail_is_active' ? 'boolean' : 'string',
                    ]
                );
            }

            Cache::forget(self::CACHE_KEY);
            Cache::forget('site_settings_cache');

            $this->activityLogs?->record(
                'Updated mail settings',
                'SMTP driver: '.($data['mail_driver'] ?? 'smtp'),
                'fa-solid fa-envelope-circle-check',
                'lime'
            );

            $this->apply(true);

            return $this->forForm();
        });
    }

    /**
     * Safe representation for Admin UI forms (never leaks decrypted SMTP password).
     *
     * @return array<string, mixed>
     */
    public function forForm(): array
    {
        try {
            $map = Schema::hasTable('settings')
                ? Setting::query()->whereIn('key', self::KEYS)->pluck('value', 'key')->all()
                : [];
        } catch (\Throwable) {
            $map = [];
        }

        return [
            'mail_driver' => (string) ($map['mail_driver'] ?? config('mail.default', 'smtp')),
            'mail_host' => (string) ($map['mail_host'] ?? config('mail.mailers.smtp.host', 'smtp.gmail.com')),
            'mail_port' => (string) ($map['mail_port'] ?? config('mail.mailers.smtp.port', 587)),
            'mail_encryption' => (string) ($map['mail_encryption'] ?? 'tls'),
            'mail_username' => (string) ($map['mail_username'] ?? ''),
            'has_password' => ! empty($map['mail_password']),
            'mail_from_address' => (string) ($map['mail_from_address'] ?? config('mail.from.address', 'hello@khayrul.dev')),
            'mail_from_name' => (string) ($map['mail_from_name'] ?? config('mail.from.name', 'Khayrul Islam Shanto')),
            'mail_reply_to' => (string) ($map['mail_reply_to'] ?? 'hello@khayrul.dev'),
            'mail_is_active' => ($map['mail_is_active'] ?? '0') === '1',
        ];
    }

    public function replyToAddress(): string
    {
        try {
            $val = Schema::hasTable('settings')
                ? Setting::query()->where('key', 'mail_reply_to')->value('value')
                : null;

            return ! empty($val) ? (string) $val : (string) config('mail.from.address', 'hello@khayrul.dev');
        } catch (\Throwable) {
            return (string) config('mail.from.address', 'hello@khayrul.dev');
        }
    }

    private function decryptPassword(?string $encrypted): ?string
    {
        if (empty($encrypted)) {
            return null;
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable) {
            return $encrypted;
        }
    }
}
