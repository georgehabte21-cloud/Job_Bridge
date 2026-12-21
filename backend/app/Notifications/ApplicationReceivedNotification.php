<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $applicationId,
        public int $jobId,
        public string $jobTitle,
        public string $applicantName
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
{
    return (new MailMessage)
        ->subject('CareerBridge: New Job Application')
        ->view('emails.notifications.notification', [
            'name' => $notifiable->name,
            'title' => 'New Job Application Received',
            'message' => "{$this->applicantName} has applied for {$this->jobTitle}.",
            'details' => 'Please review the application in your recruiter dashboard.',
        ]);
}

    public function toArray(object $notifiable): array
    {
        return [
            'event' => 'application_received',
            'title' => 'New job application',
            'message' => "{$this->applicantName} applied for {$this->jobTitle}.",
            'application_id' => $this->applicationId,
            'job_id' => $this->jobId,
            'job_title' => $this->jobTitle,
            'applicant_name' => $this->applicantName,
        ];
    }
}
