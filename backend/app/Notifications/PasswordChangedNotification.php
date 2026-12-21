<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChangedNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'password_changed',
            'title' => 'Password changed',
            'message' => 'Your CareerBridge password was changed successfully.',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('CareerBridge: Password Changed')
            ->view('emails.notifications.notification', [
                'name' => $notifiable->name,
                'title' => 'Password Changed',
                'message' => 'Your CareerBridge account password was changed successfully.',
                'details' => 'If you did not make this change, please contact support immediately.',
            ]);
    }
}
