<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyApprovalNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $companyId,
        public string $companyName,
        public string $status,
        public ?string $rejectionReason = null
    ) {
    }

    /**
     * We select channels when sending:
     * database inside the transaction,
     * mail through the background job.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

   public function toMail(object $notifiable): MailMessage
{
    $approved = $this->status === 'approved';

    return (new MailMessage)
        ->subject(
            $approved
                ? 'CareerBridge: Company Approved'
                : 'CareerBridge: Company Application Rejected'
        )
        ->view('emails.notifications.notification', [
            'name' => $notifiable->name,

            'title' => $approved
                ? 'Company Application Approved'
                : 'Company Application Rejected',

            'message' => $approved
                ? "Your company, {$this->companyName}, has been approved."
                : "Your company, {$this->companyName}, has been rejected.",

            'details' => !$approved && $this->rejectionReason
                ? 'Reason: ' . $this->rejectionReason
                : 'You can now continue using CareerBridge.',
        ]);
}

    public function toArray(object $notifiable): array
    {
        $approved = $this->status === 'approved';

        return [
            'event' => 'company_approval',
            'title' => $approved
                ? 'Company application approved'
                : 'Company application rejected',
            'message' => $approved
                ? "Your company, {$this->companyName}, has been approved."
                : "Your company, {$this->companyName}, has been rejected.",
            'company_id' => $this->companyId,
            'company_name' => $this->companyName,
            'status' => $this->status,
            'rejection_reason' => $this->rejectionReason,
        ];
    }
}