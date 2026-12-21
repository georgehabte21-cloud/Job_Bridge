<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $applicationId,
        public int $jobId,
        public string $jobTitle,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your job application status has changed')
            ->greeting('Hello '.$notifiable->name.',')
            ->line("Your application for {$this->jobTitle} has been updated.")
            ->line("Previous status: {$this->oldStatus}")
            ->line("New status: {$this->newStatus}")
            ->action(
                'View My Applications',
                rtrim(config('app.frontend_url'), '/').'/applications'
            )
            ->line('Thank you for using CareerBridge.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'application_status_changed',
            'title' => 'Application status updated',
            'message' => "Your application for {$this->jobTitle} changed from {$this->oldStatus} to {$this->newStatus}.",
            'application_id' => $this->applicationId,
            'job_id' => $this->jobId,
            'job_title' => $this->jobTitle,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}
