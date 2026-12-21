<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobModerationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $jobId,
        public string $jobTitle,
        public string $status,
        public ?string $reason = null
    ) {}

    /**
     * Send both database and email notifications.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Database notification payload.
     */
    public function toArray(object $notifiable): array
    {
        $statusLabel = ucfirst(str_replace('_', ' ', $this->status));

        return [
            'event' => 'job_moderated',
            'title' => 'Job moderation update',

            'message' => "Your job '{$this->jobTitle}' has been {$statusLabel}.",

            'job_id' => $this->jobId,
            'job_title' => $this->jobTitle,
            'status' => $this->status,
            'reason' => $this->reason,
        ];
    }

    /**
     * Email notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = ucfirst(str_replace('_', ' ', $this->status));

        return (new MailMessage)
            ->subject('CareerBridge: Job Moderation Update')
            ->view('emails.notifications.notification', [
                'name' => $notifiable->name,
                'title' => 'Job Moderation Update',
                'message' => "Your job '{$this->jobTitle}' has been {$statusLabel}.",
                'details' => $this->reason
                    ? 'Reason: '.$this->reason
                    : 'Please visit your recruiter dashboard for more information.',
            ]);
    }
}
