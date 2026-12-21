<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailChangeAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $oldEmail,
        public string $newEmail
    ) {}

    public function handle(): void
    {
        Mail::raw(
            "Your CareerBridge account email was changed from "
            . $this->oldEmail . " to " . $this->newEmail
            . ". If you did not make this change, please contact support.",
            function ($message) {
                $message->to($this->oldEmail)
                    ->subject('CareerBridge: Email Address Changed');
            }
        );
    }
}