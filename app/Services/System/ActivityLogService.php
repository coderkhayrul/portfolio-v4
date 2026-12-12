<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ActivityLogService
{
    public function record(string $action, string $subject, string $icon = 'fa-solid fa-bolt', string $tone = 'lime'): ActivityLog
    {
        return ActivityLog::create([
            'action' => $action,
            'subject' => $subject,
            'icon' => $icon,
            'tone' => $tone,
            'created_at' => now(),
        ]);
    }

    public function latest(int $limit = 10): Collection
    {
        return ActivityLog::query()
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return ActivityLog::query()
            ->latest('created_at')
            ->paginate($perPage);
    }
}
