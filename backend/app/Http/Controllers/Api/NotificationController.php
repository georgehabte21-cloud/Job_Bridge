<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\NotificationIndexRequest;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    /**
     * Get authenticated user's notifications.
     */
    public function index(
        NotificationIndexRequest $request
    ) {
        $notifications = $this->notificationService
            ->getPaginated(
                $request->user(),
                $request->validated()
            );

        return NotificationResource::collection($notifications);
    }

    /**
     * Get unread notification count.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = $this->notificationService
            ->getUnreadCount($request->user());

        return response()->json([
            'unread_count' => $count,
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(
        Request $request,
        string $id
    ) {
        $notification = $this->notificationService
            ->markAsRead($request->user(), $id);

        return new NotificationResource($notification);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $updated = $this->notificationService
            ->markAllAsRead($request->user());

        return response()->json([
            'message' => 'All notifications marked as read.',
            'updated_count' => $updated,
        ]);
    }

    /**
     * Delete one notification.
     */
    public function destroy(
        Request $request,
        string $id
    ): JsonResponse {
        $deleted = $this->notificationService
            ->delete($request->user(), $id);

        if (! $deleted) {
            return response()->json([
                'message' => 'Notification not found.',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'message' => 'Notification deleted successfully.',
        ]);
    }
}
