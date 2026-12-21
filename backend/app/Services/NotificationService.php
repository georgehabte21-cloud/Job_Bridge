<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Notifications\Notification as LaravelNotification;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * Get paginated notifications for one user.
     */
    public function getPaginated(
        User $user,
        array $filters
    ): LengthAwarePaginator {

        $query = $user->notifications()->reorder();

        // Filter by read/unread status.
        if (($filters['status'] ?? 'all') === 'unread') {
            $query->whereNull('read_at');
        } elseif (($filters['status'] ?? 'all') === 'read') {
            $query->whereNotNull('read_at');
        }

        // Sort notifications.
        $sort = ($filters['sort'] ?? 'latest') === 'oldest'
            ? 'asc'
            : 'desc';

        $query->orderBy('created_at', $sort);

        return $query->paginate(
            $filters['per_page'] ?? 15
        )->withQueryString();
    }

    /**
     * Get the unread notification count.
     */
    public function getUnreadCount(User $user): int
    {
        return $user->notifications()
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(
        User $user,
        string $notificationId
    ): Notification {

        return DB::transaction(function () use (
            $user,
            $notificationId
        ) {
            $notification = $user->notifications()
                ->whereKey($notificationId)
                ->firstOrFail();

            if ($notification->read_at === null) {
                $notification->markAsRead();
            }

            return $notification;
        });
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead(User $user): int
    {
        return DB::transaction(function () use ($user) {
            return $user->notifications()
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                    'updated_at' => now(),
                ]);
        });
    }

    /**
     * Delete one notification belonging to the user.
     */
    public function delete(
        User $user,
        string $notificationId
    ): bool {

        return (bool) $user->notifications()
            ->whereKey($notificationId)
            ->delete();
    }

    /**
     * Send a notification to a user.
     *
     * The caller controls the surrounding business transaction.
     */
    public function send(
        User $recipient,
        LaravelNotification $notification
    ): void {
        $recipient->notify($notification);
    }
}
