<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EmailChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $oldEmail,
        public string $newEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'email_changed',
            'title' => 'Email address changed',
            'message' => 'Your account email address was changed.',
            'old_email' => $this->oldEmail,
            'new_email' => $this->newEmail,
        ];
    }
}