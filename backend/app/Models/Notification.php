<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    /**
     * Get the notification owner.
     */
    public function user()
    {
        return $this->morphTo('notifiable');
    }

    /**
     * Check whether the notification is unread.
     */
    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    /**
     * Check whether the notification is read.
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
