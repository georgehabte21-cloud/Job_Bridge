<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $status
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        $suspended = $this->status === 'suspended';

        return [
            'event' => $suspended
                ? 'account_suspended'
                : 'account_reactivated',

            'title' => $suspended
                ? 'Account suspended'
                : 'Account reactivated',

            'message' => $suspended
                ? 'Your CareerBridge account has been suspended. Please contact support for assistance.'
                : 'Your CareerBridge account has been reactivated. You can now use CareerBridge again.',

            'status' => $this->status,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $suspended = $this->status === 'suspended';

        return (new MailMessage)
            ->subject(
                $suspended
                    ? 'CareerBridge: Account Suspended'
                    : 'CareerBridge: Account Reactivated'
            )
            ->view('emails.notifications.notification', [
                'name' => $notifiable->name,

                'title' => $suspended
                    ? 'Account Suspended'
                    : 'Account Reactivated',

                'message' => $suspended
                    ? 'Your CareerBridge account has been suspended.'
                    : 'Your CareerBridge account has been reactivated.',

                'details' => $suspended
                    ? 'Please contact support if you believe this action was made by mistake.'
                    : 'You can now access your CareerBridge account again.',
            ]);
    }
}
