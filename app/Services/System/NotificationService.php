<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\AdminNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class NotificationService
{
    public const string CACHE_KEY = 'admin_notifications_cache';

    public function record(
        string $type,
        string $title,
        ?string $subtitle = null,
        ?string $url = null,
        string $iconClass = 'fa-solid fa-bell',
        string $tone = 'lime',
    ): ?AdminNotification {
        try {
            if (! Schema::hasTable('admin_notifications')) {
                return null;
            }

            $notification = AdminNotification::create([
                'type' => $type,
                'title' => $title,
                'subtitle' => $subtitle,
                'url' => $url,
                'icon_class' => $iconClass,
                'tone' => $tone,
            ]);

            Cache::forget(self::CACHE_KEY);

            return $notification;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Fetch the latest notifications and unread count safely for the admin topbar.
     *
     * @return array{topbarNotifications: Collection<int, AdminNotification>, unreadNotificationsCount: int}
     */
    public function topbarPayload(int $limit = 10): array
    {
        try {
            if (! Schema::hasTable('admin_notifications')) {
                return [
                    'topbarNotifications' => new Collection(),
                    'unreadNotificationsCount' => 0,
                ];
            }

            $notifications = AdminNotification::query()
                ->latest()
                ->limit($limit)
                ->get();

            $unreadCount = AdminNotification::query()
                ->whereNull('read_at')
                ->count();

            return [
                'topbarNotifications' => $notifications,
                'unreadNotificationsCount' => $unreadCount,
            ];
        } catch (\Throwable) {
            return [
                'topbarNotifications' => new Collection(),
                'unreadNotificationsCount' => 0,
            ];
        }
    }

    public function markRead(AdminNotification $notification): AdminNotification
    {
        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
            Cache::forget(self::CACHE_KEY);
        }

        return $notification->refresh();
    }

    public function markAllRead(): int
    {
        $updated = AdminNotification::query()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        Cache::forget(self::CACHE_KEY);

        return $updated;
    }
}
