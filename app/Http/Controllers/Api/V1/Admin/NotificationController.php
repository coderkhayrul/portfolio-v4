<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Services\System\NotificationService;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function markAllRead(): JsonResponse
    {
        $count = $this->notifications->markAllRead();

        return response()->json([
            'message' => 'All notifications marked as read.',
            'updated' => $count,
            'unread_count' => 0,
        ]);
    }

    public function markRead(AdminNotification $notification): JsonResponse
    {
        $this->notifications->markRead($notification);

        return response()->json([
            'message' => 'Notification marked as read.',
            'id' => $notification->id,
            'unread_count' => $this->notifications->topbarPayload()['unreadNotificationsCount'],
        ]);
    }
}
