<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPasswordChangedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $email
    ) {}

    public function handle(): void
    {
        Mail::raw(
            'Your CareerBridge account password was changed. '
            . 'If you did not make this change, please contact support.',
            function ($message) {
                $message->to($this->email)
                    ->subject('CareerBridge: Password Changed');
            }
        );
    }
}